<?php
// E06

header("Content-Type: application/json; charset=UTF-8");
require_once 'config.php';
define('API_KEY', $_ENV['API_KEY'] ?? getenv('API_KEY') ?: '');
define('UPLOAD_DIR', __DIR__ . '/uploads/');

function respond($code, $data) {
    http_response_code($code);
    echo json_encode($data);
    exit();
}

function validateTodo($d) {
    if (!isset($d['title']) || trim((string)$d['title']) === '') {
        return "title wajib diisi";
    }
    if (!isset($d['type']) || !in_array($d['type'], ['personal', 'shared'], true)) {
        return "type harus 'personal' atau 'shared'";
    }
    if (!empty($d['due_date'])) {
        $dt = DateTime::createFromFormat('Y-m-d', $d['due_date']);
        if (!$dt || $dt->format('Y-m-d') !== $d['due_date']) {
            return "due_date harus format YYYY-MM-DD";
        }
    }
    if (!empty($d['notif_time']) && !preg_match('/^([01]\d|2[0-3]):[0-5]\d(:[0-5]\d)?$/', $d['notif_time'])) {
        return "notif_time harus format HH:MM atau HH:MM:SS";
    }
    return null;
}

function handleImageUpload($fileKey = 'todoImage') {
    if (!isset($_FILES[$fileKey]) || $_FILES[$fileKey]['error'] === UPLOAD_ERR_NO_FILE) {
        return [null, null];
    }

    if ($_FILES[$fileKey]['error'] !== UPLOAD_ERR_OK) {
        return [null, "Gagal mengupload file gambar"];
    }

    $allowedMime = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $_FILES[$fileKey]['tmp_name']);
    finfo_close($finfo);

    if (!in_array($mime, $allowedMime, true)) {
        return [null, "Format gambar harus JPG, PNG, GIF, atau WEBP"];
    }

    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0775, true);
    }

    $ext = pathinfo($_FILES[$fileKey]['name'], PATHINFO_EXTENSION);
    $safeName = uniqid('todo_', true) . ($ext ? '.' . strtolower($ext) : '');
    $targetPath = UPLOAD_DIR . $safeName;

    if (!move_uploaded_file($_FILES[$fileKey]['tmp_name'], $targetPath)) {
        return [null, "Tidak dapat menyimpan file ke folder uploads"];
    }

    return ['uploads/' . $safeName, null];
}

function deleteFileIfExists($relativePath) {
    if (!empty($relativePath)) {
        $fullPath = __DIR__ . '/' . ltrim($relativePath, '/');
        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }
}

$key = $_SERVER['HTTP_X_API_KEY'] ?? '';
if (API_KEY === '' || !hash_equals(API_KEY, $key)) {
    respond(401, ["status" => "error", "message" => "API key salah atau tidak ada"]);
}

$method = $_SERVER['REQUEST_METHOD'];
$contentType = $_SERVER['CONTENT_TYPE'] ?? '';
$isMultipart = stripos($contentType, 'multipart/form-data') !== false;

// Support method override untuk multipart/form-data (misal PUT lewat POST + _method)
if ($method === 'POST' && $isMultipart && isset($_POST['_method'])) {
    $override = strtoupper(trim($_POST['_method']));
    if (in_array($override, ['PUT', 'PATCH', 'DELETE'], true)) {
        $method = $override;
    }
}

$id = null;
if (isset($_GET['id'])) {
    if (!ctype_digit((string)$_GET['id'])) {
        respond(400, ["status" => "error", "message" => "id harus berupa angka"]);
    }
    $id = (int) $_GET['id'];
}

$input = [];
if (in_array($method, ['POST', 'PUT', 'PATCH'], true)) {
    if ($isMultipart) {
        $input = $_POST;
    } else {
        $raw = file_get_contents('php://input');
        if ($raw === '' || $raw === false) {
            respond(400, ["status" => "error", "message" => "Body harus berupa JSON yang valid"]);
        }
        $input = json_decode($raw, true);
        if (!is_array($input)) {
            respond(400, ["status" => "error", "message" => "Body harus berupa JSON yang valid"]);
        }
    }
}

$existing = null;
if ($id !== null) {
    $stmt = $conn->prepare("SELECT * FROM todos WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $existing = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

switch ($method) {
    case 'GET':
        if ($id !== null) {
            if (!$existing) {
                respond(404, ["status" => "error", "message" => "Todo dengan id $id tidak ditemukan"]);
            }
            respond(200, ["status" => "success", "data" => $existing]);
        }

        if (isset($_GET['type']) && $_GET['type'] !== '') {
            if (!in_array($_GET['type'], ['personal', 'shared'], true)) {
                respond(400, ["status" => "error", "message" => "type harus 'personal' atau 'shared'"]);
            }
            $stmt = $conn->prepare("SELECT * FROM todos WHERE type = ? ORDER BY id DESC");
            $stmt->bind_param("s", $_GET['type']);
        } else {
            $stmt = $conn->prepare("SELECT * FROM todos ORDER BY id DESC");
        }
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        respond(200, ["status" => "success", "data" => $rows]);
        break;

    case 'POST':
        if (!isset($input['type']) || $input['type'] === '') {
            $input['type'] = 'personal';
        }
        $error = validateTodo($input);
        if ($error) {
            respond(400, ["status" => "error", "message" => $error]);
        }

        [$uploadedPath, $uploadErr] = handleImageUpload('todoImage');
        if ($uploadErr) {
            respond(400, ["status" => "error", "message" => $uploadErr]);
        }

        $title       = trim($input['title']);
        $description = array_key_exists('description', $input) && $input['description'] !== '' ? $input['description'] : null;
        $due_date    = !empty($input['due_date']) ? $input['due_date'] : null;
        $notif_time  = !empty($input['notif_time']) ? $input['notif_time'] : null;
        $type        = $input['type'];

        $stmt = $conn->prepare("INSERT INTO todos (type, title, description, due_date, notif_time, image_path) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $type, $title, $description, $due_date, $notif_time, $uploadedPath);
        if (!$stmt->execute()) {
            deleteFileIfExists($uploadedPath);
            respond(500, ["status" => "error", "message" => "Gagal menyimpan todo"]);
        }
        $newId = $conn->insert_id;
        $stmt->close();

        $fetch = $conn->prepare("SELECT * FROM todos WHERE id = ?");
        $fetch->bind_param("i", $newId);
        $fetch->execute();
        $created = $fetch->get_result()->fetch_assoc();
        $fetch->close();

        respond(201, ["status" => "success", "message" => "Todo berhasil dibuat", "data" => $created]);
        break;

    case 'PUT':
    case 'PATCH':
        if ($id === null) {
            respond(400, ["status" => "error", "message" => "id wajib disertakan, contoh: api.php?id=1"]);
        }
        if (!$existing) {
            respond(404, ["status" => "error", "message" => "Todo dengan id $id tidak ditemukan"]);
        }

        if ($method === 'PUT') {
            $data = array_merge([
                'type' => $existing['type'],
                'description' => null,
                'due_date' => null,
                'notif_time' => null,
                'is_completed' => 0
            ], $input);
        } else {
            $data = array_merge($existing, $input);
        }

        $error = validateTodo($data);
        if ($error) {
            respond(400, ["status" => "error", "message" => $error]);
        }

        [$newImagePath, $uploadErr] = handleImageUpload('todoImage');
        if ($uploadErr) {
            respond(400, ["status" => "error", "message" => $uploadErr]);
        }

        $finalImagePath = $existing['image_path'];
        if ($newImagePath !== null) {
            deleteFileIfExists($existing['image_path']);
            $finalImagePath = $newImagePath;
        } elseif ($method === 'PUT' && $isMultipart) {
            // Jika PUT multipart tanpa upload gambar baru, pertahankan gambar lama
            $finalImagePath = $existing['image_path'];
        }

        $title       = trim($data['title']);
        $description = ($data['description'] === '') ? null : $data['description'];
        $due_date    = !empty($data['due_date']) ? $data['due_date'] : null;
        $notif_time  = !empty($data['notif_time']) ? $data['notif_time'] : null;
        $type        = $data['type'];

        $rawCompleted = $data['is_completed'] ?? 0;
        if (is_string($rawCompleted)) {
            $completed = in_array(strtolower($rawCompleted), ['1', 'true', 'on'], true) ? 1 : 0;
        } else {
            $completed = !empty($rawCompleted) ? 1 : 0;
        }

        $stmt = $conn->prepare("UPDATE todos SET type = ?, title = ?, description = ?, due_date = ?, notif_time = ?, image_path = ?, is_completed = ? WHERE id = ?");
        $stmt->bind_param("ssssssii", $type, $title, $description, $due_date, $notif_time, $finalImagePath, $completed, $id);
        if (!$stmt->execute()) {
            if ($newImagePath !== null) {
                deleteFileIfExists($newImagePath);
            }
            respond(500, ["status" => "error", "message" => "Gagal mengupdate todo"]);
        }
        $stmt->close();

        $fetch = $conn->prepare("SELECT * FROM todos WHERE id = ?");
        $fetch->bind_param("i", $id);
        $fetch->execute();
        $updated = $fetch->get_result()->fetch_assoc();
        $fetch->close();

        respond(200, ["status" => "success", "message" => "Todo berhasil diupdate", "data" => $updated]);
        break;

    case 'DELETE':
        if ($id === null) {
            respond(400, ["status" => "error", "message" => "id wajib disertakan, contoh: api.php?id=1"]);
        }
        if (!$existing) {
            respond(404, ["status" => "error", "message" => "Todo dengan id $id tidak ditemukan"]);
        }

        deleteFileIfExists($existing['image_path'] ?? null);

        $stmt = $conn->prepare("DELETE FROM todos WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();

        respond(200, ["status" => "success", "message" => "Todo berhasil dihapus"]);
        break;

    default:
        header("Allow: GET, POST, PUT, PATCH, DELETE");
        respond(405, ["status" => "error", "message" => "Method $method tidak didukung"]);
}
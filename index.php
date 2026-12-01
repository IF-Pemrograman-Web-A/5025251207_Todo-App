<?php
require_once 'config.php';
$type = (isset($_GET['type']) && $_GET['type'] === 'shared') ? 'shared' : 'personal';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo List - <?= htmlspecialchars(ucfirst($type), ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="cantik.css">
    <link rel="manifest" href="manifest.json">
    <meta name="theme-color" content="#1e2022">

    <style>
        .modal-bg {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.4);
            display: flex; justify-content: center; align-items: center;
            z-index: 1000;
        }
        .modal-card {
            background: var(--card-bg);
            padding: 24px;
            border-radius: var(--radius-lg);
            width: 90%; max-width: 420px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }
    </style>
</head>
<body data-type="<?= htmlspecialchars($type, ENT_QUOTES, 'UTF-8') ?>">
    <header>
        <div>
            <h1>Welcome back 👋</h1>
            <p>TODO LIST KEZIA</p>
        </div>
        <div style="display: flex; gap: 10px; align-items: center;">
            <button id="installBtn" type="button">Install App</button>
            <button id="darkModeButton" type="button">Toggle Theme</button>
        </div>
    </header>

    <div class="app-container">
        <?php include 'menu-bar.php'; ?>

        <main role="main">
            <section class="todo" aria-labelledby="todo-heading">
                <h2 id="todo-heading"><?= htmlspecialchars(ucfirst($type), ENT_QUOTES, 'UTF-8') ?> Activities</h2>
                <div id="TodoList"><p style="color: var(--text-secondary);">Loading...</p></div>
            </section>

            <section class="detail" aria-labelledby="detail-heading">
                <h2 id="detail-heading">Todo Detail</h2>
                <div id="detailContent"></div>
            </section>
        </main>

        <aside role="complementary" aria-labelledby="add-heading">
            <h2 id="add-heading">Add New Todo</h2>

            <form id="addForm" enctype="multipart/form-data">
                <input type="hidden" name="type" value="<?= htmlspecialchars($type, ENT_QUOTES, 'UTF-8') ?>">

                <label for="todoinput">Todo Title</label>
                <input type="text" id="todoinput" name="title" placeholder="Insert todo title" required>

                <label for="description">Description</label>
                <textarea id="description" name="description" placeholder="Description..."></textarea>

                <label for="date">Due Date</label>
                <input type="date" id="date" name="due_date">

                <label for="todoImage">Capture / Upload Image</label>
                <input type="file" id="todoImage" name="todoImage" accept="image/*">

                <label for="notifTime">Notification Time</label>
                <input type="time" id="notifTime" name="notif_time">

                <button type="submit">Add Todo</button>
            </form>
        </aside>
    </div>

    <div id="modalRoot"></div>

    <script src="interaction.js"></script>
    <script>window.API_KEY = <?= json_encode($_ENV['API_KEY'] ?? '') ?>;</script>
    <script src="api-app.js"></script>
</body>
</html>
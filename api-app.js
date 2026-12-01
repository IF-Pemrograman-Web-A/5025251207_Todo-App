const API_URL = 'API.php';
const API_KEY = window.API_KEY;
const TYPE = document.body.dataset.type || 'personal';

let todos = [];
let selectedId = null;

const listEl = document.getElementById('TodoList');
const detailEl = document.getElementById('detailContent');
const addForm = document.getElementById('addForm');
const modalRoot = document.getElementById('modalRoot');

function esc(s) {
    const d = document.createElement('div');
    d.textContent = s ?? '';
    return d.innerHTML;
}

function isDone(val) {
    return Number(val) === 1 || val === true;
}
async function api(method, { id = null, query = '', json = null, form = null } = {}) {
    let url = API_URL;
    const params = [];
    if (id !== null && id !== undefined) params.push('id=' + encodeURIComponent(id));
    if (query) params.push(query);
    if (params.length) url += '?' + params.join('&');

    const opts = {
        method,
        headers: { 'X-API-Key': API_KEY }
    };

    if (json !== null) {
        opts.headers['Content-Type'] = 'application/json';
        opts.body = JSON.stringify(json);
    } else if (form !== null) {
        if (method !== 'POST') {
            form.append('_method', method);
            opts.method = 'POST';
        }
        opts.body = form;
    }

    const res = await fetch(url, opts);
    if (res.status === 204) return null;
    const body = await res.json().catch(() => ({}));
    if (!res.ok) {
        const detail = body.errors ? '\n- ' + Object.values(body.errors).join('\n- ') : '';
        throw new Error((body.message || 'Request gagal (' + res.status + ')') + detail);
    }
    return body;
}

async function loadTodos() {
    try {
        const body = await api('GET', { query: 'type=' + encodeURIComponent(TYPE) });
        todos = Array.isArray(body.data) ? body.data : [];
        if (!todos.find(t => Number(t.id) === Number(selectedId))) {
            selectedId = todos.length ? Number(todos[0].id) : null;
        }
        render();
    } catch (err) {
        listEl.innerHTML = '<p style="color: var(--text-secondary);">Gagal memuat data: ' + esc(err.message) + '</p>';
    }
}

function render() {
    renderList();
    renderDetail();
}

function renderList() {
    if (!todos.length) {
        listEl.innerHTML = '<p style="color: var(--text-secondary);">Belum ada tugas pada kategori ini.</p>';
        return;
    }
    listEl.innerHTML = todos.map(t => {
        const completed = isDone(t.is_completed);
        const active = Number(t.id) === Number(selectedId);
        return `
        <div class="item ${active ? 'active-item' : ''}" data-id="${t.id}">
            <input type="checkbox" data-toggle="${t.id}" ${completed ? 'checked' : ''}>
            <div style="flex: 1;">
                <h3 style="${completed ? 'text-decoration: line-through;' : ''}">${esc(t.title)}</h3>
                <p>Due: ${esc(t.due_date) || '-'}</p>
            </div>
            <div class="actions">
                <button type="button" data-edit="${t.id}">Edit</button>
                <button type="button" data-delete="${t.id}">Delete</button>
            </div>
        </div>`;
    }).join('');
}

function renderDetail() {
    const t = todos.find(x => Number(x.id) === Number(selectedId));
    if (!t) {
        detailEl.innerHTML = `
            <h3>Select Todo</h3>
            <p>Pilih TODO di sebelah kiri untuk melihat detailnya</p>
            <p><b>Due:</b> -</p>
            <p><b>Notification Time:</b> -</p>
            <p><b>Status:</b> -</p>`;
        return;
    }
    const completed = isDone(t.is_completed);
    const img = t.image_path
        ? `<img src="${esc(t.image_path)}" alt="Attachment" style="max-width: 100%; max-height: 200px; border-radius: 12px; object-fit: cover; border: 1px solid var(--border-color);">`
        : `<div style="width: 100%; height: 110px; background: rgba(0,0,0,0.04); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: var(--text-secondary); font-size: 13px; border: 1px dashed var(--border-color);">No image attached</div>`;
    detailEl.innerHTML = `
        <h3>${esc(t.title)}</h3>
        <p>${esc(t.description) || 'Tidak ada deskripsi.'}</p>
        <p><b>Due:</b> <span>${esc(t.due_date) || '-'}</span></p>
        <p><b>Notification Time:</b> <span>${esc(t.notif_time) || '-'}</span></p>
        <p><b>Status:</b> <span>${completed ? 'Completed' : 'Not completed'}</span></p>
        <div style="margin-top: 15px;">
            <p style="margin-bottom: 5px; font-weight: 600; font-size: 13px;">Attachment Image:</p>
            ${img}
        </div>
        <div style="display: flex; gap: 8px; margin-top: 15px;">
            <button type="button" data-toggle="${t.id}">${completed ? 'Mark as Incomplete' : 'Complete'}</button>
            <button type="button" data-edit="${t.id}" style="background-color: var(--card-bg); border: 1px solid var(--border-color); color: var(--text-primary);">Edit</button>
        </div>`;
}

async function toggleTodo(id) {
    const t = todos.find(x => Number(x.id) === Number(id));
    if (!t) return;
    const nextState = isDone(t.is_completed) ? 0 : 1;
    try {
        await api('PATCH', { id, json: { is_completed: nextState } });
        selectedId = Number(id);
        await loadTodos();
    } catch (err) { alert(err.message); }
}

async function deleteTodo(id) {
    if (!confirm('Hapus todo ini?')) return;
    try {
        await api('DELETE', { id });
        await loadTodos();
    } catch (err) { alert(err.message); }
}

function openEdit(id) {
    const t = todos.find(x => Number(x.id) === Number(id));
    if (!t) return;
    modalRoot.innerHTML = `
        <div class="modal-bg">
            <div class="modal-card">
                <h2>Edit Todo</h2>
                <form id="editForm" enctype="multipart/form-data">
                    <input type="hidden" name="type" value="${esc(t.type)}">
                    <input type="hidden" name="is_completed" value="${isDone(t.is_completed) ? 1 : 0}">
                    <label>Todo Title</label>
                    <input type="text" name="title" value="${esc(t.title)}" required>
                    <label>Description</label>
                    <textarea name="description">${esc(t.description)}</textarea>
                    <label>Due Date</label>
                    <input type="date" name="due_date" value="${esc(t.due_date || '')}">
                    <label>Notification Time</label>
                    <input type="time" name="notif_time" value="${esc(t.notif_time ? t.notif_time.slice(0, 5) : '')}">
                    <label>Change Image (Optional)</label>
                    <input type="file" name="todoImage" accept="image/*">
                    <div style="display: flex; gap: 8px; margin-top: 10px;">
                        <button type="submit" style="flex: 1;">Save Changes</button>
                        <button type="button" id="cancelEdit" style="flex: 1; background: #ccc; color: #333;">Cancel</button>
                    </div>
                </form>
            </div>
        </div>`;
    document.getElementById('cancelEdit').onclick = () => { modalRoot.innerHTML = ''; };
    document.getElementById('editForm').onsubmit = async (e) => {
        e.preventDefault();
        try {
            await api('PUT', { id, form: new FormData(e.target) });
            modalRoot.innerHTML = '';
            selectedId = Number(id);
            await loadTodos();
        } catch (err) { alert(err.message); }
    };
}
document.addEventListener('click', (e) => {
    const tog = e.target.closest('[data-toggle]');
    const ed = e.target.closest('[data-edit]');
    const del = e.target.closest('[data-delete]');
    const item = e.target.closest('.item');
    if (tog) { e.stopPropagation(); toggleTodo(Number(tog.dataset.toggle)); e.preventDefault(); return; }
    if (ed) { openEdit(Number(ed.dataset.edit)); return; }
    if (del) { deleteTodo(Number(del.dataset.delete)); return; }
    if (item) { selectedId = Number(item.dataset.id); render(); }
});

addForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    try {
        const body = await api('POST', { form: new FormData(addForm) });
        addForm.reset();
        if (body && body.data && body.data.id) {
            selectedId = Number(body.data.id);
        }
        await loadTodos();
    } catch (err) { alert(err.message); }
});

loadTodos();
<?php
session_start();
require_once __DIR__ . '/../../../helper/guard.php';
if (!isAuthenticated()) {
    header('Location: /lifora/login.php');
    exit();
}

include __DIR__ . '/../../layouts/head.php';
include __DIR__ . '/../../layouts/sidebar.php';
include __DIR__ . '/../../layouts/header.php';
?>
<style>
    .toolbar {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 14px;
    }

    .toolbar h3 {
        margin: 0 auto 0 0;
        align-self: center;
    }

    .inp {
        border: 1.5px solid var(--line);
        border-radius: 11px;
        background: var(--card);
        color: var(--text);
        padding: 9px 12px;
    }

    .btn {
        border-radius: 11px;
        padding: 9px 16px;
        font-weight: 600;
        border: 1.5px solid var(--line);
    }

    .btn-primary {
        border-color: transparent;
        color: #fff;
        background: linear-gradient(135deg, #5b76ff, #3b4fd6);
    }

    .btn-danger {
        border-color: transparent;
        color: #fff;
        background: var(--bad);
    }

    .btn:disabled {
        opacity: .6;
        cursor: wait;
    }

    .act {
        display: flex;
        gap: 8px;
    }

    .act .btn {
        padding: 5px 12px;
        font-size: 12px;
    }

    .empty {
        text-align: center;
        color: var(--muted);
        padding: 28px;
    }

    dialog {
        margin: auto;
        width: min(420px, 92vw);
        border: 0;
        border-radius: 18px;
        padding: 24px;
        background: var(--card);
        color: var(--text);
        box-shadow: 0 30px 60px rgba(0, 0, 0, .3);
    }

    dialog::backdrop {
        background: rgba(15, 26, 61, .55);
    }

    dialog label {
        display: block;
        font-weight: 600;
        margin: 14px 0 6px;
    }

    dialog .inp {
        width: 100%;
    }

    .dlg-act {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 22px;
    }

    .form-error {
        color: var(--bad);
        margin-top: 10px;
    }

    .toast {
        position: fixed;
        right: 20px;
        bottom: 20px;
        z-index: 50;
        padding: 12px 18px;
        border-radius: 12px;
        color: #fff;
        background: var(--ok);
        display: none;
    }
</style>

<section class="hero">
    <h2>Subtest Career</h2>
    <p>Kelola subtest di setiap kategori karier.</p>
</section>

<section class="card">
    <div class="toolbar">
        <h3>Daftar Subtest</h3>
        <input type="search" class="inp" id="catSearch" placeholder="Cari subtest..." aria-label="Cari subtest">
        <button type="button" class="btn btn-primary" id="catAdd">+ Tambah</button>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Kategori</th>
                    <th>Nama Subtest</th>
                    <th>Status</th>
                    <th>Dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="catRows">
                <tr>
                    <td colspan="7" class="empty">Memuat data...</td>
                </tr>
            </tbody>
        </table>
    </div>
</section>

<dialog id="catForm">
    <form id="catFormEl">
        <h3 id="catFormTitle">Tambah Subtest</h3>
        <label for="catCategory">Kategori</label>
        <select class="inp" id="catCategory" name="code_category_tc" required></select>
        <label for="catName">Nama subtest</label>
        <input type="text" class="inp" id="catName" name="name_subtest_tc" maxlength="150" required>
        <label for="catActive">Status</label>
        <select class="inp" id="catActive" name="is_active">
            <option value="1">Aktif</option>
            <option value="0">Nonaktif</option>
        </select>
        <p class="form-error" id="catError" role="alert"></p>
        <div class="dlg-act">
            <button type="button" class="btn" data-close>Batal</button>
            <button type="submit" class="btn btn-primary" id="catSave">Simpan</button>
        </div>
    </form>
</dialog>

<dialog id="catDel">
    <h3>Hapus Subtest</h3>
    <p id="catDelText"></p>
    <div class="dlg-act">
        <button type="button" class="btn" data-close>Batal</button>
        <button type="button" class="btn btn-danger" id="catDelOk">Hapus</button>
    </div>
</dialog>

<div class="toast" id="catToast" role="status"></div>

<script>
    (function() {
        const API = 'subtestKarirController.php';
        const el = id => document.getElementById(id);
        let items = [],
            categories = [],
            token = '',
            editId = null,
            delId = null,
            toastTimer;

        async function request(action, data) {
            const opt = {};
            if (data) {
                data.append('csrf_token', token);
                opt.method = 'POST';
                opt.body = data;
            }
            const res = await fetch(API + '?action=' + action, opt);
            if (res.status === 401) {
                location.href = '/lifora/login.php';
            }
            const json = await res.json().catch(() => ({
                success: false,
                message: 'Respons server tidak valid.'
            }));
            if (!json.success) throw new Error(json.message);
            return json;
        }

        function toast(message, isError) {
            const t = el('catToast');
            t.textContent = message;
            t.style.background = isError ? 'var(--bad)' : 'var(--ok)';
            t.style.display = 'block';
            clearTimeout(toastTimer);
            toastTimer = setTimeout(() => t.style.display = 'none', 3000);
        }

        function message(text) {
            const tr = document.createElement('tr');
            const td = tr.insertCell();
            td.colSpan = 7;
            td.className = 'empty';
            td.textContent = text;
            el('catRows').replaceChildren(tr);
        }

        function button(text, cls, onClick) {
            const b = document.createElement('button');
            b.type = 'button';
            b.className = 'btn ' + cls;
            b.textContent = text;
            b.onclick = onClick;
            return b;
        }

        // Pakai textContent supaya input user tidak dieksekusi sebagai HTML
        function render() {
            const q = el('catSearch').value.trim().toLowerCase();
            const list = items.filter(i => (i.code_subtest_tc + ' ' + i.name_subtest_tc + ' ' + i.name_category_tc).toLowerCase().includes(q));
            if (!list.length) return message(items.length ? 'Tidak ada yang cocok.' : 'Belum ada data.');

            el('catRows').replaceChildren(...list.map((item, n) => {
                const tr = document.createElement('tr');
                [n + 1, item.code_subtest_tc, item.name_category_tc, item.name_subtest_tc].forEach(v => tr.insertCell().textContent = v);

                const badge = document.createElement('span');
                const active = Number(item.is_active) === 1;
                badge.className = 'badge';
                badge.style.setProperty('--c', active ? 'var(--ok)' : 'var(--bad)');
                badge.textContent = active ? 'Aktif' : 'Nonaktif';
                tr.insertCell().append(badge);
                tr.insertCell().textContent = item.created_at;

                const act = document.createElement('div');
                act.className = 'act';
                act.append(button('Edit', '', () => openForm(item)), button('Hapus', 'btn-danger', () => openDelete(item)));
                tr.insertCell().append(act);
                return tr;
            }));
        }

        async function load() {
            try {
                const json = await request('list');
                items = json.data.items;
                categories = json.data.categories;
                token = json.data.csrf_token;
                render();
            } catch (e) {
                message('Gagal memuat data: ' + e.message);
            }
        }

        // Hanya kategori aktif, ditambah kategori milik data yang sedang diedit
        function fillCategories(selected) {
            const list = categories.filter(c => Number(c.is_active) === 1 || c.code_category_tc === selected);
            el('catCategory').replaceChildren(
                new Option(list.length ? '-- Pilih kategori --' : 'Belum ada kategori aktif', ''),
                ...list.map(c => new Option(c.name_category_tc, c.code_category_tc))
            );
            el('catCategory').value = selected || '';
        }

        function openForm(item) {
            editId = item ? item.id : null;
            el('catFormEl').reset();
            el('catError').textContent = '';
            el('catFormTitle').textContent = item ? 'Edit Subtest' : 'Tambah Subtest';
            fillCategories(item ? item.code_category_tc : '');
            if (item) {
                el('catName').value = item.name_subtest_tc;
                el('catActive').value = String(item.is_active);
            }
            el('catForm').showModal();
        }

        function openDelete(item) {
            delId = item.id;
            el('catDelText').textContent = 'Yakin hapus "' + item.name_subtest_tc + '"?';
            el('catDel').showModal();
        }

        el('catFormEl').addEventListener('submit', async e => {
            e.preventDefault();
            const data = new FormData(e.target);
            if (editId) data.append('id', editId);
            el('catSave').disabled = true;
            try {
                const json = await request(editId ? 'update' : 'create', data);
                el('catForm').close();
                toast(json.message);
                await load();
            } catch (err) {
                el('catError').textContent = err.message;
            } finally {
                el('catSave').disabled = false;
            }
        });

        el('catDelOk').onclick = async () => {
            const data = new FormData();
            data.append('id', delId);
            el('catDelOk').disabled = true;
            try {
                const json = await request('delete', data);
                toast(json.message);
                await load();
            } catch (err) {
                toast(err.message, true);
            } finally {
                el('catDelOk').disabled = false;
                el('catDel').close();
            }
        };

        document.querySelectorAll('[data-close]').forEach(b => b.onclick = () => b.closest('dialog').close());
        el('catAdd').onclick = () => openForm(null);
        el('catSearch').oninput = render;
        load();
    })();
</script>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>
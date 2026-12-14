<?php
if (!$this->session->userdata('isLogin')) {
    redirect('web');
}

$canCreateUser = cekAkses(4, 'is_create');
$canUpdateUser = cekAkses(4, 'is_update');
?>

<style>
    .user-page { padding: 26px !important; color: #18212f; }
    .user-page > .container-fluid { max-width: 1360px; margin: 0 auto; padding: 0; }
    .user-directory, .user-dialog .modal-content { border: 1px solid #e2e8f0; border-radius: 12px; background: #fff; }
    .user-directory { overflow: hidden; box-shadow: 0 1px 3px rgba(15, 23, 42, .06); }
    .user-header, .user-toolbar, .user-table-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 14px 20px;
        flex-wrap: wrap;
    }
    .user-header { padding-block: 18px; border-bottom: 1px solid #fed7aa; background: #fff7ed; }
    .user-header h1 { margin: 0; color: #172033; font-size: 23px; font-weight: 800; }
    .user-actions, .user-row-actions, .user-form-actions { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
    .user-form-actions { justify-content: flex-end; }
    .user-row-actions { flex-wrap: nowrap; }
    .user-actions .btn, .user-dialog .btn, .user-icon-button { min-height: 38px; border-radius: 8px; font-size: 13px; font-weight: 600; }
    .user-actions .user-primary, .user-dialog .user-primary { border-color: #c2410c; background: #c2410c; color: #fff; }
    .user-actions .user-primary:hover, .user-dialog .user-primary:hover { border-color: #9a3412; background: #9a3412; }
    .user-actions .button-setting, .user-dialog .user-secondary { border: 1px solid #cbd5e1; background: #fff !important; color: #334155 !important; }
    .user-actions .button-setting:hover, .user-dialog .user-secondary:hover { background: #f1f5f9 !important; }
    .user-directory :focus-visible, .user-dialog :focus-visible { outline: 2px solid #c2410c; outline-offset: 2px; }

    .user-search { flex: 1 1 300px; max-width: 380px; min-width: 0; }
    .user-search .dataTables_filter, .user-search label { display: block; width: 100%; margin: 0; }
    .user-search label { position: relative; }
    .user-search-icon {
        position: absolute;
        top: 12px;
        left: 12px;
        width: 11px;
        height: 11px;
        border: 1.5px solid #64748b;
        border-radius: 50%;
        pointer-events: none;
    }
    .user-search-icon::after { position: absolute; top: 7px; left: 7px; width: 6px; border-top: 1.5px solid #64748b; content: ''; transform: rotate(45deg); transform-origin: left; }
    .user-search .dataTables_filter input {
        width: 100%;
        height: 38px;
        margin: 0 !important;
        padding: 6px 12px 6px 34px !important;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        background: #fff;
        font-size: 13px;
    }
    .user-count { color: #475569; font-size: 13px; }
    .user-sort { display: none; }
    .user-table-wrap { position: relative; overflow-x: auto; }
    .user-directory #userTabel_wrapper { position: relative; }
    .user-directory #userTabel { width: 100% !important; min-width: 650px; margin: 0 !important; color: #334155; font-size: 13px; }
    .user-directory #userTabel thead th, .user-dialog thead th {
        padding: 11px 14px;
        border-bottom: 1px solid #e2e8f0;
        font-weight: 700;
        text-align: left;
        white-space: nowrap;
    }
    .user-directory #userTabel thead th:first-child { min-width: 120px; }
    .user-directory #userTabel thead th:nth-child(3) { min-width: 130px; }
    .user-directory #userTabel tbody td { padding: 10px 14px; border-top: 1px solid #eef2f7; vertical-align: middle; }
    .user-directory #userTabel tbody tr:hover { background: #f8fafc; }
    .user-directory #userTabel .viewUser { color: #9a3412; font-weight: 700; }
    .user-cell-value { overflow-wrap: anywhere; }
    .user-cell-label { display: none; }
    .user-tags { display: flex; gap: 4px; flex-wrap: wrap; }
    .user-tag {
        display: inline-flex;
        padding: 3px 8px;
        border-radius: 6px;
        background: #eaf2fb;
        color: #205280;
        font-size: 12px;
        font-weight: 600;
    }
    .user-status { white-space: nowrap; }
    .user-status.is-active { background: #dcfce7; color: #166534; }
    .user-status.is-inactive { background: #f1f5f9; color: #475569; }
    .user-muted { color: #64748b; }
    .user-icon-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 38px;
        padding: 0 8px;
        border: 1px solid #cbd5e1;
        background: #fff;
        color: #334155;
        cursor: pointer;
    }
    .user-icon-button i { font-size: 17px; }
    .user-row-actions .user-icon-button { flex: 0 0 auto; white-space: nowrap; }
    .user-icon-button:hover { background: #f1f5f9; }
    .user-icon-button.deletUser[data-active="1"], .user-icon-button.hapusMenu { color: #b91c1c; }
    .user-icon-button.deletUser[data-active="0"] { color: #166534; }
    .user-icon-button:disabled { opacity: .55; cursor: wait; }
    .user-directory .dataTables_empty, .user-empty { padding: 22px 14px !important; color: #64748b; text-align: center; }

    .user-table-footer { border-top: 1px solid #eef2f7; }
    .user-table-footer .dataTables_length label { display: flex; align-items: center; gap: 6px; margin: 0; color: #475569; font-size: 13px; }
    .user-table-footer .dataTables_length select { width: auto; min-width: 58px; min-height: 34px; padding: 4px 22px 4px 8px; border: 1px solid #cbd5e1; border-radius: 8px; }
    .user-directory .user-table-footer .dataTables_paginate { margin-left: auto; }
    .user-directory .user-table-footer .pagination { display: flex; gap: 4px; margin: 0; }
    .user-directory .user-table-footer .page-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 28px;
        height: 28px;
        margin: 0;
        padding: 0 7px;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        color: #334155;
        font-size: 12px;
        box-shadow: none;
    }
    .user-directory .user-table-footer .active .page-link { border-color: #c2410c; background: #c2410c; color: #fff; }
    .user-directory .user-table-footer .disabled .page-link { color: #64748b; }

    .user-dialog .modal-dialog { max-width: 570px; }
    #modalAkses .modal-dialog, #modalDetailMenu .modal-dialog { max-width: 790px; }
    .user-dialog .modal-content { box-shadow: 0 20px 50px rgba(15, 23, 42, .2); }
    .user-dialog .modal-header { align-items: center; padding: 15px 20px; border-bottom: 1px solid #fed7aa; background: #fff7ed; }
    .user-dialog .modal-title { margin: 0; color: #172033; font-size: 18px; font-weight: 800; }
    .user-dialog .modal-header .close { color: #334155; opacity: 1; }
    .user-dialog .modal-body { padding: 20px; }
    .user-dialog .modal-footer { padding: 12px 20px; border-top: 1px solid #e2e8f0; background: #f8fafc; }
    .user-dialog label { display: block; margin-bottom: 5px; color: #334155; font-size: 13px; font-weight: 700; }
    .user-dialog .form-control, .user-dialog .select2-selection { min-height: 40px !important; border-color: #cbd5e1; border-radius: 8px; }
    .user-dialog .select2-selection--multiple { height: auto !important; max-height: 122px; overflow-y: auto; }
    .user-dialog .select2-results__options { max-height: 160px; }
    .user-dialog .user-field-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 0 14px; }
    .user-photo { display: flex; align-items: center; gap: 12px; min-width: 0; }
    .user-photo img { width: 54px; height: 54px; border: 1px solid #e2e8f0; border-radius: 10px; object-fit: cover; }
    .user-photo label.btn { display: inline-flex; align-items: center; margin: 0; cursor: pointer; }
    .user-photo input:focus-visible + label { outline: 2px solid #c2410c; outline-offset: 2px; }
    .user-role-editor { margin-bottom: 16px; padding: 14px; border: 1px solid #e2e8f0; border-radius: 8px; background: #f8fafc; }
    .user-dialog h3 { margin: 0 0 12px; color: #172033; font-size: 15px; font-weight: 700; }
    .user-dialog table { width: 100%; margin: 0; font-size: 13px; }
    .user-dialog table td { padding: 9px 12px; border-top: 1px solid #e2e8f0; vertical-align: middle; }
    .user-dialog table td:first-child { overflow-wrap: anywhere; }
    #tabelAkses { table-layout: fixed; }
    #tabelAkses .user-role-name { width: 28%; }
    #tabelAkses .user-role-actions { width: 108px; }
    #tabelAkses .user-role-summary { display: -webkit-box; overflow: hidden; -webkit-box-orient: vertical; -webkit-line-clamp: 2; color: #64748b; overflow-wrap: anywhere; }
    #tabelAkses .detailMenu { padding: 0; border: 0; background: transparent; color: #9a3412; font-weight: 700; text-decoration: underline; }
    #formAkses .select2-selection__choice { max-width: 100%; white-space: normal; overflow-wrap: anywhere; }
    #modalAkses .select2-results__option[aria-selected="true"]::after { margin-left: 8px; content: '✓'; }
    .user-permission-table th:not(:first-child), .user-permission-table td:not(:first-child) { text-align: center; }
    .user-permission-state { color: #b91c1c; font-weight: 700; }
    .user-permission-state.is-granted { color: #166534; }

    @media (max-width: 767px) {
        .user-page { padding: 14px 10px !important; }
        .user-header, .user-toolbar, .user-table-footer { padding-inline: 12px; }
        .user-toolbar { gap: 8px; }
        .user-search { flex-basis: 100%; max-width: none; }
        .user-sort {
            display: block;
            min-width: 0;
            max-width: 55%;
            margin-left: auto;
            padding: 5px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background: #fff;
            color: #334155;
            font-size: 12px;
        }
        .user-directory #userTabel { display: block; min-width: 0; }
        .user-directory #userTabel thead { position: absolute; width: 1px; height: 1px; overflow: hidden; clip-path: inset(50%); white-space: nowrap; }
        .user-directory #userTabel thead:focus-within { position: static; display: block; width: auto; height: auto; overflow: visible; clip-path: none; }
        .user-directory #userTabel tbody, .user-directory #userTabel tbody tr { display: block; }
        .user-directory #userTabel tbody tr { padding: 8px 12px; border-top: 1px solid #e2e8f0; }
        .user-directory #userTabel tbody td { display: grid; grid-template-columns: minmax(72px, 27%) minmax(0, 1fr); align-items: center; gap: 8px; padding: 4px 0; border: 0; }
        .user-directory #userTabel tbody .dataTables_empty { display: block; }
        .user-cell-label { display: block; color: #475569; font-size: 12px; }
        .user-directory #userTabel .viewUser { font-size: 14px; }
        .user-dialog .modal-header, .user-dialog .modal-body, .user-dialog .modal-footer { padding-inline: 14px; }
    }

    @media (max-width: 575px) {
        .user-directory .user-table-footer .page-item:not(.previous):not(.active):not(.next) { display: none; }
        .user-dialog .user-field-grid { grid-template-columns: 1fr; }
        .user-dialog table td, .user-dialog thead th { padding: 8px 5px; }
        #tabelAkses .user-role-name { width: 38%; }
        #tabelAkses .user-role-actions { width: 90px; }
        #tabelAkses .user-row-actions { gap: 4px; }
        .user-permission-table .user-icon-button { min-width: 32px; min-height: 32px; }
    }
</style>

<div class="main-panel">
    <div class="content user-page">
        <div class="container-fluid">
            <section class="user-directory" aria-labelledby="user-page-title">
                <header class="user-header">
                    <h1 id="user-page-title">Data User</h1>
                    <?php if ($canCreateUser || $canViewRoleSettings): ?>
                        <div class="user-actions">
                            <?php if ($canViewRoleSettings): ?>
                                <button type="button" class="btn button-setting" data-toggle="modal" data-target="#modalAkses">
                                    <i class="fa fa-cog"></i> Pengaturan Akses
                                </button>
                            <?php endif; ?>
                            <?php if ($canCreateUser): ?>
                                <button type="button" class="btn user-primary" id="btnTambahUser">
                                   <i class="fa fa-database"></i>  Tambah 
                                </button>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </header>

                <div class="user-toolbar">
                    <div class="user-search"></div>
                    <div class="user-count" role="status"></div>
                    <select class="user-sort" aria-label="Urutkan pengguna">
                        <option value="0:asc">Nama A–Z</option>
                        <option value="0:desc">Nama Z–A</option>
                        <option value="1:asc">Username A–Z</option>
                        <option value="1:desc">Username Z–A</option>
                    </select>
                </div>

                <div class="user-table-wrap">
                    <table id="userTabel" class="table" role="table" aria-label="Daftar pengguna">
                        <thead role="rowgroup">
                            <tr role="row">
                                <th scope="col" role="columnheader">Nama</th>
                                <th scope="col" role="columnheader">Username</th>
                                <th scope="col" role="columnheader">Email</th>
                                <th scope="col" role="columnheader">Role</th>
                                <th scope="col" role="columnheader">Status</th>
                                <?php if ($canUpdateUser): ?>
                                    <th scope="col" role="columnheader">Aksi</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody role="rowgroup"></tbody>
                    </table>
                </div>

                <div class="user-table-footer"></div>
            </section>
        </div>
    </div>

<?php if ($canCreateUser || $canUpdateUser): ?>
<div class="modal fade user-dialog" id="modalTambahUser" tabindex="-1" role="dialog" aria-labelledby="user-form-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
        <form id="formUser" class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="user-form-title">Tambah Pengguna</h2>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="idUser" name="idUser">
                <div class="form-group">
                    <label for="nama">Nama lengkap</label>
                    <input class="form-control" id="nama" name="nama" type="text" autocomplete="off" required>
                </div>
                <div class="user-field-grid">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input class="form-control" id="username" name="username" type="text" autocomplete="off" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input class="form-control" id="email" name="email" type="email" autocomplete="off">
                    </div>
                </div>
                <div class="form-group">
                    <label for="password">Kata sandi</label>
                    <input class="form-control" id="password" name="password" type="password" autocomplete="new-password" aria-describedby="user-password-hint" required>
                    <small id="user-password-hint" class="form-text user-muted" hidden>Kosongkan untuk mempertahankan kata sandi saat ini.</small>
                </div>
                <div class="form-group">
                    <label for="akses">Role</label>
                    <select id="akses" name="akses[]" multiple>
                        <?php foreach ($assignableUserRoles as $role): ?>
                            <option value="<?= (int) $role->id ?>"><?= html_escape($role->role_name) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <div class="user-photo">
                        <img id="outputgambar" src="<?= base_url('assets/img/noimage.jpeg') ?>" alt="Pratinjau foto profil">
                        <input type="file" class="sr-only" id="foto" accept="image/*">
                        <label for="foto" class="btn user-secondary">Pilih Foto Profil</label>
                        <input type="hidden" id="foto64" name="foto64">
                    </div>
                </div>
                <div class="alert alert-danger mb-0" id="user-form-error" role="alert" hidden></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn user-secondary" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn user-primary" id="btnSimpan">Simpan</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<?php if ($canViewRoleSettings): ?>
<div class="modal fade user-dialog" id="modalAkses" tabindex="-1" role="dialog" aria-labelledby="user-access-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="user-access-title">Pengaturan Akses</h2>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <?php if ($canCreateRole || $canUpdateRole): ?>
                    <form id="formAkses" class="user-role-editor"<?= $canCreateRole ? '' : ' hidden' ?>>
                        <h3 id="user-role-editor-title">Tambah Role</h3>
                        <input type="hidden" id="idRole" name="idRole">
                        <div class="form-group">
                            <label for="namaAkses">Nama role</label>
                            <input class="form-control" id="namaAkses" name="namaAkses" type="text" required>
                        </div>
                        <div class="form-group">
                            <label for="aksesMenu">Menu</label>
                            <select id="aksesMenu" name="aksesMenu[]" multiple>
                                <?php foreach ($pilihMenu as $menu): ?>
                                    <option value="<?= (int) $menu->id ?>"><?= html_escape($menu->menu_name) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="alert alert-danger" id="user-role-error" role="alert" hidden></div>
                        <div class="user-form-actions">
                            <button type="button" class="btn user-secondary" id="btnBatalAkses" hidden>Batal Ubah</button>
                            <button type="submit" class="btn user-primary" id="btnTambahAkses"> <i class="fa fa-database"></i>  Tambah Role</button>
                        </div>
                    </form>
                <?php endif; ?>

                <h3>Daftar Role</h3>
                <table id="tabelAkses" class="table">
                    <thead>
                        <tr>
                            <th scope="col" class="user-role-name">Role</th>
                            <th scope="col">Menu</th>
                            <?php if ($canUpdateRole): ?><th scope="col" class="user-role-actions">Aksi</th><?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($menuAkses as $role): ?>
                            <tr>
                                <td><?= html_escape($role->role_name) ?></td>
                                <td>
                                    <button type="button" class="detailMenu" data-role="<?= (int) $role->id ?>" data-name="<?= html_escape($role->role_name) ?>">Lihat izin</button>
                                    <div class="user-role-summary"><?= html_escape($role->menu_names ?: 'Belum ada menu') ?></div>
                                </td>
                                <?php if ($canUpdateRole): ?>
                                    <td>
                                        <div class="user-row-actions">
                                            <button type="button" class="user-icon-button editMenu" data-role="<?= (int) $role->id ?>" title="Ubah role" aria-label="Ubah role">
                                                <i class="la la-pencil" aria-hidden="true"></i>
                                            </button>
                                            <?php if ((int) $role->id !== 1): ?>
                                                <button type="button" class="user-icon-button hapusMenu" data-role="<?= (int) $role->id ?>" title="Hapus role" aria-label="Hapus role">
                                                    <i class="la la-trash" aria-hidden="true"></i>
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn user-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade user-dialog" id="modalDetailMenu" tabindex="-1" role="dialog" aria-labelledby="user-permission-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="user-permission-title">Hak Akses Menu</h2>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="modalRoleId">
                <h3 id="user-permission-role"></h3>
                <p class="small user-muted">Izin Ubah mencakup ubah dan hapus.</p>
                <div class="alert alert-danger" id="user-permission-error" role="alert" hidden></div>
                <table class="table user-permission-table">
                    <thead>
                        <tr>
                            <th scope="col">Menu</th>
                            <th scope="col">Lihat</th>
                            <th scope="col">Tambah</th>
                            <th scope="col">Ubah</th>
                        </tr>
                    </thead>
                    <tbody id="detailMenuBody"></tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn user-secondary" data-dismiss="modal">Kembali ke Daftar Role</button>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
$(function () {
    const directory = $('#userTabel');
    const userModal = $('#modalTambahUser');
    const accessModal = $('#modalAkses');
    const detailModal = $('#modalDetailMenu');
    const defaultPhoto = <?= json_encode(base_url('assets/img/noimage.jpeg'), JSON_HEX_TAG) ?>;
    const userUrls = <?= json_encode([
        'list' => base_url('user/getDataUser'),
        'get' => base_url('user/getUserId'),
        'create' => base_url('user/simpanUser'),
        'update' => base_url('user/editUser'),
        'status' => base_url('user/delUserId'),
        'roles' => base_url('user/getDataRoles'),
        'role' => base_url('user/getMenuByRole'),
        'createRole' => base_url('user/simpanMenu'),
        'updateRole' => base_url('user/updateMenu'),
        'deleteRole' => base_url('user/hapusMenuAkses'),
        'permissions' => base_url('user/getDetailMenuRole'),
        'updatePermission' => base_url('user/updateMenuAccessSingle'),
    ], JSON_HEX_TAG) ?>;
    let roles = <?= json_encode(array_column($roles, 'role_name', 'id'), JSON_INVALID_UTF8_SUBSTITUTE | JSON_HEX_TAG | JSON_FORCE_OBJECT) ?>;
    let backToRoles = null;
    let accessOpening = false;
    let userOpening = false;

    function post(url, data) {
        return $.ajax({url: url, method: 'POST', data: data, dataType: 'json'});
    }

    function failureMessage(xhr, fallback) {
        return xhr.status === 403 ? 'Anda tidak memiliki izin untuk melakukan tindakan ini.' : fallback;
    }

    function showError(id, message) {
        $(id).text(message || '').prop('hidden', !message);
    }

    function notifyError(message) {
        Swal.fire('Terjadi kesalahan', message, 'error');
    }

    function notifySuccess(message) {
        Swal.fire({title: message, icon: 'success', timer: 1300, showConfirmButton: false, returnFocus: false});
    }

    $('#akses').select2({width: '100%', dropdownParent: userModal, placeholder: 'Pilih satu atau beberapa role'});
    $('#aksesMenu').select2({width: '100%', dropdownParent: accessModal, placeholder: 'Pilih menu untuk role ini'});

    const headers = directory.find('thead th').map(function () { return this.textContent.trim(); }).get();
    const textRenderer = $.fn.dataTable.render.text();
    const numberFormat = new Intl.NumberFormat('id-ID');
    const userTable = directory.DataTable({
        dom: 'lfrtp',
        processing: true,
        serverSide: true,
        autoWidth: false,
        searchDelay: 300,
        pageLength: 10,
        info: false,
        ajax: {url: userUrls.list, type: 'POST'},
        language: {
            search: '<span class="sr-only">Cari pengguna</span><span class="user-search-icon" aria-hidden="true"></span>_INPUT_',
            searchPlaceholder: 'Cari nama, username, atau email',
            lengthMenu: 'Tampilkan _MENU_ data',
            processing: 'Memuat pengguna…',
            zeroRecords: 'Tidak ada pengguna yang cocok dengan pencarian.',
            emptyTable: 'Belum ada pengguna.',
            paginate: {
                previous: '<span aria-hidden="true">‹</span><span class="sr-only">Sebelumnya</span>',
                next: '<span aria-hidden="true">›</span><span class="sr-only">Berikutnya</span>'
            }
        },
        columnDefs: [{
            targets: '_all',
            createdCell: function (cell, data, record, row, column) {
                $(cell).attr('role', 'cell').wrapInner('<div class="user-cell-value"></div>').prepend(
                    $('<span>', {class: 'user-cell-label', 'aria-hidden': 'true'}).text(headers[column])
                );
            }
        }],
        columns: [
            {data: 'nama'},
            {data: 'username', render: textRenderer, defaultContent: '—'},
            {data: 'email', orderable: false, render: textRenderer, defaultContent: '—'},
            {
                data: 'role',
                orderable: false,
                render: function (ids) {
                    if (!ids) return '<span class="user-muted">Tanpa role</span>';

                    const badges = $('<div>', {class: 'user-tags'});
                    ids.split(',').forEach(function (id) {
                        badges.append($('<span>', {class: 'user-tag'}).text(roles[id.trim()] || 'Role tidak dikenal'));
                    });
                    return badges.prop('outerHTML');
                }
            },
            {
                data: 'is_active',
                orderable: false,
                render: function (active) {
                    return Number(active) === 1
                        ? '<span class="user-tag user-status is-active">Aktif</span>'
                        : '<span class="user-tag user-status is-inactive">Nonaktif</span>';
                }
            },
            <?php if ($canUpdateUser): ?>
                {data: 'aksi', orderable: false, searchable: false}
            <?php endif; ?>
        ],
        createdRow: function (row) { row.setAttribute('role', 'row'); },
        drawCallback: function () {
            const page = this.api().page.info();
            const count = page.recordsDisplay === page.recordsTotal
                ? numberFormat.format(page.recordsTotal) + ' pengguna'
                : numberFormat.format(page.recordsDisplay) + ' dari ' + numberFormat.format(page.recordsTotal) + ' pengguna';
            $('.user-count').text(count);
        },
        initComplete: function () {
            const wrapper = $(this.api().table().container());
            wrapper.find('.dataTables_filter').appendTo('.user-search');
            wrapper.find('.dataTables_length, .dataTables_paginate').appendTo('.user-table-footer');
        }
    });

    const userSort = $('.user-sort');
    userSort.on('change', function () {
        const [column, direction] = this.value.split(':');
        userTable.order([Number(column), direction]).draw();
    });
    directory.on('order.dt', function () {
        userSort.val(userTable.order()[0].join(':'));
    });

    function openUserForm(data) {
        const editing = Boolean(data);
        $('#formUser')[0].reset();
        $('#user-form-title').text(editing ? 'Ubah Pengguna' : 'Tambah Pengguna');
        $('#idUser').val(editing ? data.user_id : '');
        $('#nama').val(editing ? data.nama : '');
        $('#username').val(editing ? data.username : '');
        $('#email').val(editing ? data.email : '');
        $('#password').prop('required', !editing);
        $('#user-password-hint').prop('hidden', !editing);
        $('#akses').val(editing ? data.akses : []).trigger('change');
        $('#foto64').val(editing ? data.foto : '');
        $('#outputgambar').attr('src', editing && data.foto ? data.foto : defaultPhoto);
        $('#btnSimpan').prop('disabled', false).text('Simpan');
        showError('#user-form-error');
        userModal.modal('show');
    }

    $('#btnTambahUser').on('click', function () { openUserForm(); });
    userModal.on('show.bs.modal', function () { userOpening = true; });
    userModal.on('shown.bs.modal', function () {
        userOpening = false;
        $('#nama').trigger('focus');
    });

    $('#foto').on('change', function () {
        const input = this;
        const file = input.files[0];
        if (!file) return;

        const reader = new FileReader();
        $('#btnSimpan').prop('disabled', true);
        showError('#user-form-error');
        reader.onload = function () {
            if (input.files[0] !== file) return;
            $('#foto64').val(reader.result);
            $('#outputgambar').attr('src', reader.result);
            $('#btnSimpan').prop('disabled', false);
        };
        reader.onerror = function () {
            if (input.files[0] !== file) return;
            input.value = '';
            showError('#user-form-error', 'Foto tidak dapat dibaca. Pilih file lain.');
            $('#btnSimpan').prop('disabled', false);
        };
        reader.readAsDataURL(file);
    });

    directory.on('click', '.editUser', function () {
        const button = $(this).prop('disabled', true);
        post(userUrls.get, {userid: button.data('userId')}).done(function (response) {
            if (response.success) openUserForm(response.data);
            else notifyError('Data pengguna tidak ditemukan.');
        }).fail(function (xhr) {
            notifyError(failureMessage(xhr, 'Data pengguna tidak dapat dimuat.'));
        }).always(function () {
            button.prop('disabled', false);
        });
    });

    $('#formUser').on('submit', function (event) {
        event.preventDefault();
        const button = $('#btnSimpan');
        if (button.prop('disabled')) return;

        const editing = Boolean($('#idUser').val());
        button.prop('disabled', true).text('Menyimpan…');
        showError('#user-form-error');
        post(editing ? userUrls.update : userUrls.create, $(this).serialize()).done(function (response) {
            if (!response.success) {
                showError('#user-form-error', response.message || 'Data pengguna tidak dapat disimpan.');
                return;
            }
            if (userOpening) userModal.one('shown.bs.modal', function () { userModal.modal('hide'); });
            else userModal.modal('hide');
            userTable.ajax.reload(null, false);
            notifySuccess('Data pengguna tersimpan');
        }).fail(function (xhr) {
            showError('#user-form-error', failureMessage(xhr, 'Data pengguna tidak dapat disimpan.'));
        }).always(function () {
            button.prop('disabled', false).text('Simpan');
        });
    });

    directory.on('click', '.deletUser', function () {
        const button = $(this);
        const active = button.data('active') === 1;
        Swal.fire({
            title: active ? 'Nonaktifkan pengguna?' : 'Aktifkan pengguna?',
            text: active ? 'Pengguna ini tidak dapat masuk setelah dinonaktifkan.' : 'Pengguna dapat masuk kembali.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: active ? 'Nonaktifkan' : 'Aktifkan',
            confirmButtonColor: active ? '#b91c1c' : '#166534',
            cancelButtonText: 'Batal'
        }).then(function (result) {
            if (!result.isConfirmed) return;

            button.prop('disabled', true);
            post(userUrls.status, {userid: button.data('userId'), status: Number(active)}).done(function (response) {
                if (response.success) {
                    userTable.ajax.reload(null, false);
                    notifySuccess(active ? 'Pengguna dinonaktifkan' : 'Pengguna diaktifkan');
                } else {
                    notifyError('Status pengguna tidak dapat diubah.');
                }
            }).fail(function (xhr) {
                notifyError(failureMessage(xhr, 'Status pengguna tidak dapat diubah.'));
            }).always(function () {
                button.prop('disabled', false);
            });
        });
    });

    <?php if ($canViewRoleSettings): ?>
    function resetRoleForm() {
        const form = $('#formAkses');
        if (!form.length) return;

        form[0].reset();
        form.prop('hidden', <?= $canCreateRole ? 'false' : 'true' ?>);
        $('#aksesMenu').val([]).trigger('change');
        $('#idRole').val('');
        $('#btnBatalAkses').prop('hidden', true);
        $('#user-role-editor-title, #btnTambahAkses').text('Tambah Role');
        showError('#user-role-error');
    }

    function refreshRoleList() {
        $('#tabelAkses tbody').load(window.location.href + ' #tabelAkses tbody > tr', function (response, status) {
            if (status === 'error') notifyError('Daftar role belum dapat dimuat ulang.');
        });

        $.getJSON(userUrls.roles).done(function (response) {
            roles = {};
            const selector = $('#akses').empty();
            response.data.forEach(function (role) {
                roles[role.id] = role.role_name;
                selector.append(new Option(role.role_name, role.id));
            });
            selector.trigger('change');
            userTable.ajax.reload(null, false);
        }).fail(function () {
            notifyError('Pilihan role pengguna belum dapat dimuat ulang.');
        });
    }

    accessModal.on('show.bs.modal', function () { accessOpening = true; });
    accessModal.on('shown.bs.modal', function () { accessOpening = false; });
    accessModal.on('hidden.bs.modal', function () {
        if (!backToRoles) resetRoleForm();
    });

    $('#btnBatalAkses').on('click', resetRoleForm);

    accessModal.on('click', '.editMenu', function () {
        const button = $(this).prop('disabled', true);
        post(userUrls.role, {roleId: button.data('role')}).done(function (response) {
            if (!response.success) {
                notifyError('Role tidak ditemukan.');
                return;
            }
            const role = response.data;
            $('#formAkses').prop('hidden', false);
            $('#idRole').val(role.id);
            $('#namaAkses').val(role.role_name);
            const selectedMenus = (role.id_menus || '').split(',').map(id => id.trim()).filter(Boolean);
            $('#aksesMenu').val(selectedMenus).trigger('change');
            $('#user-role-editor-title').text('Ubah Role');
            $('#btnTambahAkses').text('Simpan Perubahan');
            $('#btnBatalAkses').prop('hidden', false);
            showError('#user-role-error');
            $('#namaAkses').trigger('focus');
        }).fail(function (xhr) {
            notifyError(failureMessage(xhr, 'Role tidak dapat dimuat.'));
        }).always(function () {
            button.prop('disabled', false);
        });
    });

    $('#formAkses').on('submit', function (event) {
        event.preventDefault();
        const editing = Boolean($('#idRole').val());
        const button = $('#btnTambahAkses').prop('disabled', true).text('Menyimpan…');
        showError('#user-role-error');
        post(editing ? userUrls.updateRole : userUrls.createRole, $(this).serialize()).done(function (response) {
            if (response.success) {
                resetRoleForm();
                refreshRoleList();
                notifySuccess('Role tersimpan');
            } else {
                showError('#user-role-error', response.message || 'Role tidak dapat disimpan.');
            }
        }).fail(function (xhr) {
            showError('#user-role-error', failureMessage(xhr, 'Role tidak dapat disimpan.'));
        }).always(function () {
            button.prop('disabled', false).text($('#idRole').val() ? 'Simpan Perubahan' : 'Tambah Role');
        });
    });

    accessModal.on('click', '.hapusMenu', function () {
        const button = $(this);
        Swal.fire({
            title: 'Hapus role?',
            text: 'Role dan izin menunya akan dilepas dari semua pengguna yang memilikinya.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#b91c1c',
            confirmButtonText: 'Hapus Role',
            cancelButtonText: 'Batal'
        }).then(function (result) {
            if (!result.isConfirmed) return;

            button.prop('disabled', true);
            post(userUrls.deleteRole + '/' + button.data('role')).done(function (response) {
                if (response.success) {
                    resetRoleForm();
                    refreshRoleList();
                    notifySuccess('Role dihapus');
                } else {
                    notifyError('Role tidak dapat dihapus.');
                }
            }).fail(function (xhr) {
                notifyError(failureMessage(xhr, 'Role tidak dapat dihapus.'));
            }).always(function () {
                button.prop('disabled', false);
            });
        });
    });

    function setPermissionState(control, granted) {
        control.toggleClass('is-granted', granted);
        control.empty().append(
            $('<span>', {'aria-hidden': 'true'}).text(granted ? '✓' : '×')
        );
        if (control.is('button')) {
            control.attr('aria-pressed', String(granted));
        } else {
            control.append($('<span>', {class: 'sr-only'}).text(granted ? 'Diizinkan' : 'Tidak diizinkan'));
        }
    }

    accessModal.on('click', '.detailMenu', function () {
        const button = $(this).prop('disabled', true);
        const roleId = button.data('role');

        post(userUrls.permissions, {roleId: roleId}).done(function (response) {
            if (!response.success) {
                notifyError('Izin menu tidak dapat dimuat.');
                return;
            }

            $('#modalRoleId').val(roleId);
            $('#user-permission-role').text(button.attr('data-name'));
            showError('#user-permission-error');
            const body = $('#detailMenuBody').empty();
            response.data.forEach(function (menu) {
                const row = $('<tr>').append($('<td>').text(menu.menu_name));
                [
                    ['is_view', 'Lihat'],
                    ['is_create', 'Tambah'],
                    ['is_update', 'Ubah']
                ].forEach(function ([field, label]) {
                    const editable = <?= $canUpdateRole ? 'true' : 'false' ?> && field !== 'is_view';
                    const control = editable
                        ? $('<button>', {
                            type: 'button',
                            class: 'user-icon-button user-permission-state toggle-akses',
                            'aria-label': label + ' untuk ' + menu.menu_name,
                            'data-menu': menu.menu_id,
                            'data-field': field
                        })
                        : $('<span>', {class: 'user-permission-state'});
                    setPermissionState(control, Number(menu[field]) === 1);
                    row.append($('<td>').append(control));
                });
                body.append(row);
            });

            if (!response.data.length) {
                body.append('<tr><td colspan="4" class="user-empty">Role ini belum memiliki menu.</td></tr>');
            }

            function openPermissions() {
                if (!accessModal.hasClass('show')) return;

                backToRoles = button;
                accessModal.one('hidden.bs.modal', function () { detailModal.modal('show'); }).modal('hide');
            }
            if (accessOpening) accessModal.one('shown.bs.modal', openPermissions);
            else openPermissions();
        }).fail(function (xhr) {
            notifyError(failureMessage(xhr, 'Izin menu tidak dapat dimuat.'));
        }).always(function () {
            button.prop('disabled', false);
        });
    });

    detailModal.on('hidden.bs.modal', function () {
        if (!backToRoles) return;

        const trigger = backToRoles;
        backToRoles = null;
        accessModal.one('shown.bs.modal', function () { trigger.trigger('focus'); }).modal('show');
    });

    detailModal.on('click', '.toggle-akses', function () {
        const button = $(this).prop('disabled', true);
        const granted = button.attr('aria-pressed') !== 'true';
        showError('#user-permission-error');

        post(userUrls.updatePermission, {
            role_id: $('#modalRoleId').val(),
            menu_id: button.data('menu'),
            field: button.data('field'),
            value: Number(granted)
        }).done(function (response) {
            if (response.success) {
                setPermissionState(button, granted);
            } else {
                showError('#user-permission-error', 'Perubahan izin tidak dapat disimpan.');
            }
        }).fail(function (xhr) {
            showError('#user-permission-error', failureMessage(xhr, 'Perubahan izin tidak dapat disimpan.'));
        }).always(function () {
            button.prop('disabled', false);
        });
    });
    <?php endif; ?>
});
</script>

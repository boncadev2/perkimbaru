

<?php 
if($this->session->userdata('isLogin') != TRUE ) {  
   redirect('web');
}
?>

<style>
    .user-page { min-height: calc(100vh - var(--header-height)); padding: 28px !important; color: #18212f; background: #f8fafc !important; }
    .user-page > .container-fluid { max-width: 1400px; margin: 0 auto; padding: 0; }
    .user-page .page-header { margin-bottom: 0 !important; padding: 22px 24px 0; border: 1px solid #e7edf3; border-radius: 8px; background: #fff; box-shadow: 0 12px 30px rgba(15, 23, 42, .06); }
    .user-page .page-title { margin: 0; color: #111827; font-size: 22px; font-weight: 800; }
    .user-page .page-header > span { display: block; margin-top: 5px; color: #64748b; font-size: 13px; }
    .user-toolbar { display: flex; align-items: center; justify-content: space-between; gap: 14px; padding: 18px 0 8px; flex-wrap: wrap; }
    .user-actions, .user-search { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
    .user-page .dt-button { margin: 0 !important; padding: 9px 13px !important; border: 0 !important; border-radius: 8px !important; color: #fff !important; background: #1769aa !important; box-shadow: none !important; font-weight: 800; }
    .user-page .dt-button:hover { background: #125487 !important; transform: translateY(-1px); }
    .user-page .dataTables_filter { float: none !important; margin: 0 !important; }
    .user-page .dataTables_filter label { margin: 0; color: #475569; font-size: 13px; font-weight: 700; }
    .user-page .dataTables_filter input { width: 260px; height: 38px; margin-left: 8px !important; border: 1px solid #cbd5e1 !important; border-radius: 8px !important; }
    .user-table-wrap { overflow-x: auto; padding: 0 0 8px; }
    .user-page #userTabel { min-width: 850px; margin: 0 !important; border: 0; font-size: 13px; }
    .user-page #userTabel thead th { padding: 12px 14px; border: 0 !important; color: #fff; background: #243447; font-size: 11px; font-weight: 800; text-align: left; text-transform: uppercase; white-space: nowrap; }
    .user-page #userTabel tbody tr { background: #fff; transition: background-color .15s ease; }
    .user-page #userTabel tbody tr:hover { background: #fff7ed; }
    .user-page #userTabel tbody td { padding: 13px 14px; border-top: 1px solid #e7edf3; border-bottom: 1px solid #e7edf3; color: #334155; vertical-align: middle; }
    .user-page #userTabel tbody td:first-child { border-left: 1px solid #e7edf3; border-radius: 8px 0 0 8px; color: #162033; font-weight: 800; }
    .user-page #userTabel tbody td:last-child { border-right: 1px solid #e7edf3; border-radius: 0 8px 8px 0; }
    .user-page .badge-role { display: inline-flex; margin: 2px 4px 2px 0; padding: 5px 9px; border-radius: 999px; color: #1769aa; background: #eef5ff; font-size: 11px; font-weight: 800; }
    .user-table-footer { display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 8px 0 18px; flex-wrap: wrap; }
    .user-page .dataTables_length label { color: #64748b; font-size: 13px; font-weight: 700; }
    .user-page .dataTables_length select { padding: 4px 8px; border: 1px solid #cbd5e1; border-radius: 8px; }
    .user-page .dataTables_paginate { float: none !important; }
    .user-page .dataTables_paginate .paginate_button { margin: 0 2px !important; border: 1px solid #e2e8f0 !important; border-radius: 8px !important; color: #334155 !important; }
    .user-page .dataTables_paginate .paginate_button.current { border-color: #1769aa !important; color: #fff !important; background: #1769aa !important; }
    #modalTambahUser .modal-content, #modalAkses .modal-content, #modalDetailMenu .modal-content { overflow: hidden; border: 1px solid #e2e8f0; border-radius: 8px; box-shadow: 0 20px 50px rgba(15, 23, 42, .22); }
    #modalTambahUser .modal-header, #modalAkses .modal-header, #modalDetailMenu .modal-header { padding: 16px 20px; border: 0; color: #fff; background: #243447 !important; }
    #modalTambahUser .modal-title, #modalAkses .modal-title, #modalDetailMenu .modal-title { font-size: 16px; font-weight: 800; }
    #modalTambahUser .modal-body, #modalAkses .modal-body, #modalDetailMenu .modal-body { padding: 22px; background: #fff; }
    #modalTambahUser .modal-footer, #modalAkses .modal-footer, #modalDetailMenu .modal-footer { border-top: 1px solid #edf2f7; background: #fbfcfe; }
    #modalTambahUser .form-control, #modalAkses .form-control, #modalDetailMenu .form-control, #modalTambahUser .select2-selection, #modalAkses .select2-selection { min-height: 38px; border: 1px solid #cbd5e1 !important; border-radius: 6px !important; }
    #modalTambahUser .input-group-text, #modalAkses .input-group-text { border: 1px solid #cbd5e1; color: #1769aa; background: #eef5ff; }
    #modalTambahUser label, #modalAkses label { color: #475569; font-size: 13px; font-weight: 700; }
    #modalAkses .input-group { display: flex; align-items: stretch; width: 100%; }
    #modalAkses .input-group .select2-container { flex: 1 1 auto; width: auto !important; min-width: 0; }
    #modalAkses .select2-container--default .select2-selection--multiple { height: 112px !important; min-height: 38px; overflow-y: auto; padding: 5px 6px; border: 1px solid #cbd5e1; border-radius: 0 6px 6px 0; }
    #modalAkses .select2-container--default .select2-selection--multiple .select2-selection__rendered { display: block; min-height: 100%; padding: 0; }
    #modalAkses .select2-container--default .select2-selection--multiple .select2-selection__choice { display: inline-flex; align-items: center; float: none; margin: 2px 4px 2px 0; padding: 4px 8px; border: 0; border-radius: 999px; color: #1769aa; background: #eef5ff; font-size: 11px; }
    #modalAkses .select2-container--default .select2-selection--multiple .select2-selection__choice__remove { color: #1769aa; margin-right: 5px; }
    #modalAkses .select2-dropdown { border-color: #cbd5e1; box-shadow: 0 12px 25px rgba(15, 23, 42, .14); }
    #modalAkses .modal-body { overflow: visible; }
    #modalAkses .modal-dialog { max-width: 900px; }
    #modalAkses #tabelAkses { width: 100% !important; table-layout: fixed; }
    #modalAkses #tabelAkses th:nth-child(1), #modalAkses #tabelAkses td:nth-child(1) { width: 24%; }
    #modalAkses #tabelAkses th:nth-child(2), #modalAkses #tabelAkses td:nth-child(2) { width: 56%; }
    #modalAkses #tabelAkses th:nth-child(3), #modalAkses #tabelAkses td:nth-child(3) { width: 20%; text-align: center; }
    #modalAkses #tabelAkses td:nth-child(2) { overflow-wrap: anywhere; line-height: 1.5; }
    #modalDetailMenu .modal-dialog { max-width: 760px; }
    #modalDetailMenu table { width: 100%; table-layout: fixed; }
    #modalDetailMenu table td:first-child { width: 64%; }
    #modalDetailMenu table td:not(:first-child) { width: 12%; text-align: center; }
    #modalDetailMenu .toggle-akses { display: inline-flex; align-items: center; justify-content: center; width: 30px; height: 30px; border-radius: 50%; background: #f8fafc; }
    #modalTambahUser #outputgambar { width: 120px; height: 140px; border: 1px solid #e2e8f0; border-radius: 8px !important; object-fit: cover; }
    #modalAkses #tabelAkses, #modalDetailMenu table { margin: 0; font-size: 13px; }
    #modalAkses #tabelAkses thead th, #modalDetailMenu table thead td { color: #fff; background: #243447; font-weight: 700; }
    #modalAkses #tabelAkses td, #modalAkses #tabelAkses th, #modalDetailMenu table td { padding: 10px 12px; border-color: #e2e8f0; vertical-align: middle; }
    @media (max-width: 768px) {
        .user-page { padding: 16px 10px !important; }
        .user-toolbar, .user-table-footer { align-items: stretch; flex-direction: column; }
        .user-page .dataTables_filter input { width: 100%; margin: 8px 0 0 !important; }
        #modalTambahUser .modal-body, #modalAkses .modal-body, #modalDetailMenu .modal-body { padding: 16px; }
    }
</style>

		<div class="main-panel">
		<div class="content user-page">
			<div class="container-fluid">
				 <div class="page-header mb-4">
                        
                            <h5 class="page-title mb-0">
                                <!-- <i class="fa fa-tint text-primary mr-2"></i> -->
                               <i class="la la-users mr-2"></i>Data User
                            </h5>
                            <span class="text-muted mb-0 small">
                                Menampilkan informasi data user
                            </span>

                        <div class="user-toolbar">
                            <div class="user-actions"></div>
                            <div class="user-search"></div>
                        </div>

                        <div class="user-table-wrap">
                            <table id="userTabel" class="table table-bordered table-hover dt-responsive" cellspacing="0" width="100%">
                                <thead>
                                <tr bgcolor="#4BACC6" >
									<!-- <th>No</th> -->
                                    <th class="text-center"  style="color:white; font-size:10pt;">Nama</th>
                                    <th class="text-center"  style="color:white; font-size:10pt;">Username</th>
                                    <th class="text-center"  style="color:white; font-size:10pt;">Email</th>
									<th class="text-center"  style="color:white; font-size:10pt;">Role</th>

                                    <?php if (cekAkses(4, 'is_update')) : ?>
                                        
                                        <th class="text-center"  style="color:white; font-size:10pt;">Aksi</th>
                                    <?php endif; ?>
                            
                                </tr>

                            </table>

                        </div>
                        <div class="user-table-footer"></div>
                    </div>
              </div>
            </div>      
   


<!-- Modal -->
<div class="modal fade" id="modalTambahUser"  role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
				<div class="modal-header bg-secondary">
					<h6 class="modal-title text-white"><i class="la la-user-plus "></i> Tambah User</h6>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
            <div class="modal-body">
            <div class="col-lg-12 ms-lg-auto">
                <div class="mt-4 mt-lg-0">
                <div class="col-lg-12">
                
                    <div id="isiModaluser">
                        <div class="card-body">
                                <form  id="formUser">
                                <div class="row mb-2">
                                    <label for="horizontal-firstname-input" class="col-sm-3 col-form-label ">Nama</label>
                                    <div class="col-sm-9">
                                    <div class="input-group">
                                    <div class="input-group-text sm"><i class="la la-pencil"></i></div>
                                    <input type="hidden" class="form-control form-control-sm" id="idUser" name="idUser" >
                                    <input type="text" class="form-control form-control-sm" id="nama" name="nama" placeholder="Nama Lengkap" require>
                                    </div>
                                    </div>
                                </div>

                                <div class="row mb-2">
                                    <label for="horizontal-firstname-input" class="col-sm-3 col-form-label ">Email</label>
                                    <div class="col-sm-9">
                                    <div class="input-group">
                                    <div class="input-group-text sm"><i class="la la-pencil"></i></div>
                                    <input type="text" class="form-control form-control-sm" id="email" name="email" placeholder="Email">
                                    </div>
                                    </div>
                                </div>

                                    <div class="row mb-2">
                                        <label for="merekkendaraan" class="col-sm-3 col-form-label">Username</label>
                                        <div class="col-sm-9">
                                        <div class="input-group">
                                        <div class="input-group-text sm"><i class="la la-pencil"></i></div>
                                            <input type="text" class="form-control form-control-sm" id="username" name="username" placeholder="Username">
                                        </div>
                                        </div>
                                    </div>

                                    <div class="row mb-2">
                                        <label for="merekkendaraan" class="col-sm-3 col-form-label">Password</label>
                                        <div class="col-sm-9">
                                        <div class="input-group">
                                        <div class="input-group-text sm"><i class="la la-pencil"></i></div>
                                            <input type="text" class="form-control form-control-sm" id="password" name="password"  placeholder="Password">
                                        </div>
                                        </div>
                                    </div>
                     
                                    <div class="row mb-2">
                                        <label class="col-sm-3 col-form-label">Akses</label>
                                        <div class="col-sm-9">
                                            <div class="input-group">
                       

                                                <select 
                                                    class="akses form-control form-control-sm"
                                                    id="akses"
                                                    name="akses[]"
                                                    multiple
                                                    data-width="92%"
                                                >
                                                    <?php foreach ($roles as $r): ?>
                                                        <option value="<?= $r->id ?>">
                                                            <?= $r->role_name ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>

                                            </div>
                                        </div>
                                    </div>

                  

                                    <div class="row mb-2">
                                                <label for="gbr" class="col-sm-3 col-form-label"></label>
                                                <div class="col-sm-9">
                                                    <div class="input-group">
                                                            <label for="foto" > <img class=" mt-2 rounded " id="outputgambar" width="120px" height="140px" src=""/></label>
                                                            <input type="file" style="display:none" class="form-control form-control-sm" id="foto" onchange="encodeImageFileAsURL(this)" >
                                                    </div>
                                                </div>
                                                <input type="hidden" class="form-control form-control-sm" id="foto64"  name="foto64">
                                                           
                                    </div>

                                    
                                
                            
                        </div> <!-- end card-body -->
                    </div>
                        </div>
                            
                        </div>
                    </div>     
                </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-light" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-sm btn-primary" id="btnSimpan"  value=''>Tambah</button>
            </div>
            </form>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
    </div><!-- /.modal -->
<!-- end modal -->

<!-- Modal Akses-->
<?php if ($canViewRoleSettings): ?>
<div class="modal fade" id="modalAkses"  role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
				<div class="modal-header bg-secondary">
					<h6 class="modal-title text-white"><i class="la la-user-plus "></i> Modul Akses </h6>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
            <div class="modal-body">
            <div class="col-lg-12 ms-lg-auto">
                <div class="mt-4 mt-lg-0">
                <div class="col-lg-12">
                

                    <div id="isiModaluser">
                        <div class="card-body">
                                <form id="formAkses"<?= $canCreateRole ? '' : ' style="display:none"' ?>>
                                <div class="row mb-2">
                                    <label for="horizontal-namaakses-input" class="col-sm-2 col-form-label ">Akses</label>
                                    <div class="col-sm-10">
                                    <div class="input-group">
                                    <div class="input-group-text sm"><i class="la la-pencil"></i></div>
                                    <input type="hidden" class="form-control form-control-sm" id="idRole" name="idRole" >
                                    <input type="text" class="form-control form-control-sm" id="namaAkses" name="namaAkses" placeholder="Nama Akses" require>
                                    </div>
                                    </div>
                                </div>

                                
                     
                                    <div class="row mb-2">
                                        <label class="col-sm-2 col-form-label">Menu</label>
                                        <div class="col-sm-10">
                                            <div class="input-group">
                                                <div class="input-group-text sm">
                                                    <i class="la la-pencil"></i>
                                                </div>

                                                <select 
                                                    class="aksesMenu form-control form-control-sm"
                                                    id="aksesMenu"
                                                    name="aksesMenu[]"
                                                    multiple
                                                    data-width="92%"
                                                >
                                                    <?php foreach ($pilihMenu as $r): ?>
                                                        <option value="<?= $r->id ?>">
                                                            <?= $r->menu_name ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>

                                            </div>
                                        </div>
                                    </div>

                                        </div>
                                        <div class="text-right">
                        <button type="button" class="btn btn-sm btn-light" data-dismiss="modal" id="btnBatalAkses">
                            Batal
                        </button>
                        <?php if ($canCreateRole || $canUpdateRole): ?>
                        <button type="button" class="btn btn-sm btn-primary" id="btnTambahAkses"  value='tambah'> Tambah Akses  
                        </button>
                        <?php endif; ?>
                    </div>
<br>
                    <div class="modal-footer justify-content-center ">
                        <?= $canCreateRole || $canUpdateRole ? 'Izin Update mencakup ubah dan hapus.' : 'Anda memiliki akses untuk melihat pengaturan role.' ?>
                    </div>
            </form>
        </div><!-- /.modal-content -->

            <div class="row mb-2">
                        
                    
                            <table id="tabelAkses" class="table table-bordered table-hover dt-responsive" cellspacing="0" width="100%">
                            <thead>
                                <tr class="bg-dark text-white">
                                    <th class="text-center" style="color:white; font-size:10pt; width: 30%">Akses</th>
                                    <th class="text-center" style="color:white; font-size:10pt; width: 50%">Menu</th>
                                    <th class="text-center" style="color:white; font-size:10pt; width: 15%">Aksi</th>
                                </tr>
                            </thead>
                               <tbody>
                                <?php foreach ($menuAkses as $ma): ?>
                                    <tr>
                                        <td><?= $ma->role_name ?></td>

                                        <td>
                                            <a href="javascript:void(0)"
                                            class="detailMenu"
                                            data-role="<?= $ma->id ?>">
                                                <?= html_escape($ma->menu_names ?: 'Lihat detail') ?>
                                            </a>
                                        </td>

                                        <td>
                                            <?php if ($canUpdateRole): ?>
                                            <button class="btn btn-xs btn-rounded editMenu"
                                                    data-role="<?= $ma->id ?>">
                                                <i class="la la-pencil-square-o"></i>
                                            </button>

                                            <?php if ((int)$ma->id !== 1): ?>
                                            <button class="btn btn-xs btn-rounded hapusMenu"
                                                    data-role="<?= $ma->id ?>">
                                                <i class="la la-ban text-danger"></i>
                                            </button>
                                            <?php endif; ?>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                </tbody>
                        </table>

                        
                                    
            </div>

                                    
                                
                            
                        </div> <!-- end card-body -->
                    </div>
                        </div>
                            
                        </div>
                    </div>     
                
    </div><!-- /.modal-dialog -->
    </div><!-- /.modal -->



    <!-- mdal akses edit, add, delete  -->
     <div class="modal fade" id="modalDetailMenu">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">
                    <?= $canUpdateRole ? 'Edit Hak Akses Menu' : 'Hak Akses Menu' ?>
                </h5>

                <button type="button"
                        class="close"
                        data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            <form id="formUpdateAkses">

                <input type="hidden"
                       name="role_id"
                       id="modalRoleId">

                <div class="modal-body">

                    <table class="table table-bordered">
                        <thead>
                        <tr>
                            <td class="text-center">Nama Menu</td>
                            <td class="text-center">View</td>
                            <td class="text-center">Create</td>
                            <td class="text-center">Update</td>
                        </tr>
                        </thead>

                        <tbody id="detailMenuBody"></tbody>
                    </table>

                </div>

                <div class="modal-footer">


                    <button type="button"
                            class="btn btn-secondary"
                            data-dismiss="modal">
                        Tutup
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>
<?php endif; ?>
    





<script>


$(document).ready(function () {

    $('#aksesMenu').select2({
        width: '100%',
        dropdownParent: $('#modalAkses'),
        placeholder: 'Pilih menu akses'
    });
    $('#akses').select2({
        width: '100%',
        dropdownParent: $('#modalTambahUser'),
        placeholder: 'Pilih akses user'
    });
    const roleMapping = {};

    // Ambil data role terlebih dahulu
    fetch("<?= base_url('user/getDataRoles') ?>")
        .then(res => res.json())
        .then(data => {

            data.data.forEach(role => {
                roleMapping[role.id] = role.role_name;
            });

            // Baru buat DataTable setelah role selesai di-load
            initDataTable();
        })
        .catch(err => {
            console.error(err);

            // Tetap tampilkan DataTable meskipun gagal ambil role
            initDataTable();
        });

    function initDataTable() {

        $('#userTabel').DataTable({
            dom: 'Bfrtip',

            buttons: [

            <?php if (cekAkses(4, 'is_create')) : ?>
            {
           text: '<i class="fa fa-database"></i> Tambah user',
            className: 'button-tambah btn btn-rounded btn-danger btn-sm ',
                action: function () {
                    $("#btnSimpan").html('Simpan');
                    $('#formUser').trigger("reset");
                    $('#modalTambahUser').modal('show');
                    $('#outputgambar').attr(
                        'src',
                        '<?= base_url('assets/img/noimage.jpeg') ?>'
                    );
                    $("#btnSimpan").val('save');
                }
            },
            

            <?php endif; ?>
            <?php if ($canViewRoleSettings): ?>
            {
                text: '<i class="fa fa-cog" aria-hidden="true"></i> Setting Akses',
                className: ' button-setting btn btn-rounded btn-danger btn-sm ',
                action: function () {
                    $('#modalAkses').modal('show');
                }
            }

            <?php endif; ?>

            ],

            <?php if (cekAkses(4, 'is_update')) : ?>
                columnDefs: [
                    {
                        width: "12%",
                        targets: 4,
                        className: "text-center"
                    }
                ],
            <?php else : ?>
                columnDefs: [
                    {
                        width: "12%",
                        targets: 3,
                        className: "text-center"
                    }
                ],
            <?php endif; ?>

            info: false,
            responsive: false,
            autoWidth: true,
            lengthChange: true,

            language: {
                search: "Cari",
                lengthMenu: "Tampilkan _MENU_ data",
                processing: "Memuat data...",
                zeroRecords: "Data user tidak ditemukan",
                emptyTable: "Belum ada data user",
                paginate: { previous: "<i class='la la-angle-left'></i>", next: "<i class='la la-angle-right'></i>" }
            },

            processing: true,
            serverSide: true,
            serverMethod: 'post',

            ajax: {
                url: '<?= base_url('user/getDataUser') ?>'
            },

            columns: [
                {
                    data: 'nama'
                },
                {
                    data: 'username'
                },
                {
                    data: 'email'
                },
                {
                    data: 'role',
                    render: function (data) {

                        if (!data) {
                            return '-';
                        }

                        let roleIds = data.split(',');
                        let html = '';

                        roleIds.forEach(r => {

                            let roleName =
                                roleMapping[r.trim()] || 'Unknown';

                            html += `
                                <span class="badge-role">
                                    ${roleName}
                                </span>
                            `;
                        });

                        return html;
                    }
                },
               <?php if (cekAkses(4, 'is_update')) : ?>
                {
                    data: 'aksi'
                }
                <?php endif; ?>
            ],
            initComplete: function () {
                const wrapper = $('#userTabel_wrapper');
                wrapper.find('.dt-buttons').appendTo('.user-actions');
                wrapper.find('.dataTables_filter').appendTo('.user-search');
                wrapper.find('.dataTables_length, .dataTables_paginate').appendTo('.user-table-footer');
            }
        });
    }
});

     //simpanUser
    $('#btnSimpan').on('click', function (e) {
    e.preventDefault();

    var mode = $(this).val(); // simpan | update
    var url  = '';

    if (mode === 'update') {
        url = '<?= base_url('user/editUser') ?>';
    } else {
        url = '<?= base_url('user/simpanUser') ?>';
    }

    var data = $('#formUser').serialize();


        $.ajax({
            url: url,
            method: 'POST',
            data: data,
            dataType: 'JSON'
        }).done(resp => {

            if (resp.success) {
                Swal.fire({
                    title: 'Success!',
                    text: 'Data berhasil disimpan',
                    icon: 'success',
                    showConfirmButton: false,
                    timer: 1500
                });

                $('#modalTambahUser').modal('hide');
                $('#formUser')[0].reset();
                $('#akses').val([]).trigger('change');
                $('#btnSimpan').val('simpan').html('Simpan');
                $('#userTabel').DataTable().ajax.reload();

            } else {
                Swal.fire('Error', 'Gagal menyimpan data', 'error');
            }
        });
    });

    
    //deleteUser
    $(document).on("click",".deletUser", function(){
        
        var userid = $(this).attr("id");       
        var status = $(this).attr("name");      
     
        Swal.fire({
            title: status==1?'Non Aktifkan':'aktifkan',
            text: `Apakah anda ingin ${status==1?'Non Aktifkan':'aktifkan'} User ini?`,
            icon: 'warning',
            width: '450px',
            showDenyButton: true,
            denyButtonText: 'Tidak',
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                    type : 'POST',
                    data : {userid:userid,status:status},
                    url  : "<?=base_url('user/delUserId')?>",
                    success : function(response) {
         
                         $('#userTabel').DataTable().ajax.reload(null, false); 
                            
                    }
                })

            }
        });
    });

 // edit user
    $(document).on("click", ".editUser", function () {
        const loading = '<div class="spinner-border text-light" role="status"></div>';
        var userid = $(this).attr('id');
    
        $.ajax({
            url: '<?= base_url('user/getUserId') ?>',
            method: 'POST',
            data: { userid: userid },
            dataType: 'JSON',
            beforeSend: () => {
                $('#loading').prepend(loading);
            }
        }).done(resp => {
    
            if (resp.success) {
    
                $('#loading').empty();
                $('#modalTambahUser').modal('show');
    
                var data = resp.data;
                
    
                // isi form
                $('#nama').val(data.nama);
                $('#email').val(data.email);
                $('#username').val(data.username);
    
                // SET ROLE MULTIPLE SELECT ✅
                $('#akses').val(data.akses).trigger('change');
    
                // hidden input id user
                $('#idUser').val(data.user_id);
    
                // foto
                $('#foto64').val(data.foto);
                if (data.foto) {
                    $('#outputgambar').attr("src", data.foto);
                } else {
                    $('#outputgambar').attr(
                        'src',
                        '<?= base_url('assets/img/noimage.jpeg') ?>'
                    );
                }
    
                // tombol update
                $("#btnSimpan").html('Update');
                $("#btnSimpan").val('update');
    
            } else {
                $('#loading').empty();
                alert('Data user tidak ditemukan');
            }
        });
    });



    function loadUser() {
        $.ajax({
            url: '<?= base_url("user/getUser") ?>',
            type: 'GET',
            success: function (html) {
                $('#tabelAkses tbody').html(html);
            }
        });
    }

     //simpanMenu
    $('#btnTambahAkses').on('click', function (e) {
        e.preventDefault();

        var url = '';
        var idRole = $('#idRole').val();

        if (idRole) {
            url = '<?= base_url('user/updateMenu') ?>';
        } else {
            url = '<?= base_url('user/simpanMenu') ?>';
        }

        var data = $('#formAkses').serialize();

        $.ajax({
            url: url,
            method: 'POST',
            data: data,
            dataType: 'JSON'
        }).done(resp => {

            if (resp.success) {
                Swal.fire({
                    title: 'Success!',
                    text: 'Data berhasil disimpan',
                    icon: 'success',
                    showConfirmButton: false,
                    timer: 1500
                });

                clearFormAkses();

                // Reload tabel
                $('#tabelAkses').load(location.href + ' #tabelAkses>*');
            } else {
                Swal.fire(
                    'Error',
                    resp.message ?? 'Gagal menyimpan data',
                    'error'
                );
            }
        }).fail(() => {
            Swal.fire(
                'Error',
                'Terjadi kesalahan pada server',
                'error'
            );
        });
    });


    //hapus menu

    $(document).on("click",".hapusMenu", function(){
       const roleId = $(this).data("role");


    Swal.fire({
            title: 'Yakin ingin dihapus?',
            text: "Role ini beserta akses terkait akan dihapus!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`<?= base_url('user/hapusMenuAkses') ?>/${roleId}`, { method: 'POST' })
            .then(res => res.json())
            .then(res => {
                if(res.success) {
                    Swal.fire({
                        title: 'Success!',
                        text: 'Data berhasil dihapus',
                        icon: 'success',
                        showConfirmButton: false,
                        timer: 1500
                    });

                    $('#tabelAkses').load(location.href + ' #tabelAkses>*');    
                } else {
                    Swal.fire('Error', 'Gagal menghapus data', 'error');
                }

            })
            .catch(err => console.error(err));
            }
        });

        
       
    });

    
    // edit menu
    $(document).on("click", ".editMenu", function () {
        const loading = '<div class="spinner-border text-light" role="status"></div>';
        var roleId = $(this).data('role');

        $.ajax({
            url: '<?= base_url('user/getMenuByRole') ?>',
            method: 'POST',
            data: { roleId: roleId },
            dataType: 'JSON',
            beforeSend: () => {
                $('#loading').prepend(loading);
            }
        }).done(resp => {

            var data = resp.data;

            // isi form
            $('#formAkses').show();
            $('#namaAkses').val(data.role_name);
            $('#idRole').val(data.id);

            // Jika belum ada menu, kosongkan select2
            const aksesArray = data.id_menus
                ? data.id_menus.split(',').map(v => v.trim())
                : [];

            $('#aksesMenu')
                .val(aksesArray)
                .trigger('change');

            // Ubah tombol ke mode update
            $('#btnTambahAkses')
                .text('Update Akses')
                .val('update')
                .removeClass('btn-primary')
                .addClass('btn-warning');
        }).always(() => {
            $('#loading .spinner-border').remove();
        });
    });

    $('#modalAkses').on('hidden.bs.modal', function () {
        clearFormAkses();
    });

    $(document).on("click","#btnBatalAkses", function(){
       clearFormAkses()
    });

    function clearFormAkses() {
        $('#formAkses')[0].reset();
        $('#idRole').val('');
        $('#formAkses').toggle(<?= $canCreateRole ? 'true' : 'false' ?>);
        $('#aksesMenu').val([]).trigger('change');
        $('#btnTambahAkses')
            .text('Tambah Akses')
            .val('tambah')
            .removeClass('btn-warning')
            .addClass('btn-primary');
    }


    function encodeImageFileAsURL(element) {
        
        outputgambar.src=URL.createObjectURL(event.target.files[0]);      
        let file = element.files[0];
        let reader = new FileReader();
        reader.onloadend = function () {
            $('#foto64').val(reader.result);
        };
        reader.readAsDataURL(file);

    }

    $(document).on('click', '.showEditMenu', function () {
        var roleId = $(this).data('role');

        $.ajax({
            url: '<?= base_url('user/getMenuByRole') ?>',
            method: 'POST',
            data: { roleId: roleId },
            dataType: 'JSON'
        }).done(function (resp) {

            var data = resp.data;

            $('#formAkses').show();
            $('#namaAkses').val(data.role_name);
            $('#idRole').val(data.id);

            const aksesArray = data.id_menus
                ? data.id_menus.split(',').map(v => v.trim())
                : [];

            $('#aksesMenu')
                .val(aksesArray)
                .trigger('change');

            $('#btnTambahAkses')
                .text('Update Akses')
                .val('update')
                .removeClass('btn-primary')
                .addClass('btn-warning');

            // tampilkan modal
            $('#modalAkses').modal('show');
        });
    });

    $(document).on('click', '.detailMenu', function () {

        var roleId = $(this).data('role');

        $.ajax({
            url: '<?= base_url('user/getDetailMenuRole') ?>',
            method: 'POST',
            data: {
                roleId: roleId
            },
            dataType: 'JSON'
        }).done(function (resp) {

        console.log(resp);
            $('#modalRoleId').val(roleId);

            let html = '';

        $.each(resp.data, function (i, row) {

        html += `
                <tr>
                    <td>${$('<span>').text(row.menu_name).html()}</td>

                    <td class="text-center">
                        ${parseInt(row.is_view)
                            ? '<span style="color:green;">&#10004;</span>'
                            : '<span style="color:red;">&#10008;</span>'}
                    </td>

                    <td class="text-center">
                        <span class="<?= $canUpdateRole ? 'toggle-akses' : '' ?>"
                            data-menu="${row.menu_id}"
                            data-field="is_create"
                            data-value="${row.is_create}"
                            style="cursor:pointer;font-size:18px;">
                            ${parseInt(row.is_create)
                                ? '<span style="color:green;">&#10004;</span>'
                                : '<span style="color:red;">&#10008;</span>'}
                        </span>
                    </td>

                    <td class="text-center">
                        <span class="<?= $canUpdateRole ? 'toggle-akses' : '' ?>"
                            data-menu="${row.menu_id}"
                            data-field="is_update"
                            data-value="${row.is_update}"
                            style="cursor:pointer;font-size:18px;">
                            ${parseInt(row.is_update)
                                ? '<span style="color:green;">&#10004;</span>'
                                : '<span style="color:red;">&#10008;</span>'}
                        </span>
                    </td>
                </tr>
                `;
            });

            $('#detailMenuBody').html(html);

            $('#modalDetailMenu').modal('show');
        });
    });




$(document).on('click', '.toggle-akses', function () {

    let el = $(this);

    let value = el.data('value') == 1 ? 0 : 1;

    el.data('value', value);

    el.html(
        value
            ? '<span style="color:green;">&#10004;</span>'
            : '<span style="color:red;">&#10008;</span>'
    );

    $.ajax({
        url: '<?= base_url('user/updateMenuAccessSingle') ?>',
        type: 'POST',
        data: {
            role_id: $('#modalRoleId').val(),
            menu_id: el.data('menu'),
            field: el.data('field'),
            value: value
        }
    });
});
            

</script>

<!DOCTYPE html>
<html lang="id">
<head>
<?php $this->load->view('_partials/csrf'); ?>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Lupa Password</title>

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <!-- Include the above in your HEAD tag -->
<script src="<?=base_url('assets/jquery/jquery.min.js')?>"></script>
<script src="<?= base_url('assets/js/sweetalert2@11.js') ?>"></script>

  <style>
    body {
  font-family: 'Nunito', sans-serif;
  background: linear-gradient(135deg, #D2691E, #FFA07A); /* Orange gelap ke peach */
  height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
}

.card {
  border: none;
  border-radius: 1rem;
  box-shadow: 0 0.75rem 1.5rem rgba(0, 0, 0, 0.1);
  animation: fadeIn 1s ease-in-out;
  background-color: white;
}

.form-control {
  border-radius: 0.5rem;
}

.form-icon {
  position: absolute;
  left: 15px;
  top: 50%;
  transform: translateY(-50%);
  color: #aaa;
}

.form-input {
  padding-left: 2.5rem;
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(-20px); }
  to { opacity: 1; transform: translateY(0); }
}

.forgot-link {
  font-size: 0.9rem;
}

.btn-login {
  background-color: #D2691E;
  border: none;
  color: white;
}

.btn-login:hover {
  background-color: #b35417; /* versi lebih gelap saat hover */
}

  </style>
</head>
<body>

  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-5">
        <div class="card p-4 bg-white">
          <h3 class="text-center mb-4">Lupa Password</h3>

          <form id="formUpdate">
          
           <input type="hidden" name="user_id" value="<?= html_escape($userId) ?>">
           <input type="hidden" name="token" value="<?= html_escape($token) ?>">
            <div class="mb-3 position-relative">
              <i class="bi bi-person-fill form-icon"></i>
              <input type="password" autocomplete="new-password" minlength="8" maxlength="72" class="form-control form-input" placeholder="Password Baru" id="password_baru" name="password_baru" required>
            </div>


            <button class="btn btn-login w-100 text-white" id="btnUpdatePass">Simpan Password</button>
          </form>

        </div>
      </div>
    </div>
  </div>

  
  <script>
  
$(document).ready(() => {
    const originalBtnText = $('#btnUpdatePass').html(); // simpan teks asli tombol login
    const iconLoad = '<i id="iconLoad" class="bx bx-loader bx-spin font-size-16 align-middle me-2"></i>';
    
    $('#btnUpdatePass').click(e=> {
        e.preventDefault();
        const passBaru = $('#formUpdate').serialize();
       
        $.ajax({
            url:'<?=base_url('login/change_password')?>',
            method : 'POST',
            data: passBaru,
            dataType:'JSON',
            beforeSend: () => {
   
                
            }
        }).done(resp => {
            if (resp.success) {
                
                Swal.fire({
                  title: 'Ubah Password',
                  text: resp.message,
                  icon: 'success',
                  showCancelButton: true,
                  confirmButtonColor: '#5156be',
                  cancelButtonColor: '#d33',
                  confirmButtonText: 'Ya, lanjutkan!'
                }).then((result) => {
                  if (result.isConfirmed) {
                    // Redirect ke URL tujuan
                    window.location.href = '<?= base_url("login") ?>';
                  }
                });

            } else {
                Swal.fire({
                    icon: "error",
                    title: "Login Gagal",
                    text: resp.message
                });
            }
        }).fail(()=>{
            
        })
    })

   
});
</script>

  <!-- Bootstrap 5 JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

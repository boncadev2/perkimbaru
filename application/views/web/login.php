<!DOCTYPE html>
<html lang="id">
<head>
<?php $this->load->view('_partials/csrf'); ?>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Ocu Rahman</title>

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
    :root {
      --orange-900: #7c2d12;
      --orange-800: #9a3412;
      --orange-700: #c2410c;
      --orange-600: #ea580c;
      --orange-500: #f97316;
      --orange-300: #fdba74;
      --ink: #1f2937;
      --muted: #6b7280;
    }

    * {
      box-sizing: border-box;
    }

    body {
      min-height: 100vh;
      margin: 0;
      font-family: 'Nunito', sans-serif;
      color: var(--ink);
      background:
        linear-gradient(135deg, rgba(124, 45, 18, 0.92), rgba(234, 88, 12, 0.78)),
        url("<?=base_url('assets/img/bgrahman.jpeg')?>") center/cover no-repeat;
      display: flex;
      align-items: center;
      justify-content: center;
      overflow-x: hidden;
      padding: 32px 16px;
    }

    body::before,
    body::after {
      content: "";
      position: fixed;
      width: 360px;
      height: 360px;
      border-radius: 999px;
      pointer-events: none;
      z-index: 0;
    }

    body::before {
      left: -140px;
      top: -120px;
      background: rgba(255, 237, 213, 0.28);
    }

    body::after {
      right: -120px;
      bottom: -140px;
      background: rgba(251, 146, 60, 0.26);
    }

    .login-shell {
      position: relative;
      z-index: 1;
      width: min(100%, 980px);
    }

    .login-card {
      display: grid;
      grid-template-columns: minmax(0, 1.05fr) minmax(360px, 0.95fr);
      min-height: 560px;
      overflow: hidden;
      border: 1px solid rgba(255, 255, 255, 0.36);
      border-radius: 28px;
      background: rgba(255, 255, 255, 0.9);
      box-shadow: 0 30px 80px rgba(91, 33, 12, 0.36);
      animation: fadeIn 0.7s ease both;
      backdrop-filter: blur(18px);
    }

    .brand-panel {
      position: relative;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      padding: 42px;
      color: #fff;
      background:
        linear-gradient(155deg, rgba(124, 45, 18, 0.92), rgba(249, 115, 22, 0.74)),
        url("<?=base_url('assets/img/bgrahman2.jpeg')?>") center/cover no-repeat;
    }

    .brand-panel::after {
      content: "";
      position: absolute;
      inset: 0;
      background: linear-gradient(180deg, rgba(0, 0, 0, 0.02), rgba(67, 20, 7, 0.34));
    }

    .brand-content,
    .brand-footer {
      position: relative;
      z-index: 1;
    }

    .brand-logo {
      display: inline-flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 88px;
      color: #fff;
      text-decoration: none;
    }

    .brand-logo img {
      width: 54px;
      height: 54px;
      border: 3px solid rgba(255, 255, 255, 0.82);
      border-radius: 16px;
      object-fit: cover;
      box-shadow: 0 14px 34px rgba(67, 20, 7, 0.32);
    }

    .brand-logo span {
      font-size: 0.92rem;
      font-weight: 800;
      letter-spacing: 0;
      line-height: 1.25;
    }

    .brand-panel h1 {
      max-width: 430px;
      margin: 0 0 18px;
      font-size: clamp(2rem, 4vw, 3.35rem);
      font-weight: 800;
      line-height: 1.05;
      letter-spacing: 0;
    }

    .brand-panel p {
      max-width: 410px;
      margin: 0;
      color: rgba(255, 255, 255, 0.86);
      font-size: 1.02rem;
      line-height: 1.75;
    }

    .brand-footer {
      display: flex;
      gap: 12px;
      align-items: center;
      color: rgba(255, 255, 255, 0.88);
      font-size: 0.94rem;
      font-weight: 700;
    }

    .brand-footer i {
      display: inline-grid;
      width: 38px;
      height: 38px;
      place-items: center;
      border-radius: 12px;
      color: var(--orange-800);
      background: rgba(255, 255, 255, 0.9);
    }

    .form-panel {
      display: flex;
      align-items: center;
      padding: 44px;
      background:
        radial-gradient(circle at top right, rgba(255, 237, 213, 0.95), transparent 38%),
        #fffaf7;
    }

    .form-wrap {
      width: 100%;
      max-width: 390px;
      margin: 0 auto;
    }

    .mobile-logo {
      display: none;
      width: 58px;
      height: 58px;
      margin-bottom: 22px;
      border-radius: 16px;
      object-fit: cover;
    }

    .eyebrow {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      margin-bottom: 18px;
      padding: 8px 12px;
      border-radius: 999px;
      color: var(--orange-800);
      background: #ffedd5;
      font-size: 0.82rem;
      font-weight: 800;
    }

    .form-wrap h2 {
      margin: 0 0 10px;
      color: #111827;
      font-size: 2rem;
      font-weight: 800;
      letter-spacing: 0;
    }

    .form-wrap .subtitle {
      margin: 0 0 30px;
      color: var(--muted);
      line-height: 1.65;
    }

    .field-group {
      position: relative;
      margin-bottom: 16px;
    }

    .field-group label {
      margin-bottom: 8px;
      color: #374151;
      font-size: 0.9rem;
      font-weight: 800;
    }

    .form-icon {
      position: absolute;
      left: 16px;
      bottom: 15px;
      color: var(--orange-600);
      font-size: 1.05rem;
    }

    .form-control {
      min-height: 54px;
      border: 1px solid #fed7aa;
      border-radius: 14px;
      color: #111827;
      background: rgba(255, 255, 255, 0.92);
      box-shadow: 0 10px 24px rgba(154, 52, 18, 0.06);
      transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
    }

    .form-control:focus {
      border-color: var(--orange-500);
      box-shadow: 0 0 0 4px rgba(249, 115, 22, 0.16);
    }

    .form-input {
      padding-left: 48px;
    }

    .forgot-row {
      display: flex;
      justify-content: flex-end;
      margin: 4px 0 22px;
    }

    .forgot-link {
      color: var(--orange-700);
      font-size: 0.92rem;
      font-weight: 800;
    }

    .forgot-link:hover {
      color: var(--orange-900);
    }

    .btn-login,
    .btn-reset {
      min-height: 52px;
      border: 0;
      border-radius: 14px;
      color: white;
      font-weight: 800;
      background: linear-gradient(135deg, var(--orange-600), var(--orange-800));
      box-shadow: 0 16px 30px rgba(234, 88, 12, 0.32);
      transition: transform 0.2s ease, box-shadow 0.2s ease, filter 0.2s ease;
    }

    .btn-login:hover,
    .btn-reset:hover {
      color: white;
      filter: brightness(0.98);
      transform: translateY(-1px);
      box-shadow: 0 20px 34px rgba(194, 65, 12, 0.36);
    }

    .btn-login:disabled {
      opacity: 0.78;
      transform: none;
    }

    .security-note {
      display: flex;
      gap: 10px;
      align-items: flex-start;
      margin-top: 24px;
      padding: 14px;
      border: 1px solid #fed7aa;
      border-radius: 16px;
      color: #7c2d12;
      background: #fff7ed;
      font-size: 0.88rem;
      line-height: 1.55;
    }

    .security-note i {
      margin-top: 2px;
      color: var(--orange-600);
    }

    .modal-content {
      overflow: hidden;
      border: 0;
      border-radius: 22px;
      box-shadow: 0 24px 60px rgba(91, 33, 12, 0.28);
    }

    .modal-header {
      border: 0;
      background: linear-gradient(135deg, var(--orange-600), var(--orange-800));
    }

    .modal-footer {
      border-top: 1px solid #ffedd5;
      background: #fffaf7;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(24px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 860px) {
      body {
        align-items: flex-start;
      }

      .login-card {
        grid-template-columns: 1fr;
        min-height: auto;
        border-radius: 24px;
      }

      .brand-panel {
        display: none;
      }

      .form-panel {
        padding: 34px 24px;
      }

      .mobile-logo {
        display: block;
      }
    }

    @media (max-width: 420px) {
      body {
        padding: 18px 12px;
      }

      .form-panel {
        padding: 28px 18px;
      }

      .form-wrap h2 {
        font-size: 1.72rem;
      }
    }
  </style>
</head>
<body>

  <main class="login-shell">
    <section class="login-card">
      <div class="brand-panel">
        <div class="brand-content">
          <a href="<?=base_url("/")?>" class="brand-logo">
            <img src="<?=base_url('assets/img/ocurahman.jpg')?>" alt="Logo Ocu Rahman">
            <span>Ocu Rahman<br>PERKIM</span>
          </a>
          <h1>Selamat datang kembali.</h1>
          <p>Masuk ke dashboard untuk mengelola data perumahan dan kawasan permukiman dengan lebih cepat, rapi, dan terpusat.</p>
        </div>
        <div class="brand-footer">
          <i class="bi bi-shield-check"></i>
          <span>Akses aman untuk pengguna terdaftar</span>
        </div>
      </div>

      <div class="form-panel">
        <div class="form-wrap">
          <a href="<?=base_url("/")?>">
            <img src="<?=base_url('assets/img/ocurahman.jpg')?>" alt="Logo Ocu Rahman" class="mobile-logo">
          </a>
          <div class="eyebrow"><i class="bi bi-stars"></i> Portal Login</div>
          <h2>Masuk Akun</h2>
          <p class="subtitle">Gunakan username dan password yang sudah terdaftar untuk melanjutkan.</p>

          <form id="formlogin">
            <div class="field-group">
              <label for="username">Username</label>
              <i class="bi bi-person-fill form-icon"></i>
              <input type="text" class="form-control form-input" placeholder="Masukkan username" id="username" name="username" autocomplete="username" required>
            </div>

            <div class="field-group" style="position: relative;">
              <label for="password">Password</label>
              <i class="bi bi-lock-fill form-icon"></i>
              <input type="password" class="form-control form-input" placeholder="Masukkan password" id="password" name="password" autocomplete="current-password" style="padding-right: 40px;" required>
              <button type="button" id="togglePassword" aria-label="Tampilkan password" style="position: absolute; right: 12px; bottom: 11px; border: 0; background: transparent; color: #64748b; padding: 0; cursor: pointer; line-height: 1;">
                <i class="bi bi-eye-fill" id="togglePasswordIcon"></i>
              </button>
            </div>

            <div class="forgot-row">
              <a href="#" class="forgot-link text-decoration-none" data-bs-toggle="modal" data-bs-target="#forgotPasswordModal">Lupa Password?</a>
            </div>

            <button class="btn btn-login w-100 text-white" id="btnLogin">Login</button>
          </form>

          <div class="security-note">
            <i class="bi bi-info-circle-fill"></i>
            <span>Pastikan data akun benar. Sistem akan membatasi percobaan login yang gagal berulang kali.</span>
          </div>
        </div>
      </div>
    </section>
  </main>

  <!-- Modal Lupa Password -->
  <div class="modal fade" id="forgotPasswordModal" tabindex="-1" aria-labelledby="forgotPasswordLabel" aria-hidden="true">
    <div class="modal-dialog">
      <form class="modal-content" id="formLupaPassword">
        <div class="modal-header text-white">
          <h5 class="modal-title" id="forgotPasswordLabel">Reset Password</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <label for="email_forgot" class="form-label">Masukkan Email Anda</label>
          <input type="email" id="email_forgot" class="form-control" placeholder="example@email.com" name="email_forgot" required>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-reset" id="btnLupaPassword">Reset</button>
        </div>
      </form>
    </div>
  </div>
  
  <script>
  
$(document).ready(() => {
    const originalBtnText = $('#btnLogin').html(); // simpan teks asli tombol login
    const iconLoad = '<span id="iconLoad" class="spinner-border spinner-border-sm align-middle me-2" aria-hidden="true"></span>';
    const forgotPasswordModal = document.getElementById('forgotPasswordModal');
    const closeForgotPasswordModal = () => {
        const modal = bootstrap.Modal.getInstance(forgotPasswordModal);
        if (modal) {
            modal.hide();
        }
    };
    
    $('#togglePassword').on('click', function () {
        const pwd = $('#password');
        const icon = $('#togglePasswordIcon');
        const isPassword = pwd.attr('type') === 'password';
        pwd.attr('type', isPassword ? 'text' : 'password');
        icon.toggleClass('bi-eye-fill', !isPassword).toggleClass('bi-eye-slash-fill', isPassword);
    });

    $('#btnLupaPassword').click(e=> {
        e.preventDefault();
        const dataLupa = $('#formLupaPassword').serialize();
       
        $.ajax({
            url:'<?=base_url('login/forgotPassword')?>',
            method : 'POST',
            data: dataLupa,
            dataType:'JSON',
            beforeSend: () => {
                console.log(dataLupa);
                
            }
        }).done(resp => {
           if (resp.success) {
                closeForgotPasswordModal();
                Swal.fire({
                    icon: "success",
                    title: "Reset berhasil",
                    text: resp.message
                });

            } else {
                closeForgotPasswordModal();
                Swal.fire({
                    icon: "error",
                    title: "Reset Gagal",
                    text: resp.message
                });
            }
        }).fail(()=>{
            Swal.fire({
                icon: "error",
                title: "Error",
                text: "Gagal menghubungi server.",
            });
        })
    })

    $('#btnLogin').click(e => {
        e.preventDefault();
        const data = $('#formlogin').serialize();
        console.log(data);

        $.ajax({
            url: '<?= base_url('login/auth') ?>',
            method: 'POST',
            data: data,
            dataType: 'JSON',
            beforeSend: () => {
                $('#iconLoad').remove(); // hapus icon loader sebelumnya
                $('#btnLogin')
                    .html(iconLoad + 'Loading...') // ganti teks tombol
                    .attr('disabled', 'disabled');
                // $('#formlogin :input').attr('disabled', 'disabled'); // opsional: nonaktifkan semua input form
            }
        }).done(resp => {
            if (resp.success) {
                      location.href = resp.redirect;

            } else {
                Swal.fire({
                    icon: "error",
                    title: "Login Gagal",
                    text: resp.message
                });
            }
        }).fail(() => {
            Swal.fire({
                icon: "error",
                title: "Error",
                text: "Gagal menghubungi server.",
            });
        }).always(() => {
            $('#iconLoad').remove();
            $('#btnLogin')
                .removeAttr('disabled')
                .html(originalBtnText); // kembalikan ke teks awal
            // $('#formlogin :input').removeAttr('disabled'); // jika sebelumnya input form di-disable
        });
    });
});
</script>

  <!-- Bootstrap 5 JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

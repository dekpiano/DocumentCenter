<!doctype html>

<html
  lang="en"
  class="light-style customizer-hide"
  dir="ltr"
  data-theme="theme-default"
  data-assets-path="<?= base_url('sneat-assets/') ?>"
  data-template="vertical-menu-template-free">
  <head>
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title>Login - Admin | Document Center</title>

    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?= base_url('sneat-assets/img/favicon/favicon.ico') ?>" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=K2D:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800&display=swap"
      rel="stylesheet" />
    <style>
      body {
        font-family: 'K2D', sans-serif !important;
      }
    </style>

    <link rel="stylesheet" href="<?= base_url('sneat-assets/vendor/fonts/iconify-icons.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('sneat-assets/vendor/fonts/boxicons.css') ?>" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="<?= base_url('sneat-assets/vendor/css/core.css') ?>" class="template-customizer-core-css" />
    <link rel="stylesheet" href="<?= base_url('sneat-assets/css/demo.css') ?>" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="<?= base_url('sneat-assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') ?>" />

    <!-- Page CSS -->
    <link rel="stylesheet" href="<?= base_url('sneat-assets/vendor/css/pages/page-auth.css') ?>" />

    <!-- Helpers -->
    <script src="<?= base_url('sneat-assets/vendor/js/helpers.js') ?>"></script>

    <!-- Google Identity Services (GSI) -->
    <script src="https://accounts.google.com/gsi/client" async defer></script>
  </head>

  <body>
    <!-- Content -->

    <div class="container-xxl">
      <div class="authentication-wrapper authentication-basic container-p-y">
        <div class="authentication-inner">
          <!-- Register -->
          <div class="card px-sm-6 px-0">
            <div class="card-body">
              <!-- Logo -->
              <div class="app-brand justify-content-center">
                <a href="<?= base_url('/') ?>" class="app-brand-link gap-2">
                  <span class="app-brand-text demo text-heading fw-bold">Document Center Admin</span>
                </a>
              </div>
              <!-- /Logo -->
              <h4 class="mb-2 text-center fw-bold">สำหรับเจ้าหน้าที่ 👋</h4>
              <p class="text-center text-muted small mb-4">เข้าสู่ระบบด้วยบัญชี Google (@skj.ac.th)</p>

              <!-- Modern Google Sign-In Container -->
              <div class="d-flex justify-content-center mb-3">
                <div id="g_id_onload"
                     data-client_id="<?= esc($clientId) ?>"
                     data-context="signin"
                     data-callback="handleCredentialResponse"
                     data-auto_prompt="false">
                </div>
                <div class="g_id_signin"
                     data-type="standard"
                     data-shape="rectangular"
                     data-theme="outline"
                     data-text="signin_with"
                     data-size="large"
                     data-logo_alignment="left"
                     data-width="300">
                </div>
              </div>

              <!-- Fallback Hidden Form for GSI submission -->
              <form id="googleLoginForm" method="POST" action="<?= base_url('auth/google/callback') ?>" style="display:none;">
                <input type="hidden" name="credential" id="googleCredential">
              </form>

              <!-- <p class="text-center">
                <span>New on our platform?</span>
                <a href="auth-register-basic.html">
                  <span>Create an account</span>
                </a>
              </p> -->
            </div>
          </div>
          <!-- /Register -->
        </div>
      </div>
    </div>

    <!-- / Content -->

    <!-- Core JS -->
    <script src="<?= base_url('sneat-assets/vendor/libs/jquery/jquery.js') ?>"></script>
    <script src="<?= base_url('sneat-assets/vendor/libs/popper/popper.js') ?>"></script>
    <script src="<?= base_url('sneat-assets/vendor/js/bootstrap.js') ?>"></script>
    <script src="<?= base_url('sneat-assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') ?>"></script>

    <script src="<?= base_url('sneat-assets/vendor/js/menu.js') ?>"></script>

    <!-- Main JS -->
    <script src="<?= base_url('sneat-assets/js/main.js') ?>"></script>

    <!-- Page JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
      $(document).ready(function() {
        // Handle Flash Data Success
        <?php if (session()->getFlashdata('success')): ?>
          Swal.fire({
            icon: 'success',
            title: 'สำเร็จ!',
            text: '<?= session()->getFlashdata('success') ?>',
            confirmButtonText: 'ตกลง',
            customClass: {
              confirmButton: 'btn btn-primary'
            },
            buttonsStyling: false
          });
        <?php endif; ?>

        // Handle Flash Data Error
        <?php if (session()->getFlashdata('error')): ?>
          Swal.fire({
            icon: 'error',
            title: 'เกิดข้อผิดพลาด!',
            text: '<?= session()->getFlashdata('error') ?>',
            confirmButtonText: 'ตกลง',
            customClass: {
              confirmButton: 'btn btn-primary'
            },
            buttonsStyling: false
          });
        <?php endif; ?>

        // Handle Validation Errors
        <?php if (isset($validation)): ?>
          Swal.fire({
            icon: 'error',
            title: 'ข้อมูลไม่ถูกต้อง!',
            html: '<?= str_replace("\n", "", addslashes($validation->listErrors())) ?>',
            confirmButtonText: 'ตกลง',
            customClass: {
              confirmButton: 'btn btn-primary'
            },
            buttonsStyling: false
          });
        <?php endif; ?>

      });

      // Handle Google Identity Services (GIS) Credential
      function handleCredentialResponse(response) {
        if (response && response.credential) {
          Swal.fire({
            title: 'กำลังเข้าสู่ระบบ...',
            text: 'กรุณารอสักครู่ ระบบกำลังตรวจสอบสิทธิ์',
            allowOutsideClick: false,
            didOpen: () => {
              Swal.showLoading();
            }
          });
          document.getElementById('googleCredential').value = response.credential;
          document.getElementById('googleLoginForm').submit();
        } else {
          Swal.fire({
            icon: 'error',
            title: 'เข้าสู่ระบบไม่สำเร็จ',
            text: 'ไม่สามารถรับข้อมูลรับรองจาก Google ได้'
          });
        }
      }
    </script>

    <!-- Place this tag before closing body tag for github widget button. -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
  </body>
</html>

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

    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="<?= base_url('sneat-assets/js/config.js') ?>"></script>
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
              <h4 class="mb-1 text-center">เข้าสู่ระบบหลังบ้าน! 👋</h4>
              <p class="mb-6 text-center">กรุณาเข้าสู่ระบบเพื่อดำเนินการต่อ</p>



              
              <div class="d-grid gap-2 mb-3">
                <?= $GoogleButton ?? '' ?>
              </div>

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

        // Google Login Loading State
        $('#googleLoginBtn').on('click', function(e) {
          // Prevent double clicks
          if ($(this).hasClass('disabled')) {
            e.preventDefault();
            return;
          }
          
          var btn = $(this);
          var originalText = btn.html();
          
          btn.addClass('disabled');
          btn.html('<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> กำลังเชื่อมต่อ...');
        });
      });
    </script>

    <!-- Place this tag before closing body tag for github widget button. -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
  </body>
</html>

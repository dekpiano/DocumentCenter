<!doctype html>
<html
  lang="en"
  class="light-style layout-compact"
  dir="ltr"
  data-theme="theme-default"
  data-assets-path="<?= base_url('sneat-assets/') ?>"
  data-template="vertical-menu-template-free">
  <head>
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title><?= $this->renderSection('page_title') ? ($this->renderSection('page_title') . ' | ') : '' ?>Document Center</title>

    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="https://skj.ac.th/uploads/logoSchool/LogoSKJ_4.png" />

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
    <link rel="stylesheet" href="<?= base_url('sneat-assets/vendor/libs/apex-charts/apex-charts.css') ?>" />

    <!-- Page CSS -->

    <!-- Helpers -->
    <script src="<?= base_url('sneat-assets/vendor/js/helpers.js') ?>"></script>

    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="<?= base_url('sneat-assets/js/config.js') ?>"></script>

    <?= $this->renderSection('head_styles') ?>
  </head>

  <body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
      <div class="layout-container">

        <!-- Layout page -->
        <div class="layout-page">
          <!-- Navbar -->
          <nav
            class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme"
            id="layout-navbar"
          >
            <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
                <a href="<?= base_url('/') ?>" class="app-brand-link gap-2">
                    <span class="app-brand-logo demo">
                        <img src="https://skj.ac.th/uploads/logoSchool/LogoSKJ_4.png" alt="SKJ Logo" width="40">
                    </span>
                    <span class="app-brand-text demo menu-text fw-bold text-primary">ระบบศูนย์กลางเอกสาร SKJ Document Center</span>
                </a>

                </ul>
            </div>
          </nav>
          <!-- / Navbar -->

          <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->
            <div class="container-xxl flex-grow-1 container-p-y">
                <?= $this->renderSection('content') ?>
            </div>
            <!-- / Content -->

            <!-- Footer -->
            <footer class="content-footer container-xxl footer bg-footer-theme">
              <div class="container-fluid">
                <div
                  class="footer-container d-flex align-items-center justify-content-between py-4 flex-md-row flex-column">
                  <div class="mb-2 mb-md-0">
                    &#169;
                    <script>
                      document.write(new Date().getFullYear());
                    </script>
                    ระบบศูนย์กลางเอกสารโรงเรียนสวนกุหลาบวิทยาลัย (จิรประวัติ) นครสวรรค์
                  </div>
                  <div class="mb-2 mb-md-0">
                    พัฒนาโดย Dekpaino
                    <?php if (!session()->get('isLoggedIn')): ?>
                        <a class="footer-link fw-bolder ms-3" href="<?= base_url('auth/login') ?>">เข้าสู่ระบบ Admin</a>
                    <?php else: ?>
                        <a class="footer-link fw-bolder ms-3" href="<?= base_url('admin/documents') ?>">แผงควบคุม</a>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            </footer>
            <!-- / Footer -->

            <div class="content-backdrop fade"></div>
          </div>
          <!-- Content wrapper -->
        </div>
        <!-- / Layout page -->
      </div>

      <!-- Overlay -->
      <div class="layout-overlay layout-menu-toggle"></div>
    </div>
    <!-- / Layout wrapper -->

    <!-- Core JS -->
    <script src="<?= base_url('sneat-assets/vendor/libs/jquery/jquery.js') ?>"></script>
    <script src="<?= base_url('sneat-assets/vendor/libs/popper/popper.js') ?>"></script>
    <script src="<?= base_url('sneat-assets/vendor/js/bootstrap.js') ?>"></script>
    <script src="<?= base_url('sneat-assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') ?>"></script>
    <script src="<?= base_url('sneat-assets/vendor/js/menu.js') ?>"></script>

    <!-- Vendors JS -->
    <script src="<?= base_url('sneat-assets/vendor/libs/apex-charts/apexcharts.js') ?>"></script>

    <!-- Main JS -->
    <script src="<?= base_url('sneat-assets/js/main.js') ?>"></script>

    <!-- Page JS -->
    <script src="<?= base_url('sneat-assets/js/dashboards-analytics.js') ?>"></script>

    <!-- Place this tag before closing body tag for github widget button. -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
    <?= $this->renderSection('foot_scripts') ?>
    
    <!-- SweetAlert2 -->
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
      });
    </script>
  </body>
</html>

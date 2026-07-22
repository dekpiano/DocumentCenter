<!doctype html>
<html
  lang="th"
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

    <title><?= $this->renderSection('page_title') ? ($this->renderSection('page_title') . ' | ') : '' ?>SKJ Document Center</title>

    <meta name="description" content="ระบบศูนย์กลางเอกสารโรงเรียนสวนกุหลาบวิทยาลัย (จิรประวัติ) นครสวรรค์" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="https://skj.ac.th/uploads/logoSchool/LogoSKJ_4.png" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet" />

    <link rel="stylesheet" href="<?= base_url('sneat-assets/vendor/fonts/iconify-icons.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('sneat-assets/vendor/fonts/boxicons.css') ?>" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="<?= base_url('sneat-assets/vendor/css/core.css') ?>" class="template-customizer-core-css" />
    <link rel="stylesheet" href="<?= base_url('sneat-assets/css/demo.css') ?>" />

    <!-- Custom Refined UI CSS -->
    <link rel="stylesheet" href="<?= base_url('css/custom-ui.css') ?>" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="<?= base_url('sneat-assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') ?>" />

    <!-- Helpers -->
    <script src="<?= base_url('sneat-assets/vendor/js/helpers.js') ?>"></script>
    <script src="<?= base_url('sneat-assets/js/config.js') ?>"></script>

    <?= $this->renderSection('head_styles') ?>
  </head>

  <body>
    <!-- Global Background Image Wallpaper & Animated Overlay Layer -->
    <div class="skj-body-bg-image"></div>
    <div class="skj-body-overlay"></div>

    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar layout-without-menu">
      <div class="layout-container">

        <!-- Layout page -->
        <div class="layout-page">
          <!-- Sneat Clean Detached Navbar -->
          <nav
            class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme"
            id="layout-navbar"
          >
            <div class="navbar-nav-right d-flex align-items-center justify-content-between w-100" id="navbar-collapse">
                <a href="<?= base_url('/') ?>" class="app-brand-link gap-2 text-decoration-none">
                    <span class="app-brand-logo demo">
                        <img src="https://skj.ac.th/uploads/logoSchool/LogoSKJ_4.png" alt="SKJ Logo" width="38">
                    </span>
                    <span class="app-brand-text demo menu-text fw-bold text-primary" style="font-size: 1.15rem;">ระบบศูนย์กลางเอกสาร SKJ Document Center</span>
                </a>

                <div class="d-flex align-items-center gap-2">
                    <?php if (!session()->get('isLoggedIn')): ?>
                        <a class="btn btn-primary btn-sm rounded-pill px-3" href="<?= base_url('auth/login') ?>">
                            <i class='bx bx-log-in-circle me-1'></i> เข้าสู่ระบบ Admin
                        </a>
                    <?php else: ?>
                        <a class="btn btn-primary btn-sm rounded-pill px-3" href="<?= base_url('admin/documents') ?>">
                            <i class='bx bx-dashboard me-1'></i> แผงควบคุม
                        </a>
                    <?php endif; ?>
                </div>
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
                <div class="footer-container d-flex align-items-center justify-content-between py-3 flex-md-row flex-column">
                  <div class="mb-2 mb-md-0 small text-muted">
                    &#169; <?= date('Y') ?> ระบบศูนย์กลางเอกสารโรงเรียนสวนกุหลาบวิทยาลัย (จิรประวัติ) นครสวรรค์
                  </div>
                  <div class="small">
                    พัฒนาโดย <strong class="text-dark">Dekpaino</strong>
                    <?php if (!session()->get('isLoggedIn')): ?>
                        <a class="footer-link fw-bolder ms-3 text-primary" href="<?= base_url('auth/login') ?>">เข้าสู่ระบบ Admin</a>
                    <?php else: ?>
                        <a class="footer-link fw-bolder ms-3 text-primary" href="<?= base_url('admin/documents') ?>">แผงควบคุม</a>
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
    </div>
    <!-- / Layout wrapper -->

    <!-- Core JS -->
    <script src="<?= base_url('sneat-assets/vendor/libs/jquery/jquery.js') ?>"></script>
    <script src="<?= base_url('sneat-assets/vendor/libs/popper/popper.js') ?>"></script>
    <script src="<?= base_url('sneat-assets/vendor/js/bootstrap.js') ?>"></script>
    <script src="<?= base_url('sneat-assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') ?>"></script>

    <!-- Main JS -->
    <script src="<?= base_url('sneat-assets/js/main.js') ?>"></script>

    <?= $this->renderSection('foot_scripts') ?>
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
      $(document).ready(function() {
        <?php if (session()->getFlashdata('success')): ?>
          Swal.fire({
            icon: 'success',
            title: 'สำเร็จ!',
            text: '<?= session()->getFlashdata('success') ?>',
            confirmButtonText: 'ตกลง',
            customClass: { confirmButton: 'btn btn-primary' },
            buttonsStyling: false
          });
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
          Swal.fire({
            icon: 'error',
            title: 'เกิดข้อผิดพลาด!',
            text: '<?= session()->getFlashdata('error') ?>',
            confirmButtonText: 'ตกลง',
            customClass: { confirmButton: 'btn btn-primary' },
            buttonsStyling: false
          });
        <?php endif; ?>
      });
    </script>
  </body>
</html>

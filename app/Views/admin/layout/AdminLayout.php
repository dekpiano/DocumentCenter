<!doctype html>

<html lang="en" class="light-style layout-navbar-full layout-horizontal layout-without-menu" dir="ltr"
  data-theme="theme-default" data-assets-path="<?= base_url('sneat-assets/') ?>"
  data-template="horizontal-menu-template-free">

<head>
  <meta charset="utf-8" />
  <meta name="viewport"
    content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

  <title><?= $this->renderSection('page_title') ? ($this->renderSection('page_title') . ' | ') : '' ?>Admin Panel -
    Document Center</title>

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

  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

  <!-- Core CSS -->
  <link rel="stylesheet" href="<?= base_url('sneat-assets/vendor/css/core.css') ?>"
    class="template-customizer-core-css" />
  <link rel="stylesheet" href="<?= base_url('sneat-assets/vendor/css/theme-default.css') ?>"
    class="template-customizer-theme-css" />
  <link rel="stylesheet" href="<?= base_url('sneat-assets/css/demo.css') ?>" />

  <!-- Vendors CSS -->
  <link rel="stylesheet" href="<?= base_url('sneat-assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') ?>" />

  <!-- Page CSS -->
  <link rel="stylesheet" href="<?= base_url('sneat-assets/vendor/css/pages/page-auth.css') ?>" />

  <!-- Helpers -->
  <script src="<?= base_url('sneat-assets/vendor/js/helpers.js') ?>"></script>
  <script src="<?= base_url('sneat-assets/js/config.js') ?>"></script>

  <?= $this->renderSection('head_styles') ?>
</head>

<body>
  <!-- Layout wrapper -->
  <div class="layout-wrapper layout-navbar-full layout-horizontal layout-without-menu">
    <div class="layout-container">
      <!-- Navbar -->
      <nav class="layout-navbar navbar navbar-expand-xl align-items-center bg-navbar-theme" id="layout-navbar">
        <div class="container-fluid">
          <div class="navbar-brand app-brand demo d-none d-xl-flex py-0 me-4">
            <a href="<?= base_url('admin/documents') ?>" class="app-brand-link gap-2">
              <span class="app-brand-logo demo">
                  <img src="https://skj.ac.th/uploads/logoSchool/LogoSKJ_4.png" alt="SKJ Logo" width="40">
              </span>
              <span class="app-brand-text demo menu-text fw-bold">ระบบจัดการเอกสาร SKJ Document Center</span>
            </a>
          </div>

          <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">

            <ul class="navbar-nav flex-row align-items-center ms-auto">
              <!-- User -->
              <li class="nav-item navbar-dropdown dropdown-user dropdown">
                <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
                  <div class="avatar avatar-online">
                    <img src="<?= !empty(session()->get('pers_img')) ? 'https://personnel.skj.ac.th/uploads/admin/Personnal/' . session()->get('pers_img') : base_url('sneat-assets/img/avatars/1.png') ?>" alt class="w-px-40 h-auto rounded-circle" />
                  </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                  <li>
                    <a class="dropdown-item" href="#">
                      <div class="d-flex">
                        <div class="flex-shrink-0 me-3">
                          <div class="avatar avatar-online">
                            <img src="<?= !empty(session()->get('pers_img')) ? 'https://skj.ac.th/uploads/personnel/' . session()->get('pers_img') : base_url('sneat-assets/img/avatars/1.png') ?>" alt
                              class="w-px-40 h-auto rounded-circle" />
                          </div>
                        </div>
                        <div class="flex-grow-1">
                          <span class="fw-medium d-block"><?= session()->get('pers_firstname') ?>
                            <?= session()->get('pers_lastname') ?></span>
                          <small class="text-muted">Admin</small>
                        </div>
                      </div>
                    </a>
                  </li>
                  <li>
                    <div class="dropdown-divider"></div>
                  </li>
                  <li>
                    <a class="dropdown-item" href="<?= base_url('auth/logout') ?>">
                      <i class="bx bx-power-off me-2"></i>
                      <span class="align-middle">Log Out</span>
                    </a>
                  </li>
                </ul>
              </li>
              <!--/ User -->
            </ul>
          </div>
        </div>
      </nav>
      <!-- / Navbar -->

      <!-- Layout page -->
      <div class="layout-page">
        <!-- Content wrapper -->
        <div class="content-wrapper">
          <!-- Menu -->
          <aside id="layout-menu" class="layout-menu-horizontal menu-horizontal menu bg-menu-theme flex-grow-0">
            <div class="container-fluid d-flex h-100">
              <ul class="menu-inner">
                <li
                  class="menu-item <?= current_url(true)->getSegment(2) == 'documents' && current_url(true)->getSegment(3) == '' ? 'active' : '' ?>">
                  <a href="<?= base_url('admin/documents') ?>" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-collection"></i>
                    <div data-i18n="Documents">จัดการเอกสาร</div>
                  </a>
                </li>
                <li
                  class="menu-item <?= current_url(true)->getSegment(2) == 'upload' ? 'active' : '' ?>">
                  <a href="<?= base_url('admin/upload') ?>" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-file-blank"></i>
                    <div data-i18n="Upload">อัปโหลดเอกสาร</div>
                  </a>
                </li>
                <li
                  class="menu-item <?= current_url(true)->getSegment(2) == 'categories' ? 'active' : '' ?>">
                  <a href="<?= base_url('admin/categories') ?>" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-category-alt"></i>
                    <div data-i18n="Categories">จัดการประเภทเอกสาร</div>
                  </a>
                </li>
                <?php if (session()->get('status') === 'Super Admin'): ?>
                <li
                  class="menu-item <?= current_url(true)->getSegment(2) == 'users' ? 'active' : '' ?>">
                  <a href="<?= base_url('admin/users') ?>" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-user-pin"></i>
                    <div data-i18n="Users">สิทธิ์การใช้งาน</div>
                  </a>
                </li>
                <?php endif; ?>
              </ul>
            </div>
          </aside>
          <!-- / Menu -->

          <!-- Content -->
          <div class="container-fluid flex-grow-1 container-p-y">
            <?= $this->renderSection('content') ?>
          </div>
          <!-- / Content -->

          <!-- Footer -->
          <footer class="content-footer footer bg-footer-theme">
            <div class="container-fluid d-flex flex-wrap justify-content-between py-2 flex-md-row flex-column">
              <div class="mb-2 mb-md-0">
                ©
                <script>
                  document.write(new Date().getFullYear());
                </script>
                ระบบศูนย์กลางเอกสารโรงเรียนสวนกุหลาบวิทยาลัย (จิรประวัติ) นครสวรรค์
              </div>
              <div class="mb-2 mb-md-0">
                พัฒนาโดย Dekpaino
              </div>
            </div>
          </footer>
          <!-- / Footer -->

          <div class="content-backdrop fade"></div>
        </div>
        <!--/ Content wrapper -->
      </div>
    </div>
  </div>

  <!-- Overlay -->
  <div class="layout-overlay layout-menu-toggle"></div>

  <!-- Drag Target Area To SlideIn Menu On Small Screens -->
  <div class="drag-target"></div>

  <!--/ Layout wrapper -->

  <!-- Core JS -->
  <script src="<?= base_url('sneat-assets/vendor/libs/jquery/jquery.js') ?>"></script>
  <script src="<?= base_url('sneat-assets/vendor/libs/popper/popper.js') ?>"></script>
  <script src="<?= base_url('sneat-assets/vendor/js/bootstrap.js') ?>"></script>
  <script src="<?= base_url('sneat-assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') ?>"></script>
  <script src="<?= base_url('sneat-assets/vendor/js/menu.js') ?>"></script>

  <!-- Main JS -->
  <script src="<?= base_url('sneat-assets/js/main.js') ?>"></script>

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

      // Global Delete Confirmation
      $('.btn-delete-confirm').on('click', function(e) {
        e.preventDefault();
        var form = $(this).closest('form');
        
        Swal.fire({
          title: 'ยืนยันการลบ?',
          text: "คุณต้องการลบข้อมูลนี้ใช่หรือไม่? การกระทำนี้ไม่สามารถย้อนกลับได้!",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonText: 'ใช่, ลบเลย!',
          cancelButtonText: 'ยกเลิก',
          customClass: {
            confirmButton: 'btn btn-danger me-3',
            cancelButton: 'btn btn-secondary'
          },
          buttonsStyling: false
        }).then((result) => {
          if (result.isConfirmed) {
            form.submit();
          }
        });
      });
    });
  </script>
</body>
</html>

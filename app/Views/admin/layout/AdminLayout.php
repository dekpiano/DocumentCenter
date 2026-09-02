<!doctype html>
<html lang="th" class="light-style layout-navbar-full layout-horizontal layout-without-menu" dir="ltr"
  data-theme="theme-default" data-assets-path="<?= base_url('sneat-assets/') ?>"
  data-template="horizontal-menu-template-free">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover" />

  <title><?= $this->renderSection('page_title') ? ($this->renderSection('page_title') . ' | ') : '' ?>Admin - SKJ Document Center</title>

  <meta name="description" content="ระบบจัดการเอกสาร SKJ Document Center โรงเรียนสวนกุหลาบวิทยาลัย (จิรประวัติ) นครสวรรค์" />

  <!-- Favicon -->
  <link rel="icon" type="image/x-icon" href="https://skj.ac.th/uploads/logoSchool/LogoSKJ_4.png" />

  <!-- Google Fonts: K2D -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=K2D:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800&display=swap" rel="stylesheet" />

  <!-- Boxicons & Font Icons -->
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet" />

  <!-- Core & Custom Modern CSS -->
  <link rel="stylesheet" href="<?= base_url('sneat-assets/vendor/css/core.css') ?>" class="template-customizer-core-css" />
  <link rel="stylesheet" href="<?= base_url('sneat-assets/vendor/css/theme-default.css') ?>" class="template-customizer-theme-css" />
  <link rel="stylesheet" href="<?= base_url('sneat-assets/css/demo.css') ?>" />
  <link rel="stylesheet" href="<?= base_url('css/admin-modern.css') ?>" />

  <!-- Vendors CSS -->
  <link rel="stylesheet" href="<?= base_url('sneat-assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') ?>" />

  <!-- Helpers -->
  <script src="<?= base_url('sneat-assets/vendor/js/helpers.js') ?>"></script>
  <script src="<?= base_url('sneat-assets/js/config.js') ?>"></script>

  <?= $this->renderSection('head_styles') ?>
</head>

<body>
  <!-- Ambient Subtle Background -->
  <div class="admin-bg-ambient"></div>

  <!-- Layout wrapper -->
  <div class="layout-wrapper layout-navbar-full layout-horizontal layout-without-menu">
    <div class="layout-container">
      
      <!-- Sticky Top Header (Glued to the very top) -->
      <header class="admin-top-header">
        <!-- Elevated Modern Navbar -->
        <nav class="admin-navbar navbar navbar-expand-xl align-items-center" id="layout-navbar">
          <div class="container-fluid px-3 px-md-4">
            
            <!-- Brand Logo & Title -->
            <div class="navbar-brand app-brand py-0 me-3 d-flex align-items-center">
              <a href="<?= base_url('admin/documents') ?>" class="app-brand-link d-flex align-items-center gap-2 text-decoration-none">
                <img src="https://skj.ac.th/uploads/logoSchool/LogoSKJ_4.png" alt="SKJ Logo" width="38" height="38" class="admin-brand-logo" />
                <div class="d-flex flex-column">
                  <div class="d-flex align-items-center gap-2">
                    <span class="admin-brand-text">SKJ Document Center</span>
                    <span class="admin-brand-badge d-none d-sm-inline-block">Admin Portal</span>
                  </div>
                  <small class="text-muted d-none d-md-block" style="font-size: 0.75rem;">ระบบจัดการศูนย์กลางเอกสารและแบบฟอร์ม</small>
                </div>
              </a>
            </div>

            <!-- Center: Navigation Menu Pills right at the VERY TOP (Desktop >= 992px) -->
            <div class="d-none d-lg-flex align-items-center mx-auto">
              <ul class="admin-nav-pills">
                <?php 
                  $segment2 = current_url(true)->getSegment(2);
                  $segment3 = current_url(true)->getSegment(3);
                ?>
                <li>
                  <a href="<?= base_url('admin/documents') ?>" class="admin-nav-link <?= ($segment2 === 'documents' || ($segment2 === 'document' && $segment3 !== 'edit')) ? 'active' : '' ?>">
                    <i class="bx bx-collection"></i>
                    <span>จัดการเอกสาร</span>
                  </a>
                </li>
                <li>
                  <a href="<?= base_url('admin/upload') ?>" class="admin-nav-link <?= ($segment2 === 'upload') ? 'active' : '' ?>">
                    <i class="bx bx-cloud-upload"></i>
                    <span>อัปโหลดเอกสาร</span>
                  </a>
                </li>
                <li>
                  <a href="<?= base_url('admin/categories') ?>" class="admin-nav-link <?= ($segment2 === 'categories') ? 'active' : '' ?>">
                    <i class="bx bx-category"></i>
                    <span>จัดการประเภทเอกสาร</span>
                  </a>
                </li>
                <?php if (session()->get('status') === 'Super Admin'): ?>
                <li>
                  <a href="<?= base_url('admin/users') ?>" class="admin-nav-link <?= ($segment2 === 'users') ? 'active' : '' ?>">
                    <i class="bx bx-user-check"></i>
                    <span>กำหนดสิทธิ์ผู้ใช้งาน</span>
                  </a>
                </li>
                <?php endif; ?>
              </ul>
            </div>

            <!-- Right Side Actions & User Profile -->
            <div class="navbar-nav-right d-flex align-items-center ms-auto ms-lg-0 gap-2 gap-sm-3">
              
              <!-- Quick Link to Public Website -->
              <a href="<?= base_url('/') ?>" class="btn btn-sm btn-outline-secondary rounded-pill d-none d-xl-inline-flex align-items-center gap-1" target="_blank" rel="noopener noreferrer">
                <i class="bx bx-globe"></i>
                <span>หน้าเว็บไซต์หลัก</span>
              </a>

              <!-- User Status Chip -->
              <?php 
                $userStatus = session()->get('status') ?? 'Member';
                $statusBadgeClass = 'badge-role-admin';
                if ($userStatus === 'Super Admin') $statusBadgeClass = 'badge-role-super';
                elseif ($userStatus === 'Executive') $statusBadgeClass = 'badge-role-exec';
              ?>
              <span class="badge <?= $statusBadgeClass ?> d-none d-md-inline-block">
                <i class="bx bxs-shield-alt-2 me-1"></i><?= esc($userStatus) ?>
              </span>

              <!-- User Profile Dropdown -->
              <div class="dropdown position-relative" style="z-index: 1060;">
                <a class="nav-link dropdown-toggle hide-arrow p-0" href="javascript:void(0);" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false">
                  <div class="d-flex align-items-center gap-2">
                    <img src="<?= !empty(session()->get('pers_img')) ? (str_starts_with(session()->get('pers_img'), 'http') ? session()->get('pers_img') : 'https://personnel.skj.ac.th/uploads/admin/Personnal/' . session()->get('pers_img')) : base_url('sneat-assets/img/avatars/1.png') ?>" 
                         alt="Avatar" 
                         class="admin-user-avatar" />
                    <div class="d-none d-xl-flex flex-column text-start">
                      <span class="fw-semibold text-dark" style="font-size: 0.88rem; line-height: 1.2;">
                        <?= esc(session()->get('pers_firstname')) ?> <?= esc(session()->get('pers_lastname')) ?>
                      </span>
                      <small class="text-muted" style="font-size: 0.75rem;"><?= esc(session()->get('pers_username') ?? session()->get('email')) ?></small>
                    </div>
                    <i class="bx bx-chevron-down text-muted d-none d-xl-inline-block"></i>
                  </div>
                </a>
                
                <ul class="dropdown-menu dropdown-menu-end admin-dropdown-menu">
                  <li class="px-3 py-2 border-bottom mb-2 bg-white">
                    <div class="fw-bold text-dark" style="font-size: 0.95rem;"><?= esc(session()->get('pers_firstname')) ?> <?= esc(session()->get('pers_lastname')) ?></div>
                    <div class="small text-muted text-truncate" style="max-width: 210px;"><?= esc(session()->get('email') ?? session()->get('pers_username')) ?></div>
                    <div class="mt-2">
                      <span class="badge <?= $statusBadgeClass ?>"><?= esc($userStatus) ?></span>
                    </div>
                  </li>
                  <li>
                    <a class="dropdown-item admin-dropdown-item d-flex align-items-center gap-2" href="<?= base_url('/') ?>" target="_blank">
                      <i class="bx bx-globe text-primary"></i>
                      <span>เปิดหน้าเว็บไซต์หลัก</span>
                    </a>
                  </li>
                  <li><hr class="dropdown-divider my-1"></li>
                  <li>
                    <a class="dropdown-item admin-dropdown-item d-flex align-items-center gap-2 text-danger" href="<?= base_url('auth/logout') ?>">
                      <i class="bx bx-power-off"></i>
                      <span>ออกจากระบบ (Logout)</span>
                    </a>
                  </li>
                </ul>
              </div>

            </div>
          </div>
        </nav>
        <!-- / Navbar -->

        <!-- Mobile Sub-Navbar Navigation Pills (< 992px) -->
        <div class="admin-menu-bar d-lg-none">
          <div class="container-fluid px-3">
            <ul class="admin-nav-pills">
              <?php 
                $segment2 = current_url(true)->getSegment(2);
                $segment3 = current_url(true)->getSegment(3);
              ?>
              <li>
                <a href="<?= base_url('admin/documents') ?>" class="admin-nav-link <?= ($segment2 === 'documents' || ($segment2 === 'document' && $segment3 !== 'edit')) ? 'active' : '' ?>">
                  <i class="bx bx-collection"></i>
                  <span>จัดการเอกสาร</span>
                </a>
              </li>
              <li>
                <a href="<?= base_url('admin/upload') ?>" class="admin-nav-link <?= ($segment2 === 'upload') ? 'active' : '' ?>">
                  <i class="bx bx-cloud-upload"></i>
                  <span>อัปโหลดเอกสาร</span>
                </a>
              </li>
              <li>
                <a href="<?= base_url('admin/categories') ?>" class="admin-nav-link <?= ($segment2 === 'categories') ? 'active' : '' ?>">
                  <i class="bx bx-category"></i>
                  <span>จัดการประเภทเอกสาร</span>
                </a>
              </li>
              <?php if (session()->get('status') === 'Super Admin'): ?>
              <li>
                <a href="<?= base_url('admin/users') ?>" class="admin-nav-link <?= ($segment2 === 'users') ? 'active' : '' ?>">
                  <i class="bx bx-user-check"></i>
                  <span>กำหนดสิทธิ์ผู้ใช้งาน</span>
                </a>
              </li>
              <?php endif; ?>
            </ul>
          </div>
        </div>
      </header>
      <!-- / Sticky Top Header -->

      <!-- Main Layout Page & Content -->
      <div class="layout-page">
        <div class="content-wrapper">
          
          <main class="container-fluid flex-grow-1 px-3 px-md-4 py-4">
            <?= $this->renderSection('content') ?>
          </main>

          <!-- Modern Footer -->
          <footer class="py-3 px-4 border-top bg-white text-muted small mt-auto">
            <div class="container-fluid d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
              <div>
                © <?= date('Y') ?> <strong>SKJ Document Center</strong> - โรงเรียนสวนกุหลาบวิทยาลัย (จิรประวัติ) นครสวรรค์
              </div>
              <div class="d-flex align-items-center gap-3">
                <span>พัฒนาโดย <strong>Dekpaino</strong></span>
                <span class="text-muted">•</span>
                <a href="<?= base_url('/') ?>" class="text-decoration-none text-muted" target="_blank">
                  <i class="bx bx-home-alt me-1"></i>หน้าแรก
                </a>
              </div>
            </div>
          </footer>

        </div>
      </div>
    </div>
  </div>

  <!-- Mobile Bottom Navigation Bar -->
  <nav class="admin-bottom-nav d-md-none">
    <a href="<?= base_url('admin/documents') ?>" class="admin-bottom-nav-item <?= ($segment2 === 'documents' || ($segment2 === 'document' && $segment3 !== 'edit')) ? 'active' : '' ?>">
      <i class="bx bx-collection"></i>
      <span>เอกสาร</span>
    </a>
    <a href="<?= base_url('admin/upload') ?>" class="admin-bottom-nav-item <?= ($segment2 === 'upload') ? 'active' : '' ?>">
      <i class="bx bx-cloud-upload"></i>
      <span>อัปโหลด</span>
    </a>
    <a href="<?= base_url('admin/categories') ?>" class="admin-bottom-nav-item <?= ($segment2 === 'categories') ? 'active' : '' ?>">
      <i class="bx bx-category"></i>
      <span>หมวดหมู่</span>
    </a>
    <?php if (session()->get('status') === 'Super Admin'): ?>
    <a href="<?= base_url('admin/users') ?>" class="admin-bottom-nav-item <?= ($segment2 === 'users') ? 'active' : '' ?>">
      <i class="bx bx-user-check"></i>
      <span>สิทธิ์</span>
    </a>
    <?php else: ?>
    <a href="<?= base_url('/') ?>" class="admin-bottom-nav-item" target="_blank">
      <i class="bx bx-globe"></i>
      <span>หน้าหลัก</span>
    </a>
    <?php endif; ?>
  </nav>

  <!-- Core Scripts -->
  <script src="<?= base_url('sneat-assets/vendor/libs/jquery/jquery.js') ?>"></script>
  <script src="<?= base_url('sneat-assets/vendor/libs/popper/popper.js') ?>"></script>
  <script src="<?= base_url('sneat-assets/vendor/js/bootstrap.js') ?>"></script>
  <script src="<?= base_url('sneat-assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') ?>"></script>

  <!-- SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <?= $this->renderSection('foot_scripts') ?>

  <script>
    $(document).ready(function() {
      // Bootstrap Tooltips initialization
      var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
      var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
      });

      // Handle Flash Data Success
      <?php if (session()->getFlashdata('success')): ?>
        Swal.fire({
          icon: 'success',
          title: 'สำเร็จ!',
          text: '<?= esc(session()->getFlashdata('success'), 'js') ?>',
          confirmButtonText: 'ตกลง',
          customClass: {
            confirmButton: 'btn btn-skj-primary'
          },
          buttonsStyling: false
        });
      <?php endif; ?>

      // Handle Flash Data Error
      <?php if (session()->getFlashdata('error')): ?>
        Swal.fire({
          icon: 'error',
          title: 'เกิดข้อผิดพลาด!',
          text: '<?= esc(session()->getFlashdata('error'), 'js') ?>',
          confirmButtonText: 'ตกลง',
          customClass: {
            confirmButton: 'btn btn-skj-primary'
          },
          buttonsStyling: false
        });
      <?php endif; ?>

      // Global SweetAlert2 Delete Confirmation
      $(document).on('click', '.btn-delete-confirm', function(e) {
        e.preventDefault();
        var form = $(this).closest('form');
        var itemTitle = $(this).data('title') || 'รายการนี้';

        Swal.fire({
          title: 'ยืนยันการลบข้อมูล?',
          html: 'คุณแน่ใจหรือไม่ว่าต้องการลบ <strong>' + itemTitle + '</strong>?<br><small class="text-danger">การกระทำนี้ไม่สามารถย้อนกลับได้!</small>',
          icon: 'warning',
          showCancelButton: true,
          confirmButtonText: '<i class="bx bx-trash me-1"></i> ลบข้อมูล',
          cancelButtonText: 'ยกเลิก',
          customClass: {
            confirmButton: 'btn btn-danger me-2',
            cancelButton: 'btn btn-light'
          },
          buttonsStyling: false,
          reverseButtons: true
        }).then((result) => {
          if (result.isConfirmed) {
            Swal.fire({
              title: 'กำลังลบ...',
              text: 'กรุณารอสักครู่',
              allowOutsideClick: false,
              didOpen: () => {
                Swal.showLoading();
              }
            });
            form.submit();
          }
        });
      });
    });
  </script>
</body>
</html>

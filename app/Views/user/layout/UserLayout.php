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

    <!-- Fonts: K2D -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=K2D:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800&display=swap" rel="stylesheet" />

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
                <!-- Logo & System Name (Only this on Mobile) -->
                <a href="<?= base_url('/') ?>" class="app-brand-link gap-2 text-decoration-none py-1">
                    <span class="app-brand-logo demo">
                        <img src="https://skj.ac.th/uploads/logoSchool/LogoSKJ_4.png" alt="SKJ Logo" width="38" height="38">
                    </span>
                    <span class="app-brand-text demo menu-text fw-bold text-primary d-none d-sm-inline" style="font-size: 1.15rem;">ระบบศูนย์กลางเอกสาร SKJ Document Center</span>
                    <span class="app-brand-text demo menu-text fw-bold text-primary d-inline d-sm-none" style="font-size: 1rem;">SKJ Document Center</span>
                </a>

                <!-- Desktop Only Actions (>= 768px) -->
                <div class="d-none d-md-flex align-items-center gap-2">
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

    <!-- User Mobile Offcanvas Drawer (d-md-none) -->
    <div class="offcanvas offcanvas-start user-mobile-offcanvas d-md-none" tabindex="-1" id="userMobileOffcanvas" aria-labelledby="userMobileOffcanvasLabel">
      <div class="offcanvas-header py-3">
        <div class="d-flex align-items-center gap-2">
          <img src="https://skj.ac.th/uploads/logoSchool/LogoSKJ_4.png" alt="SKJ Logo" width="36" height="36">
          <div>
            <h6 class="offcanvas-title text-white fw-bold mb-0" id="userMobileOffcanvasLabel" style="font-size: 0.95rem;">SKJ Document Center</h6>
            <small class="text-white-50" style="font-size: 0.72rem;">ศูนย์กลางเอกสารดิจิทัล</small>
          </div>
        </div>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
      </div>
      <div class="offcanvas-body p-0">
        <!-- Quick Links -->
        <div class="p-3 bg-light border-bottom">
          <div class="small text-muted mb-2 fw-bold text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.5px;">เมนูหลัก</div>
          <div class="list-group list-group-flush rounded-3 shadow-sm overflow-hidden">
            <a href="<?= base_url('/') ?>" class="list-group-item list-group-item-action d-flex align-items-center gap-2 py-2">
              <i class="bx bx-home-alt text-success fs-5"></i>
              <span class="fw-semibold">หน้าแรก (เอกสารทั้งหมด)</span>
            </a>
            <a href="https://skj.ac.th" target="_blank" rel="noopener noreferrer" class="list-group-item list-group-item-action d-flex align-items-center gap-2 py-2">
              <i class="bx bx-globe text-info fs-5"></i>
              <span>เว็บไซต์หลักโรงเรียน (skj.ac.th)</span>
            </a>
            <?php if (!session()->get('isLoggedIn')): ?>
            <a href="<?= base_url('auth/login') ?>" class="list-group-item list-group-item-action d-flex align-items-center gap-2 py-2">
              <i class="bx bx-log-in-circle text-primary fs-5"></i>
              <span>เข้าสู่ระบบ Admin</span>
            </a>
            <?php else: ?>
            <a href="<?= base_url('admin/documents') ?>" class="list-group-item list-group-item-action d-flex align-items-center gap-2 py-2">
              <i class="bx bx-dashboard text-primary fs-5"></i>
              <span>แผงควบคุมระบบ (Admin)</span>
            </a>
            <?php endif; ?>
          </div>
        </div>

        <!-- Categories Tree -->
        <div class="p-3">
          <div class="small text-muted mb-2 fw-bold text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.5px;">หมวดหมู่ตามกลุ่มงาน</div>
          <?php
            try {
              $drawerWorkgroups = model('WorkgroupModel')->orderBy('id', 'ASC')->findAll();
              $drawerCatModel = model('CategoryModel');
            } catch (\Throwable $e) {
              $drawerWorkgroups = [];
            }
          ?>
          <div class="accordion accordion-flush" id="offcanvasWorkgroups">
            <?php if (!empty($drawerWorkgroups)): ?>
              <?php foreach ($drawerWorkgroups as $wg): ?>
                <?php $cats = $drawerCatModel->where('work_group_id', $wg['id'])->orderBy('name', 'ASC')->findAll(); ?>
                <div class="accordion-item border-0 mb-1">
                  <h2 class="accordion-header">
                    <button class="accordion-button collapsed py-2 px-2 bg-transparent text-dark rounded-2" type="button" data-bs-toggle="collapse" data-bs-target="#wg-collapse-<?= $wg['id'] ?>">
                      <i class="bx bx-folder text-primary me-2"></i>
                      <span class="small fw-semibold"><?= esc($wg['name']) ?></span>
                    </button>
                  </h2>
                  <div id="wg-collapse-<?= $wg['id'] ?>" class="accordion-collapse collapse">
                    <div class="list-group list-group-flush ms-3">
                      <?php if (!empty($cats)): ?>
                        <?php foreach ($cats as $c): ?>
                          <a href="<?= base_url('category/' . $c['slug']) ?>" class="list-group-item list-group-item-action py-1 px-2 border-0 small text-muted">
                            <i class="bx bx-chevron-right me-1"></i><?= esc($c['name']) ?>
                          </a>
                        <?php endforeach; ?>
                      <?php else: ?>
                        <span class="list-group-item border-0 small text-muted py-1 px-2">ไม่มีหมวดหมู่ย่อย</span>
                      <?php endif; ?>
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>

    <!-- Mobile Bottom Navigation Bar (d-md-none) -->
    <nav class="user-bottom-nav d-md-none">
      <a href="<?= base_url('/') ?>" class="user-bottom-nav-item <?= current_url() == base_url('/') ? 'active' : '' ?>">
        <i class="bx bx-home-alt"></i>
        <span>หน้าแรก</span>
      </a>
      <button class="user-bottom-nav-item" type="button" data-bs-toggle="offcanvas" data-bs-target="#userMobileOffcanvas">
        <i class="bx bx-category"></i>
        <span>หมวดหมู่</span>
      </button>
      <button class="user-bottom-nav-item" type="button" onclick="focusMobileSearch()">
        <i class="bx bx-search"></i>
        <span>ค้นหา</span>
      </button>
      <a href="https://skj.ac.th" target="_blank" rel="noopener noreferrer" class="user-bottom-nav-item">
        <i class="bx bx-globe"></i>
        <span>เว็บ ส.ก.จ.</span>
      </a>
      <?php if (!session()->get('isLoggedIn')): ?>
      <a href="<?= base_url('auth/login') ?>" class="user-bottom-nav-item">
        <i class="bx bx-user"></i>
        <span>แอดมิน</span>
      </a>
      <?php else: ?>
      <a href="<?= base_url('admin/documents') ?>" class="user-bottom-nav-item active">
        <i class="bx bx-dashboard"></i>
        <span>แผงควบคุม</span>
      </a>
      <?php endif; ?>
    </nav>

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
      function focusMobileSearch() {
        const searchInput = document.getElementById('mobileDocSearchInput');
        if (searchInput) {
          searchInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
          setTimeout(() => searchInput.focus(), 300);
        } else {
          window.location.href = '<?= base_url('/') ?>';
        }
      }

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

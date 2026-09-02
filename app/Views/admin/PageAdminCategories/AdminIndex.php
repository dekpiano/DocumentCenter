<?= $this->extend('admin/layout/AdminLayout') ?>

<?= $this->section('page_title') ?>จัดการประเภทเอกสาร<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php
  // Calculate stats
  $totalCats = 0;
  $totalWgs = !empty($grouped_categories) ? count($grouped_categories) : 0;
  if (!empty($grouped_categories)) {
      foreach ($grouped_categories as $wg => $cats) {
          $totalCats += count($cats);
      }
  }
?>

<!-- Page Header -->
<div class="admin-page-header">
  <div>
    <h1 class="admin-page-title">
      <i class="bx bx-category"></i>
      <span>จัดการประเภทเอกสาร</span>
    </h1>
    <p class="admin-page-subtitle">กำหนดและจัดระเบียบหมวดหมู่ของเอกสารและแบบฟอร์มตามกลุ่มงาน</p>
  </div>
  <div>
    <a href="<?= site_url('admin/categories/create') ?>" class="btn btn-skj-primary">
      <i class="bx bx-plus-circle font-size-18"></i>
      <span>เพิ่มประเภทเอกสารใหม่</span>
    </a>
  </div>
</div>

<!-- Category Stat Summary Row -->
<div class="row g-3 mb-4">
  <div class="col-sm-6 col-md-4">
    <div class="admin-stat-card">
      <div>
        <div class="admin-stat-value"><?= number_format($totalCats) ?></div>
        <div class="admin-stat-label">ประเภทเอกสารทั้งหมด</div>
      </div>
      <div class="admin-stat-icon purple">
        <i class="bx bxs-category"></i>
      </div>
    </div>
  </div>

  <div class="col-sm-6 col-md-4">
    <div class="admin-stat-card">
      <div>
        <div class="admin-stat-value"><?= number_format($totalWgs) ?></div>
        <div class="admin-stat-label">กลุ่มงานที่เกี่ยวข้อง</div>
      </div>
      <div class="admin-stat-icon emerald">
        <i class="bx bxs-buildings"></i>
      </div>
    </div>
  </div>

  <div class="col-sm-12 col-md-4">
    <div class="admin-stat-card">
      <div>
        <div class="admin-stat-value" style="font-size: 1.25rem;">URL Slugs</div>
        <div class="admin-stat-label">โครงสร้าง URL อัตโนมัติ</div>
      </div>
      <div class="admin-stat-icon blue">
        <i class="bx bx-link-alt"></i>
      </div>
    </div>
  </div>
</div>

<!-- Categories Grouped by Work Group -->
<div id="categoriesAccordion">
  <?php if (!empty($grouped_categories)):
      $wg_index = 0;
      foreach ($grouped_categories as $work_group => $categories):
          $is_open = ($wg_index === 0);
  ?>
    <div class="admin-wg-card <?= $is_open ? 'is-open' : '' ?>">
      
      <div class="admin-wg-header" data-target="#collapse-cat-wg-<?= $wg_index ?>">
        <div class="admin-wg-title">
          <div class="admin-wg-icon-badge">
            <i class="bx bxs-folder"></i>
          </div>
          <div>
            <span><?= esc($work_group) ?></span>
            <span class="admin-wg-badge-count ms-2"><?= count($categories) ?> ประเภท</span>
          </div>
        </div>
        <i class="bx bx-chevron-down admin-wg-chevron"></i>
      </div>

      <div id="collapse-cat-wg-<?= $wg_index ?>" class="admin-wg-collapse" style="<?= $is_open ? '' : 'display: none;' ?>">
        <div class="admin-wg-body">
          <?php if (!empty($categories)): ?>
            <div class="admin-table-wrapper">
              <table class="table admin-table">
                <thead>
                  <tr>
                    <th style="min-width: 250px;">ชื่อประเภทเอกสาร</th>
                    <th style="min-width: 200px;">Slug (URL Alias)</th>
                    <th style="width: 140px; text-align: center;">จัดการ</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($categories as $cat): ?>
                    <tr>
                      <td>
                        <div class="d-flex align-items-center gap-2">
                          <span class="badge bg-label-primary p-2 rounded">
                            <i class="bx bx-bookmark font-size-16"></i>
                          </span>
                          <span class="fw-semibold text-dark"><?= esc($cat['name']) ?></span>
                        </div>
                      </td>
                      <td>
                        <span class="badge bg-label-secondary font-monospace px-2 py-1" style="font-size: 0.8rem;">
                          <?= esc($cat['slug']) ?>
                        </span>
                      </td>
                      <td>
                        <div class="btn-action-group justify-content-center">
                          <a href="<?= site_url('admin/categories/edit/' . $cat['id']) ?>" 
                             class="btn-action-icon btn-action-edit" 
                             title="แก้ไข" 
                             data-bs-toggle="tooltip">
                            <i class="bx bx-edit"></i>
                          </a>
                          <form method="post" action="<?= site_url('admin/categories/delete/' . $cat['id']) ?>" style="display: inline;">
                            <?= csrf_field() ?>
                            <button type="button" 
                                    class="btn-action-icon btn-action-delete btn-delete-confirm" 
                                    title="ลบประเภทเอกสาร" 
                                    data-title="<?= esc($cat['name']) ?>"
                                    data-bs-toggle="tooltip">
                              <i class="bx bx-trash"></i>
                            </button>
                          </form>
                        </div>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php else: ?>
            <p class="text-muted text-center py-3 mb-0">ไม่มีประเภทเอกสารในกลุ่มงานนี้</p>
          <?php endif; ?>
        </div>
      </div>

    </div>
  <?php
      $wg_index++;
      endforeach;
  else: ?>
    <div class="admin-card text-center py-5">
      <div class="admin-card-body">
        <div class="mb-3 text-muted" style="font-size: 3.5rem;">
          <i class="bx bx-category"></i>
        </div>
        <h4 class="fw-bold text-dark">ยังไม่มีประเภทเอกสารในระบบ</h4>
        <p class="text-muted mb-4">เริ่มต้นสร้างประเภทเอกสารเพื่อให้เจ้าหน้าที่สามารถอัปโหลดไฟล์ได้อย่างเป็นหมวดหมู่</p>
        <a href="<?= site_url('admin/categories/create') ?>" class="btn btn-skj-primary">
          <i class="bx bx-plus-circle me-1"></i> เพิ่มประเภทเอกสารใหม่
        </a>
      </div>
    </div>
  <?php endif; ?>
</div>

<?= $this->endSection() ?>

<?= $this->section('foot_scripts') ?>
<script>
  $(document).ready(function() {
    $(document).on('click', '.admin-wg-header', function() {
      var card = $(this).closest('.admin-wg-card');
      var collapse = card.find('.admin-wg-collapse');

      if (card.hasClass('is-open')) {
        collapse.slideUp(200);
        card.removeClass('is-open');
      } else {
        collapse.slideDown(200);
        card.addClass('is-open');
      }
    });
  });
</script>
<?= $this->endSection() ?>

<?= $this->extend('admin/layout/AdminLayout') ?>

<?= $this->section('page_title') ?>จัดการเอกสาร<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php
  // Calculate Summary Statistics
  $totalDocs = 0;
  $totalCategories = 0;
  $totalWorkGroups = !empty($grouped_documents) ? count($grouped_documents) : 0;
  
  if (!empty($grouped_documents)) {
      foreach ($grouped_documents as $wg => $cats) {
          $totalCategories += count($cats);
          foreach ($cats as $catName => $docs) {
              $totalDocs += count($docs);
          }
      }
  }
?>

<!-- Page Header -->
<div class="admin-page-header">
  <div>
    <h1 class="admin-page-title">
      <i class="bx bx-collection"></i>
      <span>จัดการเอกสารและแบบฟอร์ม</span>
    </h1>
    <p class="admin-page-subtitle">ตรวจสอบ จัดระเบียบ ดาวน์โหลด และแก้ไขไฟล์เอกสารทั้งหมดของโรงเรียน</p>
  </div>
  <div class="d-flex align-items-center gap-2">
    <a href="<?= site_url('admin/upload') ?>" class="btn btn-skj-primary">
      <i class="bx bx-cloud-upload font-size-18"></i>
      <span>อัปโหลดเอกสารใหม่</span>
    </a>
  </div>
</div>

<!-- Quick Statistics Row -->
<div class="row g-3 mb-4">
  <div class="col-6 col-lg-3">
    <div class="admin-stat-card">
      <div>
        <div class="admin-stat-value"><?= number_format($totalDocs) ?></div>
        <div class="admin-stat-label">เอกสารทั้งหมด</div>
      </div>
      <div class="admin-stat-icon emerald">
        <i class="bx bxs-file-doc"></i>
      </div>
    </div>
  </div>

  <div class="col-6 col-lg-3">
    <div class="admin-stat-card">
      <div>
        <div class="admin-stat-value"><?= number_format($totalWorkGroups) ?></div>
        <div class="admin-stat-label">กลุ่มงาน</div>
      </div>
      <div class="admin-stat-icon blue">
        <i class="bx bxs-buildings"></i>
      </div>
    </div>
  </div>

  <div class="col-6 col-lg-3">
    <div class="admin-stat-card">
      <div>
        <div class="admin-stat-value"><?= number_format($totalCategories) ?></div>
        <div class="admin-stat-label">ประเภทเอกสาร</div>
      </div>
      <div class="admin-stat-icon purple">
        <i class="bx bxs-category"></i>
      </div>
    </div>
  </div>

  <div class="col-6 col-lg-3">
    <div class="admin-stat-card">
      <div>
        <div class="admin-stat-value" style="font-size: 1.3rem;">
          <?= esc(session()->get('status') ?? 'Member') ?>
        </div>
        <div class="admin-stat-label">ระดับสิทธิ์ของคุณ</div>
      </div>
      <div class="admin-stat-icon amber">
        <i class="bx bxs-user-badge"></i>
      </div>
    </div>
  </div>
</div>

<!-- Search & Controls Toolbar -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
  <div class="admin-search-wrapper">
    <i class="bx bx-search admin-search-icon"></i>
    <input type="text" id="docLiveSearch" class="admin-search-input" placeholder="พิมพ์เพื่อค้นหาเอกสาร, รหัส หรือชื่อไฟล์..." />
  </div>
  <div class="d-flex align-items-center gap-2">
    <button type="button" class="btn btn-sm btn-skj-secondary" id="btnExpandAll">
      <i class="bx bx-expand-vertical me-1"></i> ขยายทั้งหมด
    </button>
    <button type="button" class="btn btn-sm btn-skj-secondary" id="btnCollapseAll">
      <i class="bx bx-collapse-vertical me-1"></i> ยุบทั้งหมด
    </button>
  </div>
</div>

<!-- Documents Grouped by Work Group -->
<div id="documentsAccordion">
  <?php if (!empty($grouped_documents)):
      $wg_index = 0;
      foreach ($grouped_documents as $work_group => $categories):
          $first_doc = reset($categories)[0] ?? null;
          $current_wg_id = $first_doc['work_group_id'] ?? null;
          $is_active = ($active_wg_id == $current_wg_id) || ($wg_index === 0);
          
          // Count docs in this work group
          $wgDocCount = 0;
          foreach ($categories as $docs) {
              $wgDocCount += count($docs);
          }
  ?>
    <div class="admin-wg-card <?= $is_active ? 'is-open' : '' ?>" data-wg-name="<?= esc(mb_strtolower($work_group)) ?>">
      
      <!-- Workgroup Card Header -->
      <div class="admin-wg-header" data-target="#collapse-wg-<?= $wg_index ?>">
        <div class="admin-wg-title">
          <div class="admin-wg-icon-badge">
            <i class="bx bxs-folder-open"></i>
          </div>
          <div>
            <span><?= esc($work_group) ?></span>
            <span class="admin-wg-badge-count ms-2"><?= $wgDocCount ?> รายการ</span>
          </div>
        </div>
        <i class="bx bx-chevron-down admin-wg-chevron"></i>
      </div>

      <!-- Workgroup Content Body -->
      <div id="collapse-wg-<?= $wg_index ?>" class="admin-wg-collapse" style="<?= $is_active ? '' : 'display: none;' ?>">
        <div class="admin-wg-body">
          <?php if (!empty($categories)):
              foreach ($categories as $category => $documents): ?>
                <div class="admin-cat-section">
                  <div class="admin-cat-title">
                    <i class="bx bx-bookmark text-primary"></i>
                    <span><?= esc($category) ?></span>
                    <span class="badge bg-label-secondary rounded-pill ms-1" style="font-size: 0.72rem;"><?= count($documents) ?></span>
                  </div>

                  <!-- Desktop Table View (>= 768px) -->
                  <div class="admin-table-wrapper d-none d-md-block">
                    <table class="table admin-table">
                      <thead>
                        <tr>
                          <th style="min-width: 250px;">หัวข้อเอกสาร</th>
                          <th style="width: 130px;">รหัสเอกสาร</th>
                          <th style="min-width: 200px;">ไฟล์ต้นฉบับ</th>
                          <th style="width: 120px;">วันที่อัปโหลด</th>
                          <th style="width: 140px; text-align: center;">จัดการ</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php foreach ($documents as $doc):
                            $ext = strtolower(pathinfo($doc['original_name'], PATHINFO_EXTENSION));
                            $badgeClass = 'badge-file-generic';
                            $fileIcon = 'bx-file';

                            if ($ext === 'pdf') {
                                $badgeClass = 'badge-file-pdf';
                                $fileIcon = 'bxs-file-pdf';
                            } elseif (in_array($ext, ['doc', 'docx'])) {
                                $badgeClass = 'badge-file-doc';
                                $fileIcon = 'bxs-file-doc';
                            } elseif (in_array($ext, ['xls', 'xlsx', 'csv'])) {
                                $badgeClass = 'badge-file-xls';
                                $fileIcon = 'bxs-file-export';
                            } elseif (in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'])) {
                                $badgeClass = 'badge-file-img';
                                $fileIcon = 'bxs-file-image';
                            }
                        ?>
                          <tr class="doc-row" data-search-text="<?= esc(mb_strtolower($doc['title'] . ' ' . ($doc['official_id'] ?? '') . ' ' . ($doc['fiscal_year'] ?? '') . ' ' . $doc['original_name'] . ' ' . $category . ' ' . $work_group)) ?>">
                            <td>
                              <div class="fw-semibold text-dark text-truncate" style="max-width: 300px;" title="<?= esc($doc['title']) ?>" data-bs-toggle="tooltip">
                                <?= esc($doc['title']) ?>
                              </div>
                              <?php if (!empty($doc['fiscal_year'])): ?>
                                <span class="badge bg-label-info rounded-pill" style="font-size: 0.68rem;">
                                  <i class="bx bx-calendar me-1"></i>ปีงบประมาณ <?= esc($doc['fiscal_year']) ?>
                                </span>
                              <?php endif; ?>
                            </td>
                            <td>
                              <?php if (!empty($doc['official_id'])): ?>
                                <span class="badge bg-label-primary font-monospace" style="font-size: 0.75rem;">
                                  <?= esc($doc['official_id']) ?>
                                </span>
                              <?php else: ?>
                                <span class="text-muted">-</span>
                              <?php endif; ?>
                            </td>
                            <td>
                              <div class="d-flex align-items-center gap-2">
                                <span class="badge-file-type <?= $badgeClass ?>">
                                  <i class="bx <?= $fileIcon ?>"></i>
                                  <?= strtoupper($ext ?: 'FILE') ?>
                                </span>
                                <span class="text-truncate small text-muted" style="max-width: 180px;" title="<?= esc($doc['original_name']) ?>">
                                  <?= esc($doc['original_name']) ?>
                                </span>
                              </div>
                            </td>
                            <td>
                              <span class="small text-muted">
                                <i class="bx bx-calendar me-1"></i><?= date('d/m/Y', strtotime($doc['created_at'])) ?>
                              </span>
                            </td>
                            <td>
                              <div class="btn-action-group justify-content-center">
                                <a href="<?= site_url('admin/document/download/' . $doc['id']) ?>" 
                                   class="btn-action-icon btn-action-download" 
                                   title="ดาวน์โหลด" 
                                   target="_blank" 
                                   rel="noopener noreferrer"
                                   data-bs-toggle="tooltip">
                                  <i class="bx bx-download"></i>
                                </a>
                                <a href="<?= site_url('admin/document/edit/' . $doc['id']) ?>" 
                                   class="btn-action-icon btn-action-edit" 
                                   title="แก้ไข" 
                                   data-bs-toggle="tooltip">
                                  <i class="bx bx-edit"></i>
                                </a>
                                <form method="post" action="<?= site_url('admin/document/delete/' . $doc['id']) ?>" style="display: inline;">
                                  <?= csrf_field() ?>
                                  <button type="button" 
                                          class="btn-action-icon btn-action-delete btn-delete-confirm" 
                                          title="ลบเอกสาร" 
                                          data-title="<?= esc($doc['title']) ?>"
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

                  <!-- Mobile Card View (< 768px) -->
                  <div class="doc-mobile-list d-block d-md-none">
                    <?php foreach ($documents as $doc):
                        $ext = strtolower(pathinfo($doc['original_name'], PATHINFO_EXTENSION));
                        $badgeClass = 'badge-file-generic';
                        $fileIcon = 'bx-file';

                        if ($ext === 'pdf') {
                            $badgeClass = 'badge-file-pdf';
                            $fileIcon = 'bxs-file-pdf';
                        } elseif (in_array($ext, ['doc', 'docx'])) {
                            $badgeClass = 'badge-file-doc';
                            $fileIcon = 'bxs-file-doc';
                        } elseif (in_array($ext, ['xls', 'xlsx', 'csv'])) {
                            $badgeClass = 'badge-file-xls';
                            $fileIcon = 'bxs-file-export';
                        } elseif (in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'])) {
                            $badgeClass = 'badge-file-img';
                            $fileIcon = 'bxs-file-image';
                        }
                    ?>
                      <div class="doc-mobile-card doc-row" data-search-text="<?= esc(mb_strtolower($doc['title'] . ' ' . ($doc['official_id'] ?? '') . ' ' . ($doc['fiscal_year'] ?? '') . ' ' . $doc['original_name'] . ' ' . $category . ' ' . $work_group)) ?>">
                        <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                          <div class="doc-mobile-card-title">
                            <?= esc($doc['title']) ?>
                          </div>
                          <?php if (!empty($doc['official_id'])): ?>
                            <span class="badge bg-label-primary font-monospace flex-shrink-0" style="font-size: 0.72rem;">
                              <?= esc($doc['official_id']) ?>
                            </span>
                          <?php endif; ?>
                        </div>

                        <div class="doc-mobile-card-meta">
                          <span class="badge-file-type <?= $badgeClass ?>">
                            <i class="bx <?= $fileIcon ?>"></i>
                            <?= strtoupper($ext ?: 'FILE') ?>
                          </span>
                          <?php if (!empty($doc['fiscal_year'])): ?>
                            <span class="badge bg-label-info rounded-pill" style="font-size: 0.7rem;">
                              ปีงบ <?= esc($doc['fiscal_year']) ?>
                            </span>
                          <?php endif; ?>
                          <span class="text-truncate" style="max-width: 140px;"><?= esc($doc['original_name']) ?></span>
                          <span>•</span>
                          <span><i class="bx bx-calendar me-1"></i><?= date('d/m/Y', strtotime($doc['created_at'])) ?></span>
                        </div>

                        <div class="doc-mobile-actions">
                          <a href="<?= site_url('admin/document/download/' . $doc['id']) ?>" 
                             class="doc-mobile-btn doc-mobile-btn-download" target="_blank" rel="noopener noreferrer">
                            <i class="bx bx-download"></i> ดาวน์โหลด
                          </a>
                          <a href="<?= site_url('admin/document/edit/' . $doc['id']) ?>" 
                             class="doc-mobile-btn doc-mobile-btn-edit">
                            <i class="bx bx-edit"></i> แก้ไข
                          </a>
                          <form method="post" action="<?= site_url('admin/document/delete/' . $doc['id']) ?>" style="flex: 1; display: inline-flex;">
                            <?= csrf_field() ?>
                            <button type="button" 
                                    class="doc-mobile-btn doc-mobile-btn-delete w-100 btn-delete-confirm" 
                                    data-title="<?= esc($doc['title']) ?>">
                              <i class="bx bx-trash"></i> ลบ
                            </button>
                          </form>
                        </div>
                      </div>
                    <?php endforeach; ?>
                  </div>
                </div>
              <?php endforeach;
          endif; ?>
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
          <i class="bx bx-folder-open"></i>
        </div>
        <h4 class="fw-bold text-dark">ยังไม่มีเอกสารในระบบ</h4>
        <p class="text-muted mb-4">เริ่มต้นสร้างฐานข้อมูลแบบฟอร์มและเอกสารโดยการอัปโหลดไฟล์แรกของคุณ</p>
        <a href="<?= site_url('admin/upload') ?>" class="btn btn-skj-primary">
          <i class="bx bx-cloud-upload me-1"></i> อัปโหลดเอกสารใหม่
        </a>
      </div>
    </div>
  <?php endif; ?>
</div>

<div id="noSearchResults" class="admin-card text-center py-5" style="display: none;">
  <div class="admin-card-body">
    <div class="mb-2 text-muted" style="font-size: 2.5rem;">
      <i class="bx bx-search-alt"></i>
    </div>
    <h5 class="fw-bold text-dark mb-1">ไม่พบเอกสารที่ตรงกับคำค้นหา</h5>
    <p class="text-muted small">ลองเปลี่ยนคำค้นหา หรือตรวจสอบการสะกดชื่อเอกสารอีกครั้ง</p>
  </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('foot_scripts') ?>
<script>
  $(document).ready(function() {
    // Accordion Toggle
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

    // Expand All
    $('#btnExpandAll').on('click', function() {
      $('.admin-wg-card').addClass('is-open');
      $('.admin-wg-collapse').slideDown(200);
    });

    // Collapse All
    $('#btnCollapseAll').on('click', function() {
      $('.admin-wg-card').removeClass('is-open');
      $('.admin-wg-collapse').slideUp(200);
    });

    // Real-time Live Search Filter
    $('#docLiveSearch').on('input', function() {
      var query = $(this).val().toLowerCase().trim();
      var anyVisible = false;

      if (!query) {
        $('.doc-row').show();
        $('.admin-cat-section').show();
        $('.admin-wg-card').show();
        $('#noSearchResults').hide();
        return;
      }

      // Automatically open all cards when searching
      $('.admin-wg-card').addClass('is-open');
      $('.admin-wg-collapse').show();

      $('.admin-wg-card').each(function() {
        var wgCard = $(this);
        var wgHasMatch = false;

        wgCard.find('.admin-cat-section').each(function() {
          var catSection = $(this);
          var catHasMatch = false;

          catSection.find('.doc-row').each(function() {
            var row = $(this);
            var text = row.data('search-text') || '';

            if (text.indexOf(query) !== -1) {
              row.show();
              catHasMatch = true;
              wgHasMatch = true;
              anyVisible = true;
            } else {
              row.hide();
            }
          });

          if (catHasMatch) {
            catSection.show();
          } else {
            catSection.hide();
          }
        });

        if (wgHasMatch) {
          wgCard.show();
        } else {
          wgCard.hide();
        }
      });

      if (!anyVisible) {
        $('#noSearchResults').show();
      } else {
        $('#noSearchResults').hide();
      }
    });
  });
</script>
<?= $this->endSection() ?>

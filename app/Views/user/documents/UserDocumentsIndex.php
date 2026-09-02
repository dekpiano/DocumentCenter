<?= $this->extend('user/layout/UserLayout') ?>

<?= $this->section('page_title') ?>หน้าแรก<?= $this->endSection() ?>

<?php
function getFileIconInfo($filename) {
    $ext = pathinfo($filename, PATHINFO_EXTENSION);
    switch (strtolower($ext)) {
        case 'pdf': return ['icon' => 'bx bxs-file-pdf', 'box' => 'skj-icon-pdf-box'];
        case 'doc':
        case 'docx': return ['icon' => 'bx bxs-file-doc', 'box' => 'skj-icon-doc-box'];
        case 'xls':
        case 'xlsx': return ['icon' => 'bx bxs-file-excel', 'box' => 'skj-icon-xls-box'];
        case 'jpg':
        case 'jpeg':
        case 'png':
        case 'gif': return ['icon' => 'bx bxs-file-image', 'box' => 'skj-icon-img-box'];
        case 'zip':
        case 'rar': return ['icon' => 'bx bxs-file-archive', 'box' => 'skj-icon-zip-box'];
        default: return ['icon' => 'bx bxs-file', 'box' => 'skj-icon-gen-box'];
    }
}

$totalDocCount = 0;
if (!empty($categorizedDocuments)) {
    foreach ($categorizedDocuments as $catGroup) {
        if (!empty($catGroup['documents'])) {
            $totalDocCount += count($catGroup['documents']);
        }
    }
}
$workgroupCount = !empty($sidebarData) ? count($sidebarData) : 0;
?>

<?= $this->section('head_styles') ?>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Hero Banner (SKJ Emerald Green with Animated SVG Background) -->
<div class="skj-hero-banner mb-4">
    <!-- Animated SVG Layer -->
    <div class="skj-hero-svg-bg">
        <svg viewBox="0 0 1440 320" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <linearGradient id="heroGrad1" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#ffffff" stop-opacity="0.18" />
                    <stop offset="100%" stop-color="#34d399" stop-opacity="0.05" />
                </linearGradient>
            </defs>
            <path class="skj-wave-1" fill="url(#heroGrad1)" d="M0,192L48,197.3C96,203,192,213,288,197.3C384,181,480,139,576,149.3C672,160,768,224,864,224C960,224,1056,160,1152,144C1248,128,1344,160,1392,176L1440,192L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path>
            <circle class="skj-pulse-circle-1" cx="180" cy="70" r="130" fill="rgba(255,255,255,0.08)" />
            <circle class="skj-pulse-circle-2" cx="1250" cy="220" r="180" fill="rgba(255,255,255,0.05)" />
        </svg>
    </div>

    <!-- Banner Content -->
    <div class="row align-items-center position-relative" style="z-index: 2;">
        <div class="col-lg-8 mb-3 mb-lg-0">
            <span class="badge bg-white text-success rounded-pill px-3 py-1 fw-semibold mb-2" style="font-size: 0.8rem; color: #059669 !important;">
                <i class='bx bxs-check-shield me-1'></i> ศูนย์กลางเอกสารดิจิทัล SKJ
            </span>
            <h3 class="skj-hero-title mb-2">ระบบค้นหาและดาวน์โหลดเอกสาร</h3>
            <p class="skj-hero-subtitle mb-0">
                ดาวน์โหลดแบบฟอร์ม คำสั่ง และเอกสารราชการ โรงเรียนสวนกุหลาบวิทยาลัย (จิรประวัติ) นครสวรรค์
            </p>
        </div>
        <div class="col-lg-4">
            <div class="d-flex gap-2 justify-content-lg-end">
                <div class="skj-hero-stat">
                    <i class='bx bxs-file fs-2 text-white'></i>
                    <div>
                        <div class="skj-hero-stat-val"><?= number_format($totalDocCount) ?></div>
                        <div class="skj-hero-stat-lbl">เอกสารทั้งหมด</div>
                    </div>
                </div>
                <div class="skj-hero-stat">
                    <i class='bx bxs-grid-alt fs-2 text-white'></i>
                    <div>
                        <div class="skj-hero-stat-val"><?= number_format($workgroupCount) ?></div>
                        <div class="skj-hero-stat-lbl">กลุ่มงาน / ฝ่าย</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Filters / Categories Sidebar (Desktop only >= 768px: 100% original PC layout) -->
    <div class="col-lg-3 col-md-4 mb-4 d-none d-md-block">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center py-3">
                <h5 class="mb-0 fs-6 fw-bold"><i class='bx bxs-category me-2 text-primary'></i>หมวดหมู่เอกสาร</h5>
                <a href="<?= base_url('/') ?>" class="badge bg-label-primary rounded-pill">ทั้งหมด</a>
            </div>
            <div class="accordion accordion-flush" id="categoryAccordion">
                <?php if (!empty($sidebarData)): ?>
                    <?php foreach ($sidebarData as $index => $group): ?>
                        <?php
                        $isExpanded = false;
                        if (isset($activeCategory) && !empty($group['categories'])) {
                            foreach ($group['categories'] as $cat) {
                                if ($cat['id'] === $activeCategory['id']) {
                                    $isExpanded = true;
                                    break;
                                }
                            }
                        }
                        ?>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="heading-<?= $group['workgroup']['id'] ?>">
                                <button class="accordion-button <?= $isExpanded ? '' : 'collapsed' ?> py-3" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapse-<?= $group['workgroup']['id'] ?>" aria-expanded="<?= $isExpanded ? 'true' : 'false' ?>"
                                    aria-controls="collapse-<?= $group['workgroup']['id'] ?>">
                                    <i class='bx bx-folder me-2 text-primary'></i> <?= esc($group['workgroup']['name']) ?>
                                </button>
                            </h2>
                            <div id="collapse-<?= $group['workgroup']['id'] ?>"
                                class="accordion-collapse collapse <?= $isExpanded ? 'show' : '' ?>"
                                aria-labelledby="heading-<?= $group['workgroup']['id'] ?>">
                                <div class="list-group list-group-flush">
                                    <?php if (!empty($group['categories'])): ?>
                                        <?php foreach ($group['categories'] as $cat): ?>
                                            <a href="<?= base_url('category/' . $cat['slug']) ?>"
                                               class="list-group-item list-group-item-action py-2 ps-4 <?= (isset($activeCategory) && $activeCategory['id'] == $cat['id']) ? 'active' : '' ?>">
                                                <i class='bx bx-chevron-right me-1'></i><?= esc($cat['name']) ?>
                                            </a>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <span class="list-group-item text-muted small ps-4 py-2">ไม่มีประเภทเอกสาร</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="p-3 text-center text-muted small">ไม่มีหมวดหมู่</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <!-- /Filters / Categories Sidebar (Desktop) -->

    <!-- Mobile Categories Filter (< 768px only) -->
    <div class="col-12 d-block d-md-none mb-3">
        <!-- Quick Horizontal Swipeable Category Pills -->
        <div class="skj-mobile-cat-scroll d-flex">
            <a href="<?= base_url('/') ?>" class="skj-mobile-cat-pill <?= empty($activeCategory) ? 'active' : '' ?>">
                <i class="bx bxs-grid-alt me-1"></i> ทั้งหมด
            </a>
            <?php if (!empty($sidebarData)): ?>
                <?php foreach ($sidebarData as $group): ?>
                    <?php if (!empty($group['categories'])): ?>
                        <?php foreach ($group['categories'] as $cat): ?>
                            <a href="<?= base_url('category/' . $cat['slug']) ?>" 
                               class="skj-mobile-cat-pill <?= (isset($activeCategory) && $activeCategory['id'] == $cat['id']) ? 'active' : '' ?>">
                                <?= esc($cat['name']) ?>
                            </a>
                        <?php endforeach; ?>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Collapsible Accordion for Mobile Deep Browsing -->
        <button class="btn btn-outline-success w-100 rounded-pill d-flex align-items-center justify-content-between px-3 py-2 shadow-sm" type="button" data-bs-toggle="collapse" data-bs-target="#mobileCategoryCollapse" aria-expanded="false">
            <span class="d-flex align-items-center gap-2">
                <i class="bx bx-filter-alt"></i>
                <span class="fw-medium">เลือกตามกลุ่มงาน / ฝ่าย <?= !empty($activeCategory) ? '('.esc($activeCategory['name']).')' : '' ?></span>
            </span>
            <i class="bx bx-chevron-down"></i>
        </button>
        <div class="collapse mt-2" id="mobileCategoryCollapse">
            <div class="card shadow-sm border-0">
                <div class="accordion accordion-flush" id="mobileCategoryAccordion">
                    <?php if (!empty($sidebarData)): ?>
                        <?php foreach ($sidebarData as $index => $group): ?>
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="heading-m-<?= $group['workgroup']['id'] ?>">
                                    <button class="accordion-button collapsed py-2" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapse-m-<?= $group['workgroup']['id'] ?>">
                                        <i class='bx bx-folder me-2 text-primary'></i> <?= esc($group['workgroup']['name']) ?>
                                    </button>
                                </h2>
                                <div id="collapse-m-<?= $group['workgroup']['id'] ?>" class="accordion-collapse collapse">
                                    <div class="list-group list-group-flush">
                                        <?php if (!empty($group['categories'])): ?>
                                            <?php foreach ($group['categories'] as $cat): ?>
                                                <a href="<?= base_url('category/' . $cat['slug']) ?>"
                                                   class="list-group-item list-group-item-action py-2 ps-4 <?= (isset($activeCategory) && $activeCategory['id'] == $cat['id']) ? 'active' : '' ?>">
                                                    <i class='bx bx-chevron-right me-1'></i><?= esc($cat['name']) ?>
                                                </a>
                                            <?php endforeach; ?>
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
    <!-- /Mobile Categories Filter -->

    <!-- Document List & Grid -->
    <div class="col-lg-9 col-md-8">
        <div class="card mb-4">
            <?php
            $pageTitle = 'เอกสารทั้งหมด';
            $pageIcon = 'bxs-collection';
            if (isset($activeCategory) && $activeCategory) {
                $workgroupName = '';
                foreach ($sidebarData as $group) {
                    if (!empty($group['categories'])) {
                        foreach ($group['categories'] as $cat) {
                            if ($cat['id'] === $activeCategory['id']) {
                                $workgroupName = $group['workgroup']['name'];
                                break 2;
                            }
                        }
                    }
                }
                $pageTitle = esc($workgroupName) . ' / ' . esc($activeCategory['name']);
                $pageIcon = 'bxs-folder-open';
            }
            ?>
            <div class="card-header d-flex justify-content-between align-items-center py-3">
                <h5 class="mb-0 fs-6 fw-bold">
                    <i class='bx <?= $pageIcon ?> me-2 text-primary'></i><?= $pageTitle ?>
                </h5>

                <!-- Layout View Switcher Buttons -->
                <div class="skj-view-toggle">
                    <button class="btn active" id="btnTableView" onclick="switchView('table')">
                        <i class='bx bx-list-ul me-1'></i> ตาราง
                    </button>
                    <button class="btn" id="btnGridView" onclick="switchView('grid')">
                        <i class='bx bxs-grid-alt me-1'></i> การ์ด
                    </button>
                </div>
            </div>

            <!-- View 1: Table View (Default Sneat Clean Table) -->
            <div id="tableContainer" class="card-body">
                <!-- Desktop Table View (>= 768px: 100% original table) -->
                <div class="table-responsive d-none d-md-block">
                    <table id="documentsTable" class="table table-hover align-middle w-100">
                        <thead>
                            <tr>
                                <th style="width: 50px;">ชนิด</th>
                                <th>ชื่อเอกสาร / หัวข้อ</th>
                                <th>หมวดหมู่</th>
                                <th>รหัสเอกสาร</th>
                                <th style="width: 130px;" class="text-end">ดาวน์โหลด</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($categorizedDocuments)): ?>
                                <?php foreach ($categorizedDocuments as $catGroup): ?>
                                    <?php if (!empty($catGroup['documents'])): ?>
                                        <?php foreach ($catGroup['documents'] as $doc): ?>
                                            <?php $iconInfo = getFileIconInfo($doc['original_name']); ?>
                                            <tr>
                                                <td class="text-center">
                                                    <div class="skj-icon-box <?= $iconInfo['box'] ?> mx-auto" style="width: 38px; height: 38px; font-size: 1.25rem;">
                                                        <i class="<?= $iconInfo['icon'] ?>"></i>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="fw-semibold text-dark mb-0"><?= esc($doc['title']) ?></div>
                                                    <div class="d-flex align-items-center gap-2 mt-1">
                                                        <?php if (!empty($doc['fiscal_year'])): ?>
                                                            <span class="badge bg-label-info rounded-pill" style="font-size: 0.68rem;">
                                                                <i class="bx bx-calendar me-1"></i>ปีงบ <?= esc($doc['fiscal_year']) ?>
                                                            </span>
                                                        <?php endif; ?>
                                                        <small class="text-muted font-monospace" style="font-size: 0.72rem;"><?= esc($doc['original_name']) ?></small>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="badge bg-label-primary rounded-pill"><?= esc($catGroup['category']['name']) ?></span>
                                                </td>
                                                <td>
                                                    <span class="font-monospace text-muted small"><?= esc($doc['official_id'] ?? '-') ?></span>
                                                </td>
                                                <td class="text-end">
                                                    <a href="<?= base_url('download/' . $doc['id']) ?>" class="btn btn-sm btn-primary rounded-pill px-3" target="_blank" rel="noopener noreferrer">
                                                        <i class="bx bxs-download me-1"></i> โหลด
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Mobile Touch Card List (< 768px: Mobile First) -->
                <div class="d-block d-md-none">
                    <!-- Mobile Search Bar -->
                    <div class="skj-mobile-doc-search">
                        <i class="bx bx-search"></i>
                        <input type="text" id="mobileDocSearchInput" class="form-control" placeholder="ค้นหาเอกสาร, ปีงบ หรือรหัส..." onkeyup="filterMobileDocs(this.value)">
                    </div>

                    <div id="mobileDocList">
                        <?php if (!empty($categorizedDocuments)): ?>
                            <?php 
                            $mHasDocs = false;
                            foreach ($categorizedDocuments as $catGroup): 
                                if (!empty($catGroup['documents'])):
                                    foreach ($catGroup['documents'] as $doc):
                                        $mHasDocs = true;
                                        $iconInfo = getFileIconInfo($doc['original_name']);
                                        $ext = strtoupper(pathinfo($doc['original_name'], PATHINFO_EXTENSION));
                            ?>
                                <div class="skj-mobile-doc-card" data-title="<?= esc(strtolower($doc['title'])) ?>" data-code="<?= esc(strtolower($doc['official_id'] ?? '')) ?>" data-cat="<?= esc(strtolower($catGroup['category']['name'])) ?>" data-year="<?= esc($doc['fiscal_year'] ?? '') ?>">
                                    <div class="d-flex align-items-start gap-3 mb-2">
                                        <div class="skj-icon-box <?= $iconInfo['box'] ?> flex-shrink-0" style="width: 40px; height: 40px; font-size: 1.25rem;">
                                            <i class="<?= $iconInfo['icon'] ?>"></i>
                                        </div>
                                        <div class="flex-grow-1 min-w-0">
                                            <div class="doc-title"><?= esc($doc['title']) ?></div>
                                            <small class="text-muted d-block font-monospace text-truncate" style="font-size: 0.72rem;"><?= esc($doc['original_name']) ?></small>
                                        </div>
                                    </div>
                                    <div class="doc-meta">
                                        <span class="badge bg-label-primary rounded-pill"><?= esc($catGroup['category']['name']) ?></span>
                                        <?php if (!empty($doc['fiscal_year'])): ?>
                                            <span class="badge bg-label-info rounded-pill">ปีงบ <?= esc($doc['fiscal_year']) ?></span>
                                        <?php endif; ?>
                                        <span class="badge bg-label-secondary font-monospace"><?= esc($doc['official_id'] ?? $ext) ?></span>
                                    </div>
                                    <a href="<?= base_url('download/' . $doc['id']) ?>" class="btn btn-primary rounded-pill w-100 py-2 d-flex align-items-center justify-content-center gap-1 shadow-sm" target="_blank" rel="noopener noreferrer">
                                        <i class="bx bxs-download"></i>
                                        <span>ดาวน์โหลดเอกสาร</span>
                                    </a>
                                </div>
                            <?php 
                                    endforeach;
                                endif;
                            endforeach; 
                            if (!$mHasDocs):
                            ?>
                                <div class="text-center py-4 text-muted">
                                    <i class="bx bx-file fs-1 text-secondary mb-2"></i>
                                    <p>ยังไม่มีเอกสารในหมวดหมู่นี้</p>
                                </div>
                            <?php endif; ?>
                        <?php else: ?>
                            <div class="text-center py-4 text-muted">
                                <i class="bx bx-file fs-1 text-secondary mb-2"></i>
                                <p>ไม่พบข้อมูลเอกสาร</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- View 2: Grid View Cards -->
            <div id="gridContainer" class="card-body" style="display: none;">
                <div class="row g-3">
                    <?php if (!empty($categorizedDocuments)): ?>
                        <?php 
                        $hasDocs = false;
                        foreach ($categorizedDocuments as $catGroup): 
                            if (!empty($catGroup['documents'])):
                                foreach ($catGroup['documents'] as $doc):
                                    $hasDocs = true;
                                    $iconInfo = getFileIconInfo($doc['original_name']);
                                    $ext = strtoupper(pathinfo($doc['original_name'], PATHINFO_EXTENSION));
                        ?>
                            <div class="col-md-6 col-lg-4">
                                <div class="skj-doc-card">
                                    <div>
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <div class="skj-icon-box <?= $iconInfo['box'] ?>">
                                                <i class="<?= $iconInfo['icon'] ?>"></i>
                                            </div>
                                            <span class="badge bg-label-secondary font-monospace" style="font-size: 0.75rem;">
                                                <?= esc($doc['official_id'] ?? 'FILE') ?>
                                            </span>
                                        </div>
                                        <h6 class="skj-card-title" title="<?= esc($doc['title']) ?>">
                                            <?= esc($doc['title']) ?>
                                        </h6>
                                        <div class="d-flex align-items-center gap-1 mb-3 flex-wrap">
                                            <span class="badge bg-label-primary rounded-pill" style="font-size: 0.7rem;">
                                                <?= esc($catGroup['category']['name']) ?>
                                            </span>
                                            <?php if (!empty($doc['fiscal_year'])): ?>
                                                <span class="badge bg-label-info rounded-pill" style="font-size: 0.7rem;">
                                                    ปีงบ <?= esc($doc['fiscal_year']) ?>
                                                </span>
                                            <?php endif; ?>
                                            <span class="badge bg-label-secondary rounded-pill" style="font-size: 0.7rem;">
                                                <?= $ext ?>
                                            </span>
                                        </div>
                                    </div>
                                    <a href="<?= base_url('download/' . $doc['id']) ?>" class="btn btn-outline-primary btn-sm rounded-pill w-100" target="_blank" rel="noopener noreferrer">
                                        <i class="bx bxs-download me-1"></i> ดาวน์โหลด
                                    </a>
                                </div>
                            </div>
                        <?php 
                                endforeach;
                            endif;
                        endforeach; 
                        if (!$hasDocs):
                        ?>
                            <div class="col-12 py-5 text-center text-muted">
                                <i class='bx bx-folder-open fs-1 mb-2 d-block text-secondary'></i>
                                <p class="mb-0">ยังไม่มีเอกสารในหมวดหมู่นี้</p>
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="col-12 py-5 text-center text-muted">
                            <i class='bx bx-folder-open fs-1 mb-2 d-block text-secondary'></i>
                            <p class="mb-0">ไม่พบข้อมูลเอกสาร</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>
    <!-- /Document List & Grid -->
</div>
<?= $this->endSection() ?>

<?= $this->section('foot_scripts') ?>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script>
    let docTable = null;

    function switchView(mode) {
        if (mode === 'grid') {
            $('#gridContainer').fadeIn(150);
            $('#tableContainer').hide();
            $('#btnGridView').addClass('active');
            $('#btnTableView').removeClass('active');
            localStorage.setItem('skj_doc_view', 'grid');
        } else {
            $('#gridContainer').hide();
            $('#tableContainer').fadeIn(150);
            $('#btnTableView').addClass('active');
            $('#btnGridView').removeClass('active');
            localStorage.setItem('skj_doc_view', 'table');
            
            if (!docTable) {
                initDataTable();
            } else {
                docTable.columns.adjust().draw();
            }
        }
    }

    function initDataTable() {
        docTable = $('#documentsTable').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/th.json'
            },
            responsive: true,
            columnDefs: [
                { orderable: false, targets: [0, 4] }
            ]
        });
    }

    function filterMobileDocs(term) {
        term = term.toLowerCase().trim();
        $('#mobileDocList .skj-mobile-doc-card').each(function() {
            const title = ($(this).data('title') || '').toString();
            const code = ($(this).data('code') || '').toString();
            const cat = ($(this).data('cat') || '').toString();
            const year = ($(this).data('year') || '').toString();
            if (!term || title.indexOf(term) > -1 || code.indexOf(term) > -1 || cat.indexOf(term) > -1 || year.indexOf(term) > -1) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    }

    $(document).ready(function() {
        initDataTable();
        const savedView = localStorage.getItem('skj_doc_view');
        if (savedView === 'grid' || (!savedView && window.innerWidth < 768)) {
            switchView('grid');
        }
    });
</script>
<?= $this->endSection() ?>

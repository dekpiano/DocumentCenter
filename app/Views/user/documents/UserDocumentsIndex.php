<?= $this->extend('user/layout/UserLayout') ?>

<?= $this->section('page_title') ?>หน้าแรก<?= $this->endSection() ?>

<?php
// Helper function to get file icon class based on extension
function getFileIconClass($filename) {
    $ext = pathinfo($filename, PATHINFO_EXTENSION);
    switch (strtolower($ext)) {
        case 'pdf': return 'bx bxs-file-pdf text-danger';
        case 'doc':
        case 'docx': return 'bx bxs-file-doc text-primary';
        case 'xls':
        case 'xlsx': return 'bx bxs-file-excel text-success';
        case 'jpg':
        case 'jpeg':
        case 'png':
        case 'gif': return 'bx bxs-file-image text-info';
        case 'zip':
        case 'rar': return 'bx bxs-file-archive text-warning';
        case 'ppt':
        case 'pptx': return 'bx bxs-file-ppt text-warning';
        default: return 'bx bxs-file text-secondary';
    }
}
?>

<?= $this->section('head_styles') ?>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
<style>
    .document-filename {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        display: inline-block; /* Ensure it takes full width for ellipsis */
        max-width: calc(100% - 40px); /* Adjusted for larger icon */
        vertical-align: middle;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<h4 class="fw-bold py-3 mb-4">
    <span class="text-muted fw-light">เอกสาร /</span> หน้าแรก
</h4>



<div class="row">
    <!-- Filters / Categories Sidebar -->
    <div class="col-lg-3 col-md-4 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class='bx bxs-category-alt me-2'></i>หมวดหมู่เอกสาร</h5>
                <a href="<?= base_url('/') ?>" class="badge bg-label-primary">ทั้งหมด</a>
            </div>
            <div class="accordion" id="categoryAccordion">
                <?php if (!empty($sidebarData)): ?>
                    <?php foreach ($sidebarData as $index => $group): ?>
                        <?php
                        // Check if the active category is in the current workgroup to expand the accordion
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
                                <button class="accordion-button <?= $isExpanded ? '' : 'collapsed' ?>" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapse-<?= $group['workgroup']['id'] ?>" aria-expanded="<?= $isExpanded ? 'true' : 'false' ?>"
                                    aria-controls="collapse-<?= $group['workgroup']['id'] ?>">
                                    <?= esc($group['workgroup']['name']) ?>
                                </button>
                            </h2>
                            <div id="collapse-<?= $group['workgroup']['id'] ?>"
                                class="accordion-collapse collapse <?= $isExpanded ? 'show' : '' ?>"
                                aria-labelledby="heading-<?= $group['workgroup']['id'] ?>">
                                <div class="list-group list-group-flush">
                                    <?php if (!empty($group['categories'])): ?>
                                        <?php foreach ($group['categories'] as $cat): ?>
                                            <a href="<?= base_url('category/' . $cat['slug']) ?>"
                                               class="list-group-item list-group-item-action <?= (isset($activeCategory) && $activeCategory['id'] == $cat['id']) ? 'active' : '' ?>">
                                                <?= esc($cat['name']) ?>
                                            </a>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <span class="list-group-item">ไม่มีประเภทเอกสาร</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <a href="#" class="list-group-item list-group-item-action disabled">ไม่มีหมวดหมู่</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <!-- /Filters / Categories Sidebar -->

    <!-- Document List -->
    <div class="col-lg-9 col-md-8">
        <div class="card mb-4">
            <?php
            $pageTitle = 'เอกสารทั้งหมด';
            $pageIcon = 'bxs-collection'; // Default icon
            if (isset($activeCategory) && $activeCategory) {
                $workgroupName = '';
                // Find the workgroup name for the active category
                foreach ($sidebarData as $group) {
                    if (!empty($group['categories'])) {
                        foreach ($group['categories'] as $cat) {
                            if ($cat['id'] === $activeCategory['id']) {
                                $workgroupName = $group['workgroup']['name'];
                                break 2; // Break both loops
                            }
                        }
                    }
                }
                $pageTitle = esc($workgroupName) . ' / ' . esc($activeCategory['name']);
                $pageIcon = 'bxs-folder-open'; // Icon for category view
            }
            ?>
            <div class="card-header">
                <h5 class="mb-0"><i class='bx <?= $pageIcon ?> me-2'></i><?= $pageTitle ?></h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="documentsTable" class="table table-hover">
                        <thead>
                            <tr>
                                <th style="width: 5%;"></th>
                                <th>หัวข้อ</th>
                                <th>หมวดหมู่</th>
                                <th>รหัสเอกสาร</th>
                                <th style="width: 10%;"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($categorizedDocuments)): ?>
                                <?php foreach ($categorizedDocuments as $catGroup): ?>
                                    <?php if (!empty($catGroup['documents'])): ?>
                                        <?php foreach ($catGroup['documents'] as $doc): ?>
                                            <tr>
                                                <td><i class="<?= getFileIconClass($doc['original_name']) ?> bx-md h3 mb-0"></i></td>
                                                <td><?= esc($doc['title']) ?></td>
                                                <td><span class="badge bg-label-primary"><?= esc($catGroup['category']['name']) ?></span></td>
                                                <td><?= esc($doc['official_id'] ?? '-') ?></td>
                                                <td class="text-end">
                                                    <a href="<?= base_url('download/' . $doc['id']) ?>" class="btn btn-sm btn-primary" target="_blank" rel="noopener noreferrer">
                                                        <i class="bx bxs-download"></i> ดาวน์โหลด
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

                <?php if (isset($pager)): ?>
                    <div class="mt-4"><?= $pager->links() ?></div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <!-- /Document List -->
</div>
<?= $this->endSection() ?>

<?= $this->section('foot_scripts') ?>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(document).ready(function() {
        $('#documentsTable').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/th.json'
            },
            responsive: true,
            columnDefs: [
                { orderable: false, targets: [0, 4] } // Disable sorting on icon and action columns
            ]
        });
    });
</script>
<?= $this->endSection() ?>


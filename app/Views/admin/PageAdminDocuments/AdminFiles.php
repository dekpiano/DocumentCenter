<?= $this->extend('admin/layout/AdminLayout') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>รายการเอกสาร</h4>
    <a href="<?= site_url('admin/upload') ?>" class="btn btn-primary">
        <i class="bx bx-upload me-1"></i> อัปโหลดใหม่
    </a>
</div>

<div class="accordion" id="accordionDocuments">
    <?php if (!empty($grouped_documents)):
        $wg_index = 0;
        foreach($grouped_documents as $work_group => $categories): ?>
        <div class="accordion-item">
            <h2 class="accordion-header" id="heading-<?= $wg_index ?>">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                    data-bs-target="#collapse-<?= $wg_index ?>" aria-expanded="false"
                    aria-controls="collapse-<?= $wg_index ?>">
                    <?= esc($work_group) ?>
                </button>
            </h2>
            <div id="collapse-<?= $wg_index ?>" class="accordion-collapse collapse"
                aria-labelledby="heading-<?= $wg_index ?>">
                <div class="accordion-body">
                    <?php if(!empty($categories)): 
                        foreach($categories as $category => $documents): ?>
                        <h5><?= esc($category) ?></h5>
                        <div class="table-responsive">
                            <table class="table table-sm table-striped admin-table">
                                <thead>
                                    <tr>
                                        <th>หัวข้อ</th>
                                        <th>รหัสเอกสาร</th>
                                        <th>ไฟล์</th>
                                        <th style="width: 120px;">วันที่อัปโหลด</th>
                                        <th style="width: 200px;">การจัดการ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($documents as $doc): ?>
                                    <tr>
                                        <td><?= esc($doc['title']) ?></td>
                                        <td><?= esc($doc['official_id'] ?? '-') ?></td>
                                        <td><?= esc($doc['original_name']) ?></td>
                                        <td><?= date('Y-m-d', strtotime($doc['created_at'])) ?></td>
                                        <td>
                                            <a href="<?= site_url('admin/document/download/' . $doc['id']) ?>" class="me-3 btn btn-xs btn-warning" target="_blank" rel="noopener noreferrer">
                                                <i class="bx bx-download"></i>
                                            </a>
                                            <form method="post" action="<?= site_url('admin/document/delete/' . $doc['id']) ?>"
                                                style="display:inline;">
                                                <?= csrf_field() ?>
                                                <button type="button" class="btn btn-xs btn-danger btn-delete-confirm">
                                                    <i class="bx bx-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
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
    <div class="card">
        <div class="card-body text-center">
            <p>ยังไม่มีเอกสารในระบบ</p>
        </div>
    </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>

<?= $this->section('foot_scripts') ?>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(document).ready(function() {
        // Initialize DataTables for all tables with class 'admin-table'
        $('.admin-table').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/th.json'
            },
            responsive: true,
            columnDefs: [
                { orderable: false, targets: [4] } // Disable sorting on action column
            ]
        });
    });
</script>
<?= $this->endSection() ?>

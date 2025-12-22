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
        foreach($grouped_documents as $work_group => $categories): 
            $first_doc = reset($categories)[0] ?? null;
            $current_wg_id = $first_doc['work_group_id'] ?? null;
            $is_active = ($active_wg_id == $current_wg_id);
        ?>
        <div class="accordion-item">
            <h2 class="accordion-header" id="heading-<?= $wg_index ?>">
                <button class="accordion-button <?= $is_active ? '' : 'collapsed' ?>" type="button" data-bs-toggle="collapse"
                    data-bs-target="#collapse-<?= $wg_index ?>" aria-expanded="<?= $is_active ? 'true' : 'false' ?>"
                    aria-controls="collapse-<?= $wg_index ?>">
                    <?= esc($work_group) ?>
                </button>
            </h2>
            <div id="collapse-<?= $wg_index ?>" class="accordion-collapse collapse <?= $is_active ? 'show' : '' ?>"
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
                                        <td>
                                            <div class="text-truncate" style="max-width: 300px;" title="<?= esc($doc['title']) ?>" data-bs-toggle="tooltip">
                                                <?= esc($doc['title']) ?>
                                            </div>
                                        </td>
                                        <td><?= esc($doc['official_id'] ?? '-') ?></td>
                                        <td><?= esc($doc['original_name']) ?></td>
                                        <td><?= date('Y-m-d', strtotime($doc['created_at'])) ?></td>
                                        <td>
                                            <a href="<?= site_url('admin/document/download/' . $doc['id']) ?>" class="btn btn-warning me-1" target="_blank" rel="noopener noreferrer">
                                                <i class="bx bx-download"></i>
                                            </a>
                                            <a href="<?= site_url('admin/document/edit/' . $doc['id']) ?>" class="btn btn-info me-1">
                                                <i class="bx bx-edit"></i>
                                            </a>
                                            <form method="post" action="<?= site_url('admin/document/delete/' . $doc['id']) ?>"
                                                style="display:inline;">
                                                <?= csrf_field() ?>
                                                <button type="button" class="btn btn-danger btn-delete-confirm">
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
        // Initialize Bootstrap Tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
          return new bootstrap.Tooltip(tooltipTriggerEl)
        })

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

        // Delete Confirmation
        $(document).on('click', '.btn-delete-confirm', function(e) {
            e.preventDefault();
            var form = $(this).closest('form');
            
            Swal.fire({
                title: 'ยืนยันการลบไฟล์?',
                text: "ข้อมูลไฟล์และไฟล์จริงจะถูกลบออกถาวร!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'ใช่, ลบเลย!',
                cancelButtonText: 'ยกเลิก'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>
<?= $this->endSection() ?>

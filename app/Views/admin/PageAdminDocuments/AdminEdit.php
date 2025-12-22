<?= $this->extend('admin/layout/AdminLayout') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">แก้ไขข้อมูลเอกสาร</h4>
                <a href="<?= site_url('admin/documents') ?>" class="btn btn-secondary btn-sm">ย้อนกลับ</a>
            </div>
            <div class="card-body">
                <?php if (session()->getFlashdata('errors')): ?>
                    <div class="alert alert-danger">
                        <?php foreach(session()->getFlashdata('errors') as $e) echo '<div>'.esc($e).'</div>'; ?>
                    </div>
                <?php endif; ?>

                <form id="editForm" action="<?= site_url('admin/document/update/' . $doc['id']) ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    
                    <div class="form-floating mb-3">
                        <input type="text" name="title" id="title" class="form-control" required value="<?= esc(old('title', $doc['title'])) ?>" placeholder="หัวข้อเอกสาร">
                        <label for="title">หัวข้อ</label>
                    </div>

                    <div class="form-floating mb-3">
                        <input type="text" name="official_id" id="official_id" class="form-control" value="<?= esc(old('official_id', $doc['official_id'])) ?>" placeholder="รหัสเอกสาร (Official ID)">
                        <label for="official_id">รหัสเอกสาร (Official ID)</label>
                    </div>

                    <div class="form-floating mb-3">
                        <select id="work_group_select" class="form-select">
                            <option value="">-- เลือกกลุ่มงาน --</option>
                            <?php foreach($work_groups as $wg): ?>
                                <option value="<?= $wg['id'] ?>" <?= ($wg['id'] == $current_work_group_id) ? 'selected' : '' ?>><?= esc($wg['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <label for="work_group_select">กลุ่มงาน</label>
                    </div>

                    <div class="form-floating mb-3">
                        <select name="category_id" id="category_select" class="form-select" required>
                            <option value="">-- กรุณาเลือกกลุ่มงานก่อน --</option>
                        </select>
                        <label for="category_select">ประเภทเอกสาร</label>
                    </div>

                    <div class="mb-3">
                        <label class="form-label d-block text-muted small mb-1">ไฟล์ปัจจุบัน: <?= esc($doc['original_name']) ?></label>
                        <label for="file" class="form-label">เปลี่ยนไฟล์ใหม่ (ละเว้นหากไม่ต้องการเปลี่ยน)</label>
                        <input type="file" name="file" id="file" class="form-control">
                        <div class="form-text">นามสกุลที่อนุญาต: pdf, doc, docx, jpg, png (สูงสุด 5MB)</div>
                    </div>

                    <button type="submit" id="updateButton" class="btn btn-primary w-100">
                        <i class="bx bx-save me-1"></i> บันทึกการเปลี่ยนแปลง
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('foot_scripts') ?>
<script>
$(document).ready(function() {
    var initialCategoryId = "<?= $doc['category_id'] ?>";
    var initialWorkGroupId = "<?= $current_work_group_id ?>";

    function loadCategories(workGroupId, selectedCategoryId = null) {
        var categorySelect = $('#category_select');
        categorySelect.html('<option value="">-- กำลังโหลด --</option>').prop('disabled', true);

        if (workGroupId) {
            $.ajax({
                url: '<?= site_url('admin/document/categories-by-workgroup/') ?>' + workGroupId,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    categorySelect.prop('disabled', false);
                    categorySelect.html('<option value="">-- เลือกประเภทเอกสาร --</option>');
                    if (data && data.length > 0) {
                        $.each(data, function(key, value) {
                            var selected = (selectedCategoryId && value.id == selectedCategoryId) ? 'selected' : '';
                            categorySelect.append('<option value="' + value.id + '" ' + selected + '>' + value.name + '</option>');
                        });
                    } else {
                        categorySelect.html('<option value="">-- ไม่มีประเภทเอกสารในกลุ่มงานนี้ --</option>').prop('disabled', true);
                    }
                },
                error: function() {
                    categorySelect.html('<option value="">-- เกิดข้อผิดพลาด --</option>').prop('disabled', true);
                }
            });
        } else {
            categorySelect.html('<option value="">-- กรุณาเลือกกลุ่มงานก่อน --</option>').prop('disabled', true);
        }
    }

    // Initial load
    if (initialWorkGroupId) {
        loadCategories(initialWorkGroupId, initialCategoryId);
    }

    // On change
    $('#work_group_select').on('change', function() {
        loadCategories($(this).val());
    });

    // Permission Logic for UI
    var userStatus = "<?= esc($user_status, 'js') ?>";
    var userWorkGroupId = "<?= esc($user_work_group_id, 'js') ?>";
    if (userStatus !== 'Super Admin' && userStatus !== 'Admin' && userWorkGroupId) {
        $('#work_group_select').prop('disabled', true);
    }

    // Submit loading
    $('#editForm').on('submit', function() {
        var button = $('#updateButton');
        button.prop('disabled', true);
        button.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> กำลังบันทึก...');
    });
});
</script>
<?= $this->endSection() ?>

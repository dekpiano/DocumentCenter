<?= $this->extend('admin/layout/AdminLayout') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">อัปโหลดเอกสารแบบฟอร์ม</h4>
            </div>
            <div class="card-body">
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <?php foreach($errors as $e) echo '<div>'.esc($e).'</div>'; ?>
                    </div>
                <?php endif; ?>

                <form id="uploadForm" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    
                    <div class="form-floating mb-3">
                        <input type="text" name="title" id="title" class="form-control" required value="<?= esc(set_value('title')) ?>" placeholder="หัวข้อเอกสาร">
                        <label for="title">หัวข้อ</label>
                    </div>

                    <div class="form-floating mb-3">
                        <input type="text" name="official_id" id="official_id" class="form-control" value="<?= esc(set_value('official_id')) ?>" placeholder="รหัสเอกสาร (Official ID)">
                        <label for="official_id">รหัสเอกสาร (Official ID)</label>
                    </div>

                    <div class="form-floating mb-3">
                        <select id="work_group_select" class="form-select">
                            <option value="">-- เลือกกลุ่มงาน --</option>
                            <?php foreach($work_groups as $wg): ?>
                                <option value="<?= $wg['id'] ?>"><?= esc($wg['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <label for="work_group_select">กลุ่มงาน</label>
                    </div>

                    <div class="form-floating mb-3">
                        <select name="category_id" id="category_select" class="form-select" required disabled>
                            <option value="">-- กรุณาเลือกกลุ่มงานก่อน --</option>
                        </select>
                        <label for="category_select">ประเภทเอกสาร</label>
                    </div>

                    <div class="mb-3">
                        <label for="file" class="form-label">ไฟล์ (pdf, doc, docx, jpg, png)</label>
                        <input type="file" name="file" id="file" class="form-control" required>
                    </div>

                    <button type="submit" id="uploadButton" class="btn btn-primary">อัปโหลด</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('foot_scripts') ?>
<script>
$(document).ready(function() {
    // Logic for dependent dropdowns
    $('#work_group_select').on('change', function() {
        var workGroupId = $(this).val();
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
                            categorySelect.append($('<option>', {
                                value: value.id,
                                text: value.name
                            }));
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
    });

    // --- Permissions UI Logic ---
    var userStatus = "<?= esc($user_status, 'js') ?>";
    var userWorkGroupId = "<?= esc($user_work_group_id, 'js') ?>";
    var workGroupSelect = $('#work_group_select');

    // Pre-select work group if the user belongs to one
    if (userWorkGroupId) {
        workGroupSelect.val(userWorkGroupId).trigger('change');

        // Disable the work group dropdown only for non-SuperAdmins AND non-Admins
        if (userStatus !== 'Super Admin' && userStatus !== 'Admin') {
            workGroupSelect.prop('disabled', true);
        }
    } else {
        // User does not have a work group ID. Manual selection required.
    }
    // --- End Permissions UI Logic ---

    // Logic for loading indicator on submit
    $('#uploadForm').on('submit', function() {
        var button = $('#uploadButton');
        
        // Basic validation check: ensure a file is selected.
        if ($('#file')[0].files.length === 0) {
            // The 'required' attribute should prevent this, but it's a good fallback.
            return; 
        }

        button.prop('disabled', true);
        button.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> กำลังอัปโหลด...');
    });
});
</script>
<?= $this->endSection() ?>

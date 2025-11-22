<?= $this->extend('admin/layout/AdminLayout') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4><?= isset($category['id']) ? 'แก้ไข' : 'เพิ่ม' ?>ประเภทเอกสาร</h4>
    <a href="<?= site_url('admin/categories') ?>" class="btn btn-secondary">
        <i class="bx bx-arrow-back me-1"></i> กลับ
    </a>
</div>

<?php if (session()->getFlashdata('errors')): ?>
    <div class="alert alert-danger">
        <?php foreach (session()->getFlashdata('errors') as $error): ?>
            <div><?= esc($error) ?></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card">
            <div class="card-body">
                <form method="post" action="<?= site_url('admin/categories/' . (isset($category['id']) ? 'update/' . $category['id'] : 'store')) ?>">
                    <?= csrf_field() ?>
                    
                    <div class="form-floating mb-3">
                        <select name="work_group_id" id="work_group_id" class="form-select" required>
                            <option value="">-- เลือกกลุ่มงาน --</option>
                            <?php foreach($work_groups as $wg): ?>
                                <option value="<?= $wg['id'] ?>"
                                    <?= (isset($category['work_group_id']) && $category['work_group_id'] == $wg['id']) ? 'selected' : '' ?>>
                                    <?= esc($wg['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <label for="work_group_id">กลุ่มงาน</label>
                    </div>

                    <div class="form-floating mb-3">
                        <input type="text" name="name" id="name" class="form-control" required
                               value="<?= esc(set_value('name', $category['name'] ?? '')) ?>" placeholder="ชื่อประเภทเอกสาร">
                        <label for="name">ชื่อประเภทเอกสาร</label>
                    </div>

                    <div class="form-floating mb-3">
                        <input type="text" name="slug" id="slug" class="form-control"
                               value="<?= esc(set_value('slug', $category['slug'] ?? '')) ?>" placeholder="Slug (สำหรับ URL)">
                        <label for="slug">Slug (สำหรับ URL, ภาษาอังกฤษเท่านั้น)</label>
                        <small class="text-muted">เว้นว่างไว้จะสร้างให้อัตโนมัติจากชื่อ</small>
                    </div>

                    <button type="submit" class="btn btn-primary">บันทึก</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('foot_scripts') ?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const nameInput = document.getElementById('name');
        const slugInput = document.getElementById('slug');

        nameInput.addEventListener('input', function () {
            if (!slugInput.value) { // Only auto-generate if slug is empty
                slugInput.value = generateSlug(nameInput.value);
            }
        });

        function generateSlug(text) {
            return text.toString().normalize('NFD').replace(/[\u0300-\u036f]/g, '') // Remove diacritics
                .toLowerCase()
                .trim()
                .replace(/\s+/g, '-')           // Replace spaces with -
                .replace(/[^\w-]+/g, '')       // Remove all non-word chars
                .replace(/--+/g, '-');          // Replace multiple - with single -
        }
    });
</script>
<?= $this->endSection() ?>
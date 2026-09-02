<?= $this->extend('admin/layout/AdminLayout') ?>

<?= $this->section('page_title') ?><?= isset($category['id']) ? 'แก้ไข' : 'เพิ่ม' ?>ประเภทเอกสาร<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Page Header -->
<div class="admin-page-header">
  <div>
    <h1 class="admin-page-title">
      <i class="bx <?= isset($category['id']) ? 'bx-edit' : 'bx-plus-circle' ?>"></i>
      <span><?= isset($category['id']) ? 'แก้ไข' : 'เพิ่ม' ?>ประเภทเอกสาร</span>
    </h1>
    <p class="admin-page-subtitle">กำหนดรายละเอียดและกลุ่มงานที่สังกัดของประเภทเอกสาร</p>
  </div>
  <div>
    <a href="<?= site_url('admin/categories') ?>" class="btn btn-skj-secondary">
      <i class="bx bx-arrow-back"></i>
      <span>กลับหน้ารายการ</span>
    </a>
  </div>
</div>

<div class="row justify-content-center">
  <div class="col-lg-8">
    
    <div class="admin-card">
      <div class="admin-card-header d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-2">
          <span class="badge bg-label-primary p-2 rounded-circle">
            <i class="bx bx-category font-size-18"></i>
          </span>
          <h5 class="mb-0 fw-bold text-dark"><?= isset($category['id']) ? 'แก้ไขประเภทเอกสาร' : 'สร้างประเภทเอกสารใหม่' ?></h5>
        </div>
      </div>

      <div class="admin-card-body p-4">
        
        <?php if (session()->getFlashdata('errors')): ?>
          <div class="alert alert-danger d-flex align-items-start gap-2 mb-4" role="alert">
            <i class="bx bx-error-circle font-size-20 flex-shrink-0 mt-1"></i>
            <div>
              <div class="fw-bold mb-1">เกิดข้อผิดพลาดในการตรวจสอบข้อมูล:</div>
              <ul class="mb-0 ps-3">
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                  <li><?= esc($error) ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
          </div>
        <?php endif; ?>

        <form method="post" action="<?= site_url('admin/categories/' . (isset($category['id']) ? 'update/' . $category['id'] : 'store')) ?>">
          <?= csrf_field() ?>

          <div class="mb-3">
            <label for="work_group_id" class="form-label fw-semibold text-dark">
              กลุ่มงานที่สังกัด <span class="text-danger">*</span>
            </label>
            <div class="input-group">
              <span class="input-group-text bg-light border-end-0"><i class="bx bx-buildings"></i></span>
              <select name="work_group_id" id="work_group_id" class="form-select border-start-0" required>
                <option value="">-- เลือกกลุ่มงาน --</option>
                <?php foreach ($work_groups as $wg): ?>
                  <option value="<?= $wg['id'] ?>"
                    <?= (isset($category['work_group_id']) && $category['work_group_id'] == $wg['id']) ? 'selected' : (set_value('work_group_id') == $wg['id'] ? 'selected' : '') ?>>
                    <?= esc($wg['name']) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>

          <div class="mb-3">
            <label for="name" class="form-label fw-semibold text-dark">
              ชื่อประเภทเอกสาร <span class="text-danger">*</span>
            </label>
            <div class="input-group">
              <span class="input-group-text bg-light border-end-0"><i class="bx bx-bookmark"></i></span>
              <input type="text" name="name" id="name" class="form-control border-start-0" required
                     value="<?= esc(set_value('name', $category['name'] ?? '')) ?>" 
                     placeholder="เช่น แบบฟอร์มการลา, คำสั่งโรงเรียน, เอกสารวิชาการ" />
            </div>
          </div>

          <div class="mb-4">
            <label for="slug" class="form-label fw-semibold text-dark">
              Slug (URL Alias) <span class="text-muted small fw-normal">(ภาษาอังกฤษและตัวเลข)</span>
            </label>
            <div class="input-group">
              <span class="input-group-text bg-light border-end-0"><i class="bx bx-link"></i></span>
              <input type="text" name="slug" id="slug" class="form-control border-start-0 font-monospace"
                     value="<?= esc(set_value('slug', $category['slug'] ?? '')) ?>" 
                     placeholder="เช่น leave-forms, school-orders" />
            </div>
            <div class="form-text">จะถูกสร้างให้อัตโนมัติจากชื่อประเภทเอกสาร หรือสามารถกำหนดเองได้</div>
          </div>

          <div class="d-flex justify-content-end gap-2 pt-3 border-top">
            <a href="<?= site_url('admin/categories') ?>" class="btn btn-skj-secondary">
              ยกเลิก
            </a>
            <button type="submit" class="btn btn-skj-primary px-4">
              <i class="bx bx-save"></i>
              <span>บันทึกข้อมูล</span>
            </button>
          </div>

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
      if (!slugInput.value) {
        slugInput.value = generateSlug(nameInput.value);
      }
    });

    function generateSlug(text) {
      return text.toString().normalize('NFD').replace(/[\u0300-\u036f]/g, '')
        .toLowerCase()
        .trim()
        .replace(/\s+/g, '-')
        .replace(/[^\w-]+/g, '')
        .replace(/--+/g, '-');
    }
  });
</script>
<?= $this->endSection() ?>
<?= $this->extend('admin/layout/AdminLayout') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>จัดการประเภทเอกสาร</h4>
    <a href="<?= site_url('admin/categories/create') ?>" class="btn btn-primary">
        <i class="bx bxs-plus-circle me-1"></i> เพิ่มประเภทเอกสารใหม่
    </a>
</div>

<div class="accordion" id="accordionCategories">
    <?php if (!empty($grouped_categories)):
        $wg_index = 0;
        foreach($grouped_categories as $work_group => $categories): ?>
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
                    <?php if(!empty($categories)): ?>
                        <div class="table-responsive">
                            <table class="table table-sm table-striped">
                                <thead>
                                    <tr>
                                        <th>ชื่อประเภท</th>
                                        <th>Slug</th>
                                        <th style="width: 150px;">การจัดการ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($categories as $cat): ?>
                                    <tr>
                                        <td><?= esc($cat['name']) ?></td>
                                        <td><?= esc($cat['slug']) ?></td>
                                        <td>
                                            <a href="<?= site_url('admin/categories/edit/' . $cat['id']) ?>" class="btn btn-sm btn-warning">
                                                <i class="bx bxs-edit"></i>
                                            </a>
                                            <form method="post" action="<?= site_url('admin/categories/delete/' . $cat['id']) ?>"
                                                style="display:inline;" onsubmit="return confirm('ต้องการลบประเภทเอกสารนี้ใช่หรือไม่?');">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="bx bxs-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php else: ?>
                        <p>ไม่มีประเภทเอกสารในกลุ่มงานนี้</p>
                        <?php endif; ?>
                </div>
            </div>
        </div>
        <?php
        $wg_index++;
        endforeach;
    else: ?>
    <div class="card">
        <div class="card-body text-center">
            <p>ยังไม่มีประเภทเอกสารในระบบ</p>
            <a href="<?= site_url('admin/categories/create') ?>" class="btn btn-primary mt-2">
                <i class="bx bxs-plus-circle me-1"></i> เพิ่มประเภทเอกสารใหม่
            </a>
        </div>
    </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>

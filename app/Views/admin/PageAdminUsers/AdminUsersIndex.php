<?= $this->extend('admin/layout/AdminLayout') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>จัดการสิทธิ์ผู้ใช้งาน</h4>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal">
        <i class="bx bx-user-plus me-1"></i> เพิ่มผู้ใช้งาน
    </button>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover admin-table">
                <thead>
                    <tr>
                        <th>รูปโปรไฟล์</th>
                        <th>ชื่อ-นามสกุล</th>
                        <th>ชื่อผู้ใช้</th>
                        <th>สถานะ (Role)</th>
                        <th>จัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($users)): ?>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td>
                                    <div class="avatar avatar-xs">
                                        <img src="<?= !empty($user['pers_img']) ? 'https://personnel.skj.ac.th/uploads/admin/Personnal/' . $user['pers_img'] : base_url('sneat-assets/img/avatars/1.png') ?>" alt class="rounded-circle">
                                    </div>
                                </td>
                                <td><?= esc($user['pers_firstname'] . ' ' . $user['pers_lastname']) ?></td>
                                <td><?= esc($user['pers_username']) ?></td>
                                <td>
                                    <?php 
                                        $roleClass = 'bg-label-secondary';
                                        if ($user['admin_rloes_status'] === 'Super Admin') $roleClass = 'bg-label-danger';
                                        elseif ($user['admin_rloes_status'] === 'Admin') $roleClass = 'bg-label-primary';
                                        elseif ($user['admin_rloes_status'] === 'Executive') $roleClass = 'bg-label-warning';
                                    ?>
                                    <span class="badge <?= $roleClass ?>"><?= esc($user['admin_rloes_status']) ?></span>
                                </td>
                                <td>
                                    <form method="post" action="<?= site_url('admin/users/delete/' . $user['admin_rloes_id']) ?>" style="display:inline;">
                                        <?= csrf_field() ?>
                                        <button type="button" class="btn btn-xs btn-danger btn-delete-confirm">
                                            <i class="bx bx-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="<?= site_url('admin/users/add') ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel1">เพิ่มสิทธิ์ผู้ใช้งาน</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col mb-3">
                            <label for="userSearch" class="form-label">ค้นหาบุคลากร</label>
                            <select id="userSearch" name="user_id" class="form-select" required style="width: 100%;">
                                <option value="">พิมพ์เพื่อค้นหา...</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col mb-3">
                            <label for="roleSelect" class="form-label">สิทธิ์การใช้งาน</label>
                            <select id="roleSelect" name="role" class="form-select" required>
                                <option value="Executive">Executive (ผู้บริหาร)</option>
                                <option value="Admin">Admin (ผู้ดูแลระบบ)</option>
                                <option value="Super Admin">Super Admin (ผู้ดูแลระบบสูงสุด)</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">ยกเลิก</button>
                    <button type="submit" class="btn btn-primary">บันทึก</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('foot_scripts') ?>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

<!-- Select2 for user search -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(document).ready(function() {
        $('.admin-table').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/th.json'
            },
            responsive: true,
            columnDefs: [
                { orderable: false, targets: [0, 4] }
            ]
        });

        // Initialize Select2
        $('#userSearch').select2({
            theme: 'bootstrap-5',
            dropdownParent: $('#addUserModal'),
            ajax: {
                url: '<?= site_url('admin/users/search') ?>',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        term: params.term // search term
                    };
                },
                processResults: function (data) {
                    return {
                        results: data
                    };
                },
                cache: true
            },
            placeholder: 'พิมพ์ชื่อ หรือ username เพื่อค้นหา...',
            minimumInputLength: 2,
            templateResult: formatUser,
            templateSelection: formatUserSelection
        });

        function formatUser (user) {
            if (!user.id) {
                return user.text;
            }
            var $user = $(
                '<span><img src="' + user.img + '" class="img-flag rounded-circle me-2" style="width: 20px; height: 20px;" /> ' + user.text + '</span>'
            );
            return $user;
        }

        function formatUserSelection (user) {
            if (!user.id) {
                return user.text;
            }
            return user.text;
        }
    });
</script>
<?= $this->endSection() ?>

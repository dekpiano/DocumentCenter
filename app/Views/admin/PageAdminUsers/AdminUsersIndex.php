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
                        <th>กลุ่มงาน</th>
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
                                <td><?= esc($user['work_group_name'] ?? '-') ?></td>
                                <td>
                                    <button type="button" class="btn btn-xs btn-info btn-edit-user"
                                        data-bs-toggle="modal" data-bs-target="#editUserModal"
                                        data-id="<?= esc($user['admin_rloes_id']) ?>">
                                        <i class="bx bx-edit"></i>
                                    </button>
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
            <form action="<?= site_url('admin/users/save') ?>" method="post">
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
                    <div class="row g-2">
                        <div class="col-md-6 mb-3">
                            <label for="roleSelect" class="form-label">สิทธิ์การใช้งาน</label>
                            <select id="roleSelect" name="role" class="form-select" required>
                                <option value="Executive">Executive (ผู้บริหาร)</option>
                                <option value="Admin">Admin (ผู้ดูแลระบบ)</option>
                                <option value="Super Admin">Super Admin (ผู้ดูแลระบบสูงสุด)</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="workGroupSelect" class="form-label">กลุ่มงาน (ถ้ามี)</label>
                            <select id="workGroupSelect" name="work_group_id" class="form-select">
                                <option value="">-- ไม่กำหนดกลุ่มงาน --</option>
                                <?php if (!empty($work_groups)): ?>
                                    <?php foreach ($work_groups as $wg): ?>
                                        <option value="<?= $wg['id'] ?>"><?= esc($wg['name']) ?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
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

<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="<?= site_url('admin/users/save') ?>" method="post" id="editUserForm">
                <?= csrf_field() ?>
                <input type="hidden" name="admin_rloes_id" id="edit_admin_rloes_id">
                <input type="hidden" name="user_id" id="edit_user_id">
                <div class="modal-header">
                    <h5 class="modal-title" id="editUserModalLabel">แก้ไขสิทธิ์ผู้ใช้งาน</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col mb-3">
                            <label for="edit_pers_name" class="form-label">บุคลากร</label>
                            <input type="text" id="edit_pers_name" class="form-control" disabled>
                        </div>
                    </div>
                    <div class="row g-2">
                        <div class="col-md-6 mb-3">
                            <label for="edit_roleSelect" class="form-label">สิทธิ์การใช้งาน</label>
                            <select id="edit_roleSelect" name="role" class="form-select" required>
                                <option value="Executive">Executive (ผู้บริหาร)</option>
                                <option value="Admin">Admin (ผู้ดูแลระบบ)</option>
                                <option value="Super Admin">Super Admin (ผู้ดูแลระบบสูงสุด)</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_workGroupSelect" class="form-label">กลุ่มงาน (ถ้ามี)</label>
                            <select id="edit_workGroupSelect" name="work_group_id" class="form-select">
                                <option value="">-- ไม่กำหนดกลุ่มงาน --</option>
                                <?php if (!empty($work_groups)): ?>
                                    <?php foreach ($work_groups as $wg): ?>
                                        <option value="<?= $wg['id'] ?>"><?= esc($wg['name']) ?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">ยกเลิก</button>
                    <button type="submit" class="btn btn-primary">บันทึกการแก้ไข</button>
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
                { orderable: false, targets: [0, 5] } // Adjust target for new column
            ]
        });

        // Initialize Select2 for Add User Modal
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

        // Select2 for Edit User Modal (No AJAX, just display name)
        $('#edit_user_id_display').select2({ // This will be the hidden field that gets populated
            theme: 'bootstrap-5',
            dropdownParent: $('#editUserModal'),
            minimumInputLength: 0, // Allow display of pre-selected value
            templateResult: formatUser,
            templateSelection: formatUserSelection
        });

        // Function to format user for Select2
        function formatUser (user) {
            if (!user.id) {
                return user.text;
            }
            // For results, user.img might be null, provide default
            var userImg = user.img ? user.img : '<?= base_url('sneat-assets/img/avatars/1.png') ?>';
            var $user = $(
                '<span><img src="' + userImg + '" class="img-flag rounded-circle me-2" style="width: 20px; height: 20px;" /> ' + user.text + '</span>'
            );
            return $user;
        }

        // Function to format selected user for Select2
        function formatUserSelection (user) {
            return user.text;
        }


        // Handle Edit button click
        $(document).on('click', '.btn-edit-user', function() {
            var adminRloesId = $(this).data('id');
            
            // Clear previous errors/loading states
            $('#editUserModal').find('.modal-title').text('แก้ไขสิทธิ์ผู้ใช้งาน');
            $('#editUserModal').find('button[type="submit"]').prop('disabled', false).text('บันทึกการแก้ไข');

            $.ajax({
                url: '<?= site_url('admin/users/edit/') ?>' + adminRloesId,
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        var roleData = response.data;
                        
                        // Populate hidden ID for update
                        $('#edit_admin_rloes_id').val(roleData.admin_rloes_id);
                        $('#edit_user_id').val(roleData.admin_rloes_userid); // Set actual user_id for submission

                        // Set Role and Work Group dropdowns
                        $('#edit_roleSelect').val(roleData.admin_rloes_status);
                        $('#edit_workGroupSelect').val(roleData.work_group_id || ''); // Use '' for null/empty
 
                        // Fetch personnel details for display in disabled input
                        $.ajax({
                            url: '<?= site_url('admin/users/search') ?>',
                            type: 'GET',
                            dataType: 'json',
                            data: { term: roleData.admin_rloes_userid }, // Search by user ID
                            success: function(searchResponse) {
                               
                                
                                if (searchResponse && searchResponse.length > 0) {
                                    var user = searchResponse[0]; // Assuming first result is the user
                                    $('#edit_pers_name').val(user.text); // Display user's name
                                } else {
                                    $('#edit_pers_name').val('ไม่พบข้อมูลบุคลากร');
                                }
                            },
                            error: function(jqXHR, textStatus, errorThrown) {
                                 console.error('AJAX Error:', textStatus, errorThrown, jqXHR.responseJSON);
                                $('#edit_pers_name').val('เกิดข้อผิดพลาดในการดึงข้อมูลบุคลากร');
                            }
                        });
                    } else {
                        alert(response.message);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    console.error('AJAX Error:', textStatus, errorThrown, jqXHR.responseJSON);
                }
            });
        });

        // Handle delete confirmation
        $(document).on('click', '.btn-delete-confirm', function(e) {
            e.preventDefault();
            var form = $(this).closest('form');
            Swal.fire({
                title: 'คุณแน่ใจหรือไม่?',
                text: "คุณต้องการลบข้อมูลนี้หรือไม่?",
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
            })
        });

    });
</script>
<?= $this->endSection() ?>

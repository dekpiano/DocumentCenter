<?= $this->extend('admin/layout/AdminLayout') ?>

<?= $this->section('page_title') ?>กำหนดสิทธิ์ผู้ใช้งาน<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php
  // Calculate role metrics
  $countSuper = 0;
  $countAdmin = 0;
  $countExec  = 0;
  $totalUsers = !empty($users) ? count($users) : 0;

  if (!empty($users)) {
      foreach ($users as $u) {
          $st = $u['admin_rloes_status'] ?? '';
          if ($st === 'Super Admin') $countSuper++;
          elseif ($st === 'Admin') $countAdmin++;
          elseif ($st === 'Executive') $countExec++;
      }
  }
?>

<!-- Page Header -->
<div class="admin-page-header">
  <div>
    <h1 class="admin-page-title">
      <i class="bx bx-user-check"></i>
      <span>กำหนดสิทธิ์ผู้ใช้งาน (User Roles)</span>
    </h1>
    <p class="admin-page-subtitle">จัดการสิทธิ์การเข้าถึงระบบและควบคุมการเข้าถึงข้อมูลตามกลุ่มงาน</p>
  </div>
  <div>
    <button type="button" class="btn btn-skj-primary" data-bs-toggle="modal" data-bs-target="#addUserModal">
      <i class="bx bx-user-plus font-size-18"></i>
      <span>เพิ่มสิทธิ์ผู้ใช้งานใหม่</span>
    </button>
  </div>
</div>

<!-- Role Stats Row -->
<div class="row g-3 mb-4">
  <div class="col-6 col-lg-3">
    <div class="admin-stat-card">
      <div>
        <div class="admin-stat-value"><?= number_format($totalUsers) ?></div>
        <div class="admin-stat-label">ผู้มีสิทธิ์ทั้งหมด</div>
      </div>
      <div class="admin-stat-icon emerald">
        <i class="bx bxs-user-detail"></i>
      </div>
    </div>
  </div>

  <div class="col-6 col-lg-3">
    <div class="admin-stat-card">
      <div>
        <div class="admin-stat-value text-danger"><?= number_format($countSuper) ?></div>
        <div class="admin-stat-label">Super Admin</div>
      </div>
      <div class="admin-stat-icon" style="background: var(--skj-gradient-rose);">
        <i class="bx bxs-shield-alt-2"></i>
      </div>
    </div>
  </div>

  <div class="col-6 col-lg-3">
    <div class="admin-stat-card">
      <div>
        <div class="admin-stat-value text-primary"><?= number_format($countAdmin) ?></div>
        <div class="admin-stat-label">Admin</div>
      </div>
      <div class="admin-stat-icon blue">
        <i class="bx bxs-user-check"></i>
      </div>
    </div>
  </div>

  <div class="col-6 col-lg-3">
    <div class="admin-stat-card">
      <div>
        <div class="admin-stat-value text-warning"><?= number_format($countExec) ?></div>
        <div class="admin-stat-label">Executive (ผู้บริหาร)</div>
      </div>
      <div class="admin-stat-icon amber">
        <i class="bx bxs-badge-check"></i>
      </div>
    </div>
  </div>
</div>

<!-- Users Table Card -->
<div class="admin-card">
  <div class="admin-card-header d-flex align-items-center justify-content-between">
    <div class="d-flex align-items-center gap-2">
      <span class="badge bg-label-primary p-2 rounded-circle">
        <i class="bx bx-group font-size-18"></i>
      </span>
      <h5 class="mb-0 fw-bold text-dark">รายชื่อผู้มีสิทธิ์ใช้งานระบบ</h5>
    </div>
    <span class="badge bg-label-secondary font-monospace"><?= $totalUsers ?> บัญชี</span>
  </div>

  <div class="admin-card-body p-0">
    <!-- Desktop Table View (>= 768px) -->
    <div class="admin-table-wrapper border-0 d-none d-md-block">
      <table class="table admin-table mb-0">
        <thead>
          <tr>
            <th style="width: 70px;">โปรไฟล์</th>
            <th style="min-width: 200px;">ชื่อ-นามสกุล</th>
            <th style="min-width: 180px;">ชื่อผู้ใช้ / อีเมล</th>
            <th style="min-width: 140px;">สิทธิ์การใช้งาน (Role)</th>
            <th style="min-width: 180px;">กลุ่มงานที่สังกัด</th>
            <th style="width: 120px; text-align: center;">จัดการ</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($users)): ?>
            <?php foreach ($users as $user): ?>
              <tr>
                <td>
                  <img src="<?= !empty($user['pers_img']) ? (str_starts_with($user['pers_img'], 'http') ? $user['pers_img'] : 'https://personnel.skj.ac.th/uploads/admin/Personnal/' . $user['pers_img']) : base_url('sneat-assets/img/avatars/1.png') ?>" 
                       alt="Avatar" 
                       class="admin-user-avatar" 
                       style="width: 36px; height: 36px;" />
                </td>
                <td>
                  <div class="fw-semibold text-dark">
                    <?= esc($user['pers_firstname'] . ' ' . $user['pers_lastname']) ?>
                  </div>
                </td>
                <td>
                  <div class="text-muted small">
                    <i class="bx bx-envelope me-1"></i><?= esc($user['pers_username']) ?>
                  </div>
                </td>
                <td>
                  <?php 
                    $roleClass = 'badge-role-admin';
                    if ($user['admin_rloes_status'] === 'Super Admin') $roleClass = 'badge-role-super';
                    elseif ($user['admin_rloes_status'] === 'Executive') $roleClass = 'badge-role-exec';
                  ?>
                  <span class="badge <?= $roleClass ?>">
                    <?= esc($user['admin_rloes_status']) ?>
                  </span>
                </td>
                <td>
                  <?php if (!empty($user['work_group_name'])): ?>
                    <span class="badge bg-label-info">
                      <i class="bx bxs-buildings me-1"></i><?= esc($user['work_group_name']) ?>
                    </span>
                  <?php else: ?>
                    <span class="text-muted small">ทุกกลุ่มงาน (Global)</span>
                  <?php endif; ?>
                </td>
                <td>
                  <div class="btn-action-group justify-content-center">
                    <button type="button" 
                            class="btn-action-icon btn-action-edit btn-edit-user" 
                            data-bs-toggle="modal" 
                            data-bs-target="#editUserModal" 
                            data-id="<?= esc($user['admin_rloes_id']) ?>"
                            title="แก้ไขสิทธิ์" 
                            data-bs-toggle="tooltip">
                      <i class="bx bx-edit"></i>
                    </button>
                    <form method="post" action="<?= site_url('admin/users/delete/' . $user['admin_rloes_id']) ?>" style="display: inline;">
                      <?= csrf_field() ?>
                      <button type="button" 
                              class="btn-action-icon btn-action-delete btn-delete-confirm" 
                              title="ลบสิทธิ์" 
                              data-title="<?= esc($user['pers_firstname'] . ' ' . $user['pers_lastname']) ?>"
                              data-bs-toggle="tooltip">
                        <i class="bx bx-trash"></i>
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="6" class="text-center py-4 text-muted">
                ยังไม่มีการกำหนดสิทธิ์ผู้ใช้งานในระบบ
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <!-- Mobile Card View (< 768px) -->
    <div class="p-3 d-block d-md-none">
      <?php if (!empty($users)): ?>
        <?php foreach ($users as $user): 
          $roleClass = 'badge-role-admin';
          if ($user['admin_rloes_status'] === 'Super Admin') $roleClass = 'badge-role-super';
          elseif ($user['admin_rloes_status'] === 'Executive') $roleClass = 'badge-role-exec';
        ?>
          <div class="doc-mobile-card">
            <div class="d-flex align-items-center gap-3 mb-2">
              <img src="<?= !empty($user['pers_img']) ? (str_starts_with($user['pers_img'], 'http') ? $user['pers_img'] : 'https://personnel.skj.ac.th/uploads/admin/Personnal/' . $user['pers_img']) : base_url('sneat-assets/img/avatars/1.png') ?>" 
                   alt="Avatar" 
                   class="admin-user-avatar flex-shrink-0" 
                   style="width: 44px; height: 44px;" />
              <div class="flex-grow-1 min-w-0">
                <div class="fw-bold text-dark text-truncate">
                  <?= esc($user['pers_firstname'] . ' ' . $user['pers_lastname']) ?>
                </div>
                <div class="text-muted small text-truncate">
                  <?= esc($user['pers_username']) ?>
                </div>
              </div>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
              <span class="badge <?= $roleClass ?>">
                <?= esc($user['admin_rloes_status']) ?>
              </span>
              <?php if (!empty($user['work_group_name'])): ?>
                <span class="badge bg-label-info">
                  <i class="bx bxs-buildings me-1"></i><?= esc($user['work_group_name']) ?>
                </span>
              <?php endif; ?>
            </div>

            <div class="doc-mobile-actions">
              <button type="button" 
                      class="doc-mobile-btn doc-mobile-btn-edit btn-edit-user" 
                      data-bs-toggle="modal" 
                      data-bs-target="#editUserModal" 
                      data-id="<?= esc($user['admin_rloes_id']) ?>">
                <i class="bx bx-edit"></i> แก้ไขสิทธิ์
              </button>
              <form method="post" action="<?= site_url('admin/users/delete/' . $user['admin_rloes_id']) ?>" style="flex: 1; display: inline-flex;">
                <?= csrf_field() ?>
                <button type="button" 
                        class="doc-mobile-btn doc-mobile-btn-delete w-100 btn-delete-confirm" 
                        data-title="<?= esc($user['pers_firstname'] . ' ' . $user['pers_lastname']) ?>">
                  <i class="bx bx-trash"></i> ลบสิทธิ์
                </button>
              </form>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p class="text-center text-muted py-3 mb-0">ยังไม่มีการกำหนดสิทธิ์ผู้ใช้งานในระบบ</p>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- Add User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content admin-card">
      <form action="<?= site_url('admin/users/save') ?>" method="post">
        <?= csrf_field() ?>
        
        <div class="modal-header border-bottom">
          <div class="d-flex align-items-center gap-2">
            <span class="badge bg-label-primary p-2 rounded-circle">
              <i class="bx bx-user-plus font-size-18"></i>
            </span>
            <h5 class="modal-title fw-bold text-dark mb-0">เพิ่มสิทธิ์ผู้ใช้งาน</h5>
          </div>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body p-4">
          
          <div class="mb-3">
            <label for="userSearch" class="form-label fw-semibold text-dark">
              ค้นหาบุคลากร <span class="text-danger">*</span>
            </label>
            <select id="userSearch" name="user_id" class="form-select" required style="width: 100%;">
              <option value="">พิมพ์ชื่อ หรือ username เพื่อค้นหา...</option>
            </select>
            <div class="form-text">ค้นหาข้อมูลจากฐานข้อมูลบุคลากรของโรงเรียน</div>
          </div>

          <div class="row g-3">
            <div class="col-md-6">
              <label for="roleSelect" class="form-label fw-semibold text-dark">
                ระดับสิทธิ์การใช้งาน <span class="text-danger">*</span>
              </label>
              <select id="roleSelect" name="role" class="form-select" required>
                <option value="Admin">Admin (ผู้ดูแลระบบ)</option>
                <option value="Executive">Executive (ผู้บริหาร)</option>
                <option value="Super Admin">Super Admin (ผู้ดูแลระบบสูงสุด)</option>
              </select>
            </div>

            <div class="col-md-6">
              <label for="workGroupSelect" class="form-label fw-semibold text-dark">
                กลุ่มงานที่ดูแล
              </label>
              <select id="workGroupSelect" name="work_group_id" class="form-select">
                <option value="">-- ทุกกลุ่มงาน (Global) --</option>
                <?php if (!empty($work_groups)): ?>
                  <?php foreach ($work_groups as $wg): ?>
                    <option value="<?= $wg['id'] ?>"><?= esc($wg['name']) ?></option>
                  <?php endforeach; ?>
                <?php endif; ?>
              </select>
            </div>
          </div>

        </div>

        <div class="modal-footer border-top">
          <button type="button" class="btn btn-skj-secondary" data-bs-dismiss="modal">ยกเลิก</button>
          <button type="submit" class="btn btn-skj-primary px-4">
            <i class="bx bx-check me-1"></i> บันทึกสิทธิ์
          </button>
        </div>

      </form>
    </div>
  </div>
</div>

<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content admin-card">
      <form action="<?= site_url('admin/users/save') ?>" method="post" id="editUserForm">
        <?= csrf_field() ?>
        <input type="hidden" name="admin_rloes_id" id="edit_admin_rloes_id">
        <input type="hidden" name="user_id" id="edit_user_id">
        
        <div class="modal-header border-bottom">
          <div class="d-flex align-items-center gap-2">
            <span class="badge bg-label-warning p-2 rounded-circle">
              <i class="bx bx-edit font-size-18"></i>
            </span>
            <h5 class="modal-title fw-bold text-dark mb-0">แก้ไขสิทธิ์ผู้ใช้งาน</h5>
          </div>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body p-4">
          
          <div class="mb-3">
            <label for="edit_pers_name" class="form-label fw-semibold text-dark">บุคลากร</label>
            <div class="input-group">
              <span class="input-group-text bg-light border-end-0"><i class="bx bx-user"></i></span>
              <input type="text" id="edit_pers_name" class="form-control border-start-0 bg-light" disabled>
            </div>
          </div>

          <div class="row g-3">
            <div class="col-md-6">
              <label for="edit_roleSelect" class="form-label fw-semibold text-dark">
                ระดับสิทธิ์การใช้งาน <span class="text-danger">*</span>
              </label>
              <select id="edit_roleSelect" name="role" class="form-select" required>
                <option value="Admin">Admin (ผู้ดูแลระบบ)</option>
                <option value="Executive">Executive (ผู้บริหาร)</option>
                <option value="Super Admin">Super Admin (ผู้ดูแลระบบสูงสุด)</option>
              </select>
            </div>

            <div class="col-md-6">
              <label for="edit_workGroupSelect" class="form-label fw-semibold text-dark">
                กลุ่มงานที่ดูแล
              </label>
              <select id="edit_workGroupSelect" name="work_group_id" class="form-select">
                <option value="">-- ทุกกลุ่มงาน (Global) --</option>
                <?php if (!empty($work_groups)): ?>
                  <?php foreach ($work_groups as $wg): ?>
                    <option value="<?= $wg['id'] ?>"><?= esc($wg['name']) ?></option>
                  <?php endforeach; ?>
                <?php endif; ?>
              </select>
            </div>
          </div>

        </div>

        <div class="modal-footer border-top">
          <button type="button" class="btn btn-skj-secondary" data-bs-dismiss="modal">ยกเลิก</button>
          <button type="submit" class="btn btn-skj-primary px-4">
            <i class="bx bx-save me-1"></i> บันทึกการแก้ไข
          </button>
        </div>

      </form>
    </div>
  </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('foot_scripts') ?>
<!-- DataTables & Select2 -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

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
        { orderable: false, targets: [0, 5] }
      ]
    });

    // Select2 for User Search
    $('#userSearch').select2({
      theme: 'bootstrap-5',
      dropdownParent: $('#addUserModal'),
      ajax: {
        url: '<?= site_url('admin/users/search') ?>',
        dataType: 'json',
        delay: 250,
        data: function (params) {
          return { term: params.term };
        },
        processResults: function (data) {
          return { results: data };
        },
        cache: true
      },
      placeholder: 'พิมพ์ชื่อ หรือ username เพื่อค้นหา...',
      minimumInputLength: 2,
      templateResult: formatUser,
      templateSelection: formatUserSelection
    });

    function formatUser(user) {
      if (!user.id) return user.text;
      var userImg = user.img ? user.img : '<?= base_url('sneat-assets/img/avatars/1.png') ?>';
      return $(
        '<div class="d-flex align-items-center gap-2">' +
          '<img src="' + userImg + '" class="rounded-circle" style="width: 28px; height: 28px; object-fit: cover;" />' +
          '<span>' + user.text + '</span>' +
        '</div>'
      );
    }

    function formatUserSelection(user) {
      return user.text;
    }

    // Edit User Modal Handler
    $(document).on('click', '.btn-edit-user', function() {
      var adminRloesId = $(this).data('id');
      var modal = $('#editUserModal');
      
      modal.find('#edit_pers_name').val('กำลังโหลดข้อมูล...');

      $.ajax({
        url: '<?= site_url('admin/users/edit/') ?>' + adminRloesId,
        type: 'GET',
        dataType: 'json',
        success: function(response) {
          if (response.status === 'success') {
            var roleData = response.data;
            $('#edit_admin_rloes_id').val(roleData.admin_rloes_id);
            $('#edit_user_id').val(roleData.admin_rloes_userid);
            $('#edit_roleSelect').val(roleData.admin_rloes_status);
            $('#edit_workGroupSelect').val(roleData.work_group_id || '');

            // Fetch personnel name
            $.ajax({
              url: '<?= site_url('admin/users/search') ?>',
              type: 'GET',
              dataType: 'json',
              data: { term: roleData.admin_rloes_userid },
              success: function(searchResponse) {
                if (searchResponse && searchResponse.length > 0) {
                  $('#edit_pers_name').val(searchResponse[0].text);
                } else {
                  $('#edit_pers_name').val('ผู้ใช้ ID: ' + roleData.admin_rloes_userid);
                }
              },
              error: function() {
                $('#edit_pers_name').val('ผู้ใช้ ID: ' + roleData.admin_rloes_userid);
              }
            });
          }
        },
        error: function() {
          Swal.fire({
            icon: 'error',
            title: 'ผิดพลาด',
            text: 'ไม่สามารถดึงข้อมูลผู้ใช้งานได้'
          });
        }
      });
    });
  });
</script>
<?= $this->endSection() ?>

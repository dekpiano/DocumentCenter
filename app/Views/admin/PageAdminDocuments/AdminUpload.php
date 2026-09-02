<?= $this->extend('admin/layout/AdminLayout') ?>

<?= $this->section('page_title') ?>อัปโหลดเอกสาร<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Page Header -->
<div class="admin-page-header">
  <div>
    <h1 class="admin-page-title">
      <i class="bx bx-cloud-upload"></i>
      <span>อัปโหลดเอกสารแบบฟอร์มใหม่</span>
    </h1>
    <p class="admin-page-subtitle">กรอกข้อมูลและอัปโหลดไฟล์เอกสารเข้าสู่ศูนย์กลางข้อมูลโรงเรียน</p>
  </div>
  <div>
    <a href="<?= site_url('admin/documents') ?>" class="btn btn-skj-secondary">
      <i class="bx bx-arrow-back"></i>
      <span>กลับหน้ารายการ</span>
    </a>
  </div>
</div>

<div class="row justify-content-center">
  <div class="col-lg-10 col-xl-8">
    
    <div class="admin-card">
      <div class="admin-card-header d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-2">
          <span class="badge bg-label-primary p-2 rounded-circle">
            <i class="bx bx-file font-size-18"></i>
          </span>
          <h5 class="mb-0 fw-bold text-dark">แบบฟอร์มบันทึกเอกสาร</h5>
        </div>
        <span class="badge bg-label-info font-monospace">SKJ-DOC-UPLOAD</span>
      </div>

      <div class="admin-card-body p-4">
        
        <?php if (!empty($errors)): ?>
          <div class="alert alert-danger d-flex align-items-start gap-2 mb-4" role="alert">
            <i class="bx bx-error-circle font-size-20 flex-shrink-0 mt-1"></i>
            <div>
              <div class="fw-bold mb-1">เกิดข้อผิดพลาดในการตรวจสอบข้อมูล:</div>
              <ul class="mb-0 ps-3">
                <?php foreach ($errors as $e): ?>
                  <li><?= esc($e) ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
          </div>
        <?php endif; ?>

        <form id="uploadForm" method="post" enctype="multipart/form-data" action="<?= site_url('admin/upload') ?>">
          <?= csrf_field() ?>

          <div class="row g-3 mb-4">
            
            <!-- Document Title -->
            <div class="col-12">
              <label for="title" class="form-label fw-semibold text-dark">
                หัวข้อเอกสาร / ชื่อแบบฟอร์ม <span class="text-danger">*</span>
              </label>
              <div class="input-group">
                <span class="input-group-text bg-light border-end-0"><i class="bx bx-text"></i></span>
                <input type="text" name="title" id="title" class="form-control border-start-0" required 
                       value="<?= esc(set_value('title')) ?>" 
                       placeholder="เช่น แบบฟอร์มขอไปราชการ, แบบคำร้องขอใบรับรองผลการเรียน" />
              </div>
            </div>

            <!-- Official ID -->
            <div class="col-md-6">
              <label for="official_id" class="form-label fw-semibold text-dark">
                รหัสเอกสาร (Official ID) <span class="text-muted small fw-normal">(ถ้ามี)</span>
              </label>
              <div class="input-group">
                <span class="input-group-text bg-light border-end-0"><i class="bx bx-barcode"></i></span>
                <input type="text" name="official_id" id="official_id" class="form-control border-start-0 font-monospace" 
                       value="<?= esc(set_value('official_id')) ?>" 
                       placeholder="เช่น บค.001, วช.002" />
              </div>
              <div class="form-text">รหัสหรือเลขที่แบบฟอร์มตามระเบียบสารบรรณ</div>
            </div>

            <!-- Fiscal Year (ปีงบประมาณ) -->
            <div class="col-md-6">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <label for="fiscal_year" class="form-label fw-semibold text-dark mb-0">
                  ปีงบประมาณ <span class="text-danger">*</span>
                </label>
                <span class="badge bg-label-success rounded-pill" style="font-size: 0.72rem;">
                  <i class="bx bx-check-circle me-1"></i>คำนวณอัตโนมัติ
                </span>
              </div>
              <div class="input-group">
                <span class="input-group-text bg-light border-end-0"><i class="bx bx-calendar"></i></span>
                <?php 
                  $currentFy = getFiscalYear();
                  $selectedFy = set_value('fiscal_year', $currentFy);
                ?>
                <select name="fiscal_year" id="fiscal_year" class="form-select border-start-0 fw-semibold" required>
                  <?php for ($y = $currentFy + 1; $y >= $currentFy - 5; $y--): ?>
                    <option value="<?= $y ?>" <?= $selectedFy == $y ? 'selected' : '' ?>>
                      ปีงบประมาณ <?= $y ?> <?= $y == $currentFy ? '(ปีงบปัจจุบัน)' : '' ?>
                    </option>
                  <?php endfor; ?>
                </select>
              </div>
              <div class="form-text">คำนวณปีงบประมาณไทย (1 ต.ค. - 30 ก.ย.) ให้อัตโนมัติ</div>
            </div>

            <!-- Work Group Select -->
            <div class="col-md-6">
              <label for="work_group_select" class="form-label fw-semibold text-dark">
                กลุ่มงาน <span class="text-danger">*</span>
              </label>
              <div class="input-group">
                <span class="input-group-text bg-light border-end-0"><i class="bx bx-buildings"></i></span>
                <select id="work_group_select" class="form-select border-start-0" required>
                  <option value="">-- เลือกกลุ่มงาน --</option>
                  <?php foreach ($work_groups as $wg): ?>
                    <option value="<?= $wg['id'] ?>" <?= set_value('work_group_select') == $wg['id'] ? 'selected' : '' ?>>
                      <?= esc($wg['name']) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>

            <!-- Category Select -->
            <div class="col-md-6">
              <label for="category_select" class="form-label fw-semibold text-dark">
                ประเภทเอกสาร / หมวดหมู่ <span class="text-danger">*</span>
              </label>
              <div class="input-group">
                <span class="input-group-text bg-light border-end-0"><i class="bx bx-category"></i></span>
                <select name="category_id" id="category_select" class="form-select border-start-0" required disabled>
                  <option value="">-- กรุณาเลือกกลุ่มงานก่อน --</option>
                </select>
                <span id="categoryLoadingSpinner" class="input-group-text bg-light border-start-0 d-none">
                  <span class="spinner-border spinner-border-sm text-primary" role="status"></span>
                </span>
              </div>
            </div>

          </div>

          <!-- Modern Drag & Drop File Upload Zone -->
          <div class="mb-4">
            <label class="form-label fw-semibold text-dark mb-2">
              ไฟล์เอกสาร <span class="text-danger">*</span>
            </label>
            
            <!-- Hidden native input -->
            <input type="file" name="file" id="file" class="d-none" accept=".pdf,.doc,.docx,.xls,.xlsx,.csv,.jpg,.jpeg,.png,.webp" required />

            <!-- Interactive Dropzone Box -->
            <div class="admin-dropzone" id="dropzoneArea">
              <div class="admin-dropzone-icon">
                <i class="bx bx-cloud-upload"></i>
              </div>
              <h5 class="fw-bold text-dark mb-1">ลากและวางไฟล์ที่นี่ หรือ <span class="text-primary text-decoration-underline">คลิกเพื่อเลือกไฟล์</span></h5>
              <p class="text-muted small mb-0">รองรับไฟล์: <strong>PDF, Word (.doc, .docx), Excel (.xls, .xlsx), รูปภาพ (.jpg, .png)</strong> (ขนาดไม่เกิน 50 MB)</p>
            </div>

            <!-- Selected File Preview Container -->
            <div id="filePreviewContainer" style="display: none;">
              <div class="admin-file-preview-card">
                <div class="d-flex align-items-center gap-3">
                  <div id="previewFileIcon" class="avatar avatar-sm rounded bg-label-primary d-flex align-items-center justify-content-center">
                    <i class="bx bxs-file font-size-22"></i>
                  </div>
                  <div>
                    <div id="previewFileName" class="fw-semibold text-dark text-truncate" style="max-width: 380px;">filename.pdf</div>
                    <small id="previewFileSize" class="text-muted">0 KB</small>
                  </div>
                </div>
                <button type="button" id="btnRemoveFile" class="btn btn-sm btn-outline-danger rounded-pill" title="เปลี่ยนไฟล์">
                  <i class="bx bx-x me-1"></i> ลบ / เปลี่ยนไฟล์
                </button>
              </div>
            </div>
          </div>

          <!-- Real-Time Upload Progress Bar -->
          <div id="uploadProgressContainer" class="p-3 mb-4 rounded-3 border bg-light shadow-sm" style="display: none;">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <div class="d-flex align-items-center gap-2">
                <div class="spinner-border spinner-border-sm text-success" id="progressSpinner" role="status"></div>
                <span class="fw-semibold text-dark small" id="progressStatusText">กำลังเตรียมไฟล์...</span>
              </div>
              <span class="badge bg-success font-monospace fw-bold" id="progressPercentBadge" style="font-size: 0.85rem;">0%</span>
            </div>
            
            <div class="progress" style="height: 14px; border-radius: 7px; background-color: #e2e8f0;">
              <div id="uploadProgressBar" 
                   class="progress-bar progress-bar-striped progress-bar-animated bg-success" 
                   role="progressbar" 
                   style="width: 0%; transition: width 0.2s ease;" 
                   aria-valuenow="0" 
                   aria-valuemin="0" 
                   aria-valuemax="100">
              </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-2 small text-muted">
              <span id="progressSizeText" class="font-monospace">0 KB / 0 KB</span>
              <span id="progressDetailText" class="text-truncate font-monospace" style="max-width: 280px;">พร้อมอัปโหลด</span>
            </div>
          </div>

          <!-- Submit Button -->
          <div class="d-flex justify-content-end gap-2 pt-3 border-top">
            <a href="<?= site_url('admin/documents') ?>" class="btn btn-skj-secondary">
              ยกเลิก
            </a>
            <button type="submit" id="uploadButton" class="btn btn-skj-primary px-4">
              <i class="bx bx-cloud-upload"></i>
              <span>บันทึกและอัปโหลดเอกสาร</span>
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
$(document).ready(function() {
    var userStatus = "<?= esc($user_status ?? '', 'js') ?>";
    var userWorkGroupId = "<?= esc($user_work_group_id ?? '', 'js') ?>";
    var workGroupSelect = $('#work_group_select');
    var categorySelect = $('#category_select');
    var categorySpinner = $('#categoryLoadingSpinner');

    // Function to load categories via AJAX
    function loadCategories(workGroupId, selectedCatId) {
        if (!workGroupId) {
            categorySelect.html('<option value="">-- กรุณาเลือกกลุ่มงานก่อน --</option>').prop('disabled', true);
            return;
        }

        categorySpinner.removeClass('d-none');
        categorySelect.html('<option value="">-- กำลังโหลดประเภทเอกสาร... --</option>').prop('disabled', true);

        $.ajax({
            url: '<?= site_url('admin/document/categories-by-workgroup/') ?>' + workGroupId,
            type: 'GET',
            dataType: 'json',
            success: function(data) {
                categorySpinner.addClass('d-none');
                categorySelect.prop('disabled', false);

                if (data && data.length > 0) {
                    var options = '<option value="">-- เลือกประเภทเอกสาร --</option>';
                    $.each(data, function(key, value) {
                        var isSel = (selectedCatId && selectedCatId == value.id) ? ' selected' : '';
                        options += '<option value="' + value.id + '"' + isSel + '>' + value.name + '</option>';
                    });
                    categorySelect.html(options);
                } else {
                    categorySelect.html('<option value="">-- ไม่มีประเภทเอกสารในกลุ่มงานนี้ --</option>').prop('disabled', true);
                }
            },
            error: function() {
                categorySpinner.addClass('d-none');
                categorySelect.html('<option value="">-- เกิดข้อผิดพลาดในการโหลด --</option>').prop('disabled', true);
            }
        });
    }

    // Handle Work Group change
    workGroupSelect.on('change', function() {
        loadCategories($(this).val(), null);
    });

    // Auto-select user's workgroup if restricted
    if (userStatus !== 'Super Admin' && userStatus !== 'Admin' && userWorkGroupId) {
        workGroupSelect.val(userWorkGroupId).prop('disabled', true);
        $('<input>').attr({
            type: 'hidden',
            name: 'work_group_id',
            value: userWorkGroupId
        }).appendTo('#uploadForm');
        loadCategories(userWorkGroupId, null);
    } else if (workGroupSelect.val()) {
        loadCategories(workGroupSelect.val(), null);
    }

    // --- Modern Drag and Drop Handler ---
    var dropzone = $('#dropzoneArea');
    var fileInput = $('#file');
    var previewContainer = $('#filePreviewContainer');
    var previewFileName = $('#previewFileName');
    var previewFileSize = $('#previewFileSize');
    var previewFileIcon = $('#previewFileIcon');
    var btnRemoveFile = $('#btnRemoveFile');

    dropzone.on('click', function() {
        fileInput.trigger('click');
    });

    dropzone.on('dragover dragenter', function(e) {
        e.preventDefault();
        e.stopPropagation();
        $(this).addClass('dragover');
    });

    dropzone.on('dragleave dragend drop', function(e) {
        e.preventDefault();
        e.stopPropagation();
        $(this).removeClass('dragover');
    });

    dropzone.on('drop', function(e) {
        var files = e.originalEvent.dataTransfer.files;
        if (files.length > 0) {
            fileInput[0].files = files;
            updateFilePreview(files[0]);
        }
    });

    fileInput.on('change', function() {
        if (this.files.length > 0) {
            updateFilePreview(this.files[0]);
        }
    });

    btnRemoveFile.on('click', function(e) {
        e.stopPropagation();
        fileInput.val('');
        previewContainer.hide();
        dropzone.show();
    });

    function updateFilePreview(file) {
        if (!file) return;

        // Check file size (max 50MB)
        var maxBytes = 50 * 1024 * 1024;
        if (file.size > maxBytes) {
            Swal.fire({
                icon: 'warning',
                title: 'ไฟล์มีขนาดใหญ่เกินไป',
                text: 'กรุณาเลือกไฟล์ที่มีขนาดไม่เกิน 50 MB'
            });
            fileInput.val('');
            return;
        }

        // Format file size
        var sizeStr = '';
        if (file.size >= 1024 * 1024) {
            sizeStr = (file.size / (1024 * 1024)).toFixed(2) + ' MB';
        } else {
            sizeStr = (file.size / 1024).toFixed(1) + ' KB';
        }

        // Determine icon based on extension
        var ext = file.name.split('.').pop().toLowerCase();
        var iconHtml = '<i class="bx bxs-file font-size-22"></i>';
        if (ext === 'pdf') {
            iconHtml = '<i class="bx bxs-file-pdf font-size-22 text-danger"></i>';
        } else if (ext === 'doc' || ext === 'docx') {
            iconHtml = '<i class="bx bxs-file-doc font-size-22 text-primary"></i>';
        } else if (['jpg', 'jpeg', 'png'].indexOf(ext) !== -1) {
            iconHtml = '<i class="bx bxs-file-image font-size-22 text-warning"></i>';
        }

        previewFileIcon.html(iconHtml);
        previewFileName.text(file.name);
        previewFileSize.text(sizeStr);

        dropzone.hide();
        previewContainer.fadeIn(150);
    }

    // Real-Time AJAX Upload with Progress Bar
    $('#uploadForm').on('submit', function(e) {
        e.preventDefault();

        var form = this;
        var fileInputEl = $('#file')[0];
        var file = fileInputEl ? fileInputEl.files[0] : null;

        if (!form.checkValidity()) {
            form.reportValidity();
            return false;
        }

        if (!file) {
            Swal.fire({
                icon: 'warning',
                title: 'ยังไม่ได้เลือกไฟล์',
                text: 'กรุณาเลือกหรือลากไฟล์เอกสารลงในช่องอัปโหลดก่อนกดบันทึก'
            });
            return false;
        }

        var submitBtn = $('#uploadButton');
        var progressContainer = $('#uploadProgressContainer');
        var progressBar = $('#uploadProgressBar');
        var percentBadge = $('#progressPercentBadge');
        var statusText = $('#progressStatusText');
        var sizeText = $('#progressSizeText');
        var detailText = $('#progressDetailText');
        var progressSpinner = $('#progressSpinner');

        // Reset progress bar state
        progressContainer.slideDown(200);
        progressBar.css('width', '0%').attr('aria-valuenow', 0).removeClass('bg-danger').addClass('bg-success');
        percentBadge.text('0%').removeClass('bg-danger').addClass('bg-success');
        statusText.text('กำลังเริ่มส่งข้อมูลไฟล์...');
        detailText.text(file.name);
        progressSpinner.attr('class', 'spinner-border spinner-border-sm text-success').html('');
        submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>กำลังอัปโหลด...');

        var totalBytes = file.size;
        var totalBytesFormatted = (totalBytes >= 1024 * 1024) 
            ? (totalBytes / (1024 * 1024)).toFixed(2) + ' MB' 
            : (totalBytes / 1024).toFixed(1) + ' KB';

        var formData = new FormData(form);
        formData.append('is_ajax', '1');

        $.ajax({
            url: $(form).attr('action'),
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            xhr: function() {
                var xhr = new window.XMLHttpRequest();
                xhr.upload.addEventListener("progress", function(evt) {
                    if (evt.lengthComputable) {
                        var percent = Math.round((evt.loaded / evt.total) * 100);
                        progressBar.css('width', percent + '%').attr('aria-valuenow', percent);
                        percentBadge.text(percent + '%');

                        var loadedFormatted = (evt.loaded >= 1024 * 1024) 
                            ? (evt.loaded / (1024 * 1024)).toFixed(2) + ' MB' 
                            : (evt.loaded / 1024).toFixed(1) + ' KB';
                        sizeText.text(loadedFormatted + ' / ' + totalBytesFormatted);

                        if (percent < 100) {
                            statusText.text('กำลังส่งไฟล์ขึ้นระบบ... (' + percent + '%)');
                        } else {
                            statusText.text('อัปโหลดไฟล์ครบ 100% แล้ว กำลังจัดเก็บลงเซิร์ฟเวอร์...');
                        }
                    }
                }, false);
                return xhr;
            },
            success: function(response) {
                if (response && response.status === 'success') {
                    progressBar.css('width', '100%').attr('aria-valuenow', 100);
                    percentBadge.text('100%');
                    statusText.text('บันทึกและจัดเก็บเอกสารสำเร็จเรียบร้อย!');
                    progressSpinner.attr('class', '').html('<i class="bx bx-check-circle text-success fs-5"></i>');

                    Swal.fire({
                        icon: 'success',
                        title: 'อัปโหลดสำเร็จ!',
                        text: response.message || 'บันทึกและอัปโหลดเอกสารเรียบร้อยแล้ว',
                        confirmButtonText: 'ตกลง',
                        confirmButtonColor: '#2e7d32',
                        timer: 2000,
                        timerProgressBar: true
                    }).then(function() {
                        window.location.href = response.redirect || '<?= site_url('admin/documents') ?>';
                    });
                } else {
                    handleUploadError(response ? response.message : 'เกิดข้อผิดพลาดในการบันทึกข้อมูล');
                }
            },
            error: function(xhr, textStatus, errorThrown) {
                // If HTTP status is 200, the request actually succeeded on server
                if (xhr.status === 200) {
                    progressBar.css('width', '100%').attr('aria-valuenow', 100);
                    percentBadge.text('100%');
                    statusText.text('บันทึกและจัดเก็บเอกสารสำเร็จเรียบร้อย!');
                    progressSpinner.attr('class', '').html('<i class="bx bx-check-circle text-success fs-5"></i>');

                    Swal.fire({
                        icon: 'success',
                        title: 'อัปโหลดสำเร็จ!',
                        text: 'บันทึกและอัปโหลดเอกสารเรียบร้อยแล้ว',
                        confirmButtonText: 'ตกลง',
                        confirmButtonColor: '#2e7d32',
                        timer: 2000,
                        timerProgressBar: true
                    }).then(function() {
                        window.location.href = '<?= site_url('admin/documents') ?>';
                    });
                    return;
                }

                var errorMsg = 'เกิดข้อผิดพลาดในการเชื่อมต่อเซิร์ฟเวอร์';
                try {
                    var res = JSON.parse(xhr.responseText);
                    if (res && res.message) errorMsg = res.message;
                } catch (e) {
                    if (xhr.status === 413) {
                        errorMsg = 'ไฟล์มีขนาดใหญ่เกินกว่าที่เซิร์ฟเวอร์กำหนด (HTTP 413)';
                    } else if (xhr.status === 500) {
                        errorMsg = 'เซิร์ฟเวอร์เกิดข้อผิดพลาดภายใน (HTTP 500)';
                    } else if (xhr.statusText) {
                        errorMsg += ' (รหัส ' + xhr.status + ': ' + xhr.statusText + ')';
                    }
                }
                handleUploadError(errorMsg);
            }
        });

        function handleUploadError(msg) {
            progressBar.removeClass('bg-success').addClass('bg-danger');
            percentBadge.removeClass('bg-success').addClass('bg-danger').text('ล้มเหลว');
            statusText.text('การอัปโหลดไม่สำเร็จ');
            progressSpinner.attr('class', '').html('<i class="bx bx-error text-danger fs-5"></i>');
            submitBtn.prop('disabled', false).html('<i class="bx bx-cloud-upload"></i> <span>บันทึกและอัปโหลดเอกสาร</span>');

            Swal.fire({
                icon: 'error',
                title: 'ไม่สามารถอัปโหลดได้',
                html: msg,
                confirmButtonText: 'ปิด',
                confirmButtonColor: '#d33'
            });
        }
    });
});
</script>
<?= $this->endSection() ?>

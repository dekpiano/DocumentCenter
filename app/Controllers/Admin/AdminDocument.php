<?php namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\DocumentModel;
use App\Models\CategoryModel;
use App\Models\WorkgroupModel;
use CodeIgniter\HTTP\CURLRequest;

class AdminDocument extends BaseController
{
	public function upload()
	{
		helper(['form']);
		$wgModel = new WorkgroupModel();
		$catModel = new CategoryModel();

		// Pass user data to the view for UI adjustments
		$data['user_status'] = session()->get('status');
		$data['user_work_group_id'] = session()->get('work_group_id');
		
		// Adjust work groups dropdown based on user role
		if ($data['user_status'] === 'Super Admin' || $data['user_status'] === 'Admin') {
			$data['work_groups'] = $wgModel->orderBy('id', 'ASC')->findAll();
		} else {
			$data['work_groups'] = $wgModel->where('id', $data['user_work_group_id'])->findAll();
		}

		$data['categories'] = []; // Start with empty categories

		if ($this->request->getMethod() === 'post') {
			$isAjax = $this->request->isAJAX() 
				|| $this->request->getPost('is_ajax') === '1' 
				|| (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest');

			$validate = $this->validate([
				'title' => [
					'rules' => 'required|max_length[255]',
					'label' => 'หัวข้อเอกสาร',
					'errors' => ['required' => 'กรุณากรอกหัวข้อเอกสาร']
				],
				'official_id' => 'permit_empty|max_length[255]',
				'fiscal_year' => 'permit_empty|is_natural_no_zero',
				'category_id' => [
					'rules' => 'required|is_natural_no_zero',
					'label' => 'หมวดหมู่เอกสาร',
					'errors' => ['required' => 'กรุณาเลือกหมวดหมู่เอกสาร', 'is_natural_no_zero' => 'กรุณาเลือกหมวดหมู่เอกสาร']
				],
				'file' => [
					'rules' => 'uploaded[file]|max_size[file,51200]|ext_in[file,pdf,doc,docx,xls,xlsx,csv,jpg,jpeg,png,webp]',
					'label' => 'ไฟล์',
					'errors' => [
						'uploaded' => 'กรุณาเลือกไฟล์ที่ต้องการอัปโหลด (หรือไฟล์มีขนาดใหญ่เกินกว่าที่เซิร์ฟเวอร์กำหนด)',
						'max_size' => 'ไฟล์มีขนาดใหญ่เกินกำหนด (ขนาดสูงสุดไม่เกิน 50 MB)',
						'ext_in'   => 'ประเภทไฟล์ไม่ถูกต้อง รองรับเฉพาะ PDF, Word (.doc, .docx), Excel (.xls, .xlsx) หรือ รูปภาพ (.jpg, .png) เท่านั้น'
					]
				]
			]);

			if (!$validate) {
				$errors = $this->validator->getErrors();
				if ($isAjax) {
					return $this->response->setJSON([
						'status' => 'error',
						'message' => implode('<br>', $errors),
						'errors' => $errors
					]);
				}
				$data['errors'] = $errors;
			} else {
				// --- Authorization Check ---
				$userStatus = session()->get('status');
				$userWorkGroupId = session()->get('work_group_id');
				$categoryId = $this->request->getPost('category_id');

				if ($userStatus !== 'Super Admin' && $userStatus !== 'Admin') {
					$category = $catModel->find($categoryId);
					if (!$category || $category['work_group_id'] != $userWorkGroupId) {
						$msg = 'คุณสามารถอัปโหลดไฟล์ได้เฉพาะในกลุ่มงานของคุณเท่านั้น';
						if ($isAjax) {
							return $this->response->setJSON(['status' => 'error', 'message' => $msg]);
						}
						$data['errors'] = ['file' => $msg];
						echo view('admin/PageAdminDocuments/AdminUpload', $data);
						return;
					}
				}
				// --- End Authorization Check ---

				$file = $this->request->getFile('file');

				// ตรวจสอบไฟล์เบื้องต้น
				if (!$file || !$file->isValid() || $file->hasMoved()) {
					$msg = 'ไฟล์ไม่ถูกต้องหรือเกิดข้อผิดพลาดขณะอัปโหลด';
					if ($isAjax) {
						return $this->response->setJSON(['status' => 'error', 'message' => $msg]);
					}
					$data['errors'] = ['file' => $msg];
					echo view('admin/PageAdminDocuments/AdminUpload', $data);
					return;
				}

				// ค้นหา Category และ Workgroup slugs เพื่อสร้าง path
				// Re-fetch category details to be absolutely sure
				$category = $catModel->find($categoryId);
				if (!$category) {
					$msg = 'ไม่พบประเภทเอกสารที่ระบุ';
					if ($isAjax) {
						return $this->response->setJSON(['status' => 'error', 'message' => $msg]);
					}
					$data['errors'] = ['file' => $msg];
					echo view('admin/PageAdminDocuments/AdminUpload', $data);
					return;
				}
				
				$workgroup = $wgModel->find($category['work_group_id']);
				if (!$workgroup) {
					$msg = 'ไม่พบกลุ่มงานที่เชื่อมโยงกับประเภทเอกสาร';
					if ($isAjax) {
						return $this->response->setJSON(['status' => 'error', 'message' => $msg]);
					}
					$data['errors'] = ['file' => $msg];
					echo view('admin/PageAdminDocuments/AdminUpload', $data);
					return;
				}

				$categorySlug = $category['slug'] ?? 'uncategorized';
				$workgroupSlug = $workgroup['slug'] ?? 'unassigned';
				$fiscalYear = (int) ($this->request->getPost('fiscal_year') ?: getFiscalYear());
				
				$remotePath = "{$fiscalYear}/{$workgroupSlug}/{$categorySlug}";

				// สร้างชื่อไฟล์ใหม่จากรหัสเอกสารและหัวข้อ
				$officialId = $this->request->getPost('official_id');
				$title = $this->request->getPost('title');
				$extension = $file->getExtension();

				// ใช้เฉพาะส่วนท้ายของ title เพื่อไม่ให้ชื่อไฟล์ยาวเกินไป
				$safeTitle = strtok($title, " \n\t"); 
				
				$rawFilename = ($officialId ? $officialId . '_' : '') . $safeTitle;

				// Sanitize the filename
				$sanitizedFilename = preg_replace('/[^a-zA-Z0-9_\-\.]/', '', $rawFilename);
				$sanitizedFilename = str_replace(' ', '_', $sanitizedFilename);
				$sanitizedFilename = trim($sanitizedFilename, '_-');
				
				if (empty($sanitizedFilename)) {
					$sanitizedFilename = 'document';
				}

				$desiredFilename = $sanitizedFilename . '_' . time() . '.' . $extension;


				// อัปโหลดไปยังเซิร์ฟเวอร์ภายนอก
				$uploadResult = $this->_uploadFileToRemoteServer($file, $remotePath, $desiredFilename);

				if ($uploadResult['status'] === 'success') {
					// บันทึกข้อมูลลงฐานข้อมูลเมื่ออัปโหลดสำเร็จ
					$model = new DocumentModel();
					$model->save([
						'title' => $this->request->getPost('title'),
						'official_id' => $this->request->getPost('official_id'),
						'fiscal_year' => $fiscalYear,
						'category_id' => $categoryId ?: null,
						'filename' => $uploadResult['filename'], // ใช้ชื่อไฟล์ใหม่ที่ได้จาก remote server
						'original_name' => $file->getClientName(),
						'mime' => $file->getClientMimeType(),
						'size' => $file->getSize(),
						'uploaded_by' => session()->get('pers_id')
					]);

					$cat = $catModel->find($categoryId);
					$wgId = $cat['work_group_id'] ?? '';

					if ($isAjax) {
						return $this->response->setJSON([
							'status' => 'success',
							'message' => 'อัปโหลดและบันทึกเอกสารเรียบร้อยแล้ว',
							'redirect' => site_url('admin/documents?wg=' . $wgId)
						]);
					}

					return redirect()->to('/admin/documents?wg=' . $wgId)->with('success', 'อัปโหลดไฟล์เรียบร้อย');
				} else {
					// กรณีอัปโหลดไปยัง remote server ไม่สำเร็จ
					if ($isAjax) {
						return $this->response->setJSON([
							'status' => 'error',
							'message' => $uploadResult['message']
						]);
					}
					$data['errors'] = ['file' => $uploadResult['message']];
				}
			}
		}

		echo view('admin/PageAdminDocuments/AdminUpload', $data);
	}

	public function categoriesByWorkgroup($workGroupId = null)
	{
		// Ensure it's an AJAX request for security
		if (! $this->request->isAJAX()) {
			return $this->response->setStatusCode(403, 'Forbidden');
		}

		if (empty($workGroupId) || !is_numeric($workGroupId)) {
			return $this->response->setJSON([]);
		}

		$catModel = new CategoryModel();
		$categories = $catModel->where('work_group_id', $workGroupId)->orderBy('name', 'ASC')->findAll();

		return $this->response->setJSON($categories);
	}

	// ปรับให้ใช้คำสั่ง: composer create-project codeigniter4/appstarter {project-root}
	public function installCI()
	{
		// เฉพาะในสภาพแวดล้อม development เท่านั้น
		if (defined('ENVIRONMENT') && ENVIRONMENT !== 'development') {
			return redirect()->back()->with('error', 'การดำเนินการนี้อนุญาตเฉพาะในสภาพแวดล้อม development เท่านั้น');
		}

		// ตรวจ target directory (project root)
		$targetDir = rtrim(ROOTPATH, DIRECTORY_SEPARATOR);

		// ตรวจว่ามีไฟล์ใน target หรือไม่
		$files = @array_diff(@scandir($targetDir), ['.','..']);
		$hasFiles = ! empty($files);

		// ถ้า target ไม่ว่าง ต้องมีพารามิเตอร์ force=1 เพื่อยืนยันการทับ
		$force = (bool) $this->request->getGet('force');
		if ($hasFiles && ! $force) {
			$cmd = 'composer create-project --prefer-dist codeigniter4/appstarter ' . escapeshellarg($targetDir);
			$message = "เป้าหมายโฟลเดอร์ ({$targetDir}) ไม่ว่าง หากต้องการให้ Composer สร้างโปรเจกต์ที่นั่นและทับ ให้เรียกเมธอดนี้พร้อมพารามิเตอร์ ?force=1\n\nหรือรันคำสั่งด้วยตนเองจากบรรทัดคำสั่ง:\n\n{$cmd}";
			echo nl2br(htmlspecialchars($message));
			return;
		}

		// ตรวจสอบว่าฟังก์ชัน shell_exec พร้อมใช้งาน
		if (! function_exists('shell_exec')) {
			$cmd = 'composer create-project --prefer-dist codeigniter4/appstarter ' . escapeshellarg($targetDir);
			$message = "ไม่สามารถเรียก shell_exec ได้จาก PHP นี้\nให้รันคำสั่งนี้ด้วยตนเองจากบรรทัดคำสั่ง (CMD/Terminal):\n\n" . $cmd;
			echo nl2br(htmlspecialchars($message));
			return;
		}

		// ตรวจสอบ Composer
		$composerCheck = @shell_exec('composer --version 2>&1');
		if (! $composerCheck || stripos($composerCheck, 'composer') === false) {
			$cmd = 'composer create-project --prefer-dist codeigniter4/appstarter ' . escapeshellarg($targetDir);
			$message = "ไม่พบ Composer ใน PATH ของระบบ\nกรุณาติดตั้ง Composer แล้วรันคำสั่งต่อไปนี้จากบรรทัดคำสั่ง:\n\n" . $cmd;
			echo nl2br(htmlspecialchars($message));
			return;
		}

		// สั่งสร้างด้วย Composer
		$cmd = 'composer create-project --prefer-dist codeigniter4/appstarter ' . escapeshellarg($targetDir) . ' --no-interaction 2>&1';
		$output = @shell_exec($cmd);

		if ($output === null) {
			echo nl2br(htmlspecialchars("เกิดข้อผิดพลาดระหว่างการเรียกคำสั่ง Composer. หากต้องการ ให้รันคำสั่งด้วยตนเอง:\n\n$cmd"));
			return;
		}

		// แสดงผลอย่างปลอดภัย
		echo '<h4>ผลการดาวน์โหลด CodeIgniter 4 ไปยัง: ' . htmlspecialchars($targetDir) . '</h4>';
		echo '<pre>' . htmlspecialchars($output) . '</pre>';
	}

	// เพิ่ม: แสดงรายการไฟล์สำหรับ admin
	public function files()
	{
		$docModel = new DocumentModel();
		$catModel = new CategoryModel();
		$wgModel = new WorkgroupModel();

		$docTable = $docModel->getTable();
		$catTable = $catModel->getTable();
		$wgTable = $wgModel->getTable();

		// Select documents and join with categories and work_groups
		$documents = $docModel
			->select("{$docTable}.*, {$catTable}.name as category_name, {$wgTable}.name as work_group_name, {$wgTable}.id as work_group_id")
			->join($catTable, "{$catTable}.id = {$docTable}.category_id", 'left')
			->join($wgTable, "{$wgTable}.id = {$catTable}.work_group_id", 'left')
			->orderBy("{$wgTable}.id, {$catTable}.name, {$docTable}.title", 'ASC')
			->findAll();
		
		// Group the documents by work_group and then by category
		$grouped_documents = [];
		foreach ($documents as $doc) {
			$work_group = $doc['work_group_name'] ?? 'Uncategorized';
			$category = $doc['category_name'] ?? 'Uncategorized';
			$grouped_documents[$work_group][$category][] = $doc;
		}

		$data['grouped_documents'] = $grouped_documents;
		$data['active_wg_id'] = $this->request->getGet('wg');
		echo view('admin/PageAdminDocuments/AdminFiles', $data);
	}

	// เปลี่ยนเป็น redirect ไปยังไฟล์โดยตรงเพื่อให้เปิดในแท็บใหม่
	public function download($id = null)
	{
		if (!$id) {
			// Or show a 404 page
			return redirect()->back()->with('error', 'ไม่ระบุไฟล์');
		}

		$docModel = new DocumentModel();
		$catModel = new CategoryModel();
		$wgModel  = new WorkgroupModel();
		$doc = $docModel->find($id);

		if (!$doc) {
			return redirect()->back()->with('error', 'ไม่พบไฟล์ในระบบ');
		}

		// ดึง Base URL จาก .env
		$baseFileUrl = env('upload.server.baseurl');
		if (!$baseFileUrl) {
			log_message('error', 'The upload.server.baseurl is not defined in the .env file.');
			return redirect()->back()->with('error', 'ตั้งค่าเซิร์ฟเวอร์ดาวน์โหลดไม่สมบูรณ์');
		}

		// สร้าง path ของไฟล์บน remote server จาก slugs
		$category = $catModel->find($doc['category_id']);
		if (!$category) {
			log_message('error', 'Could not determine remote path for document ID: ' . $id . '. Category not found.');
			return redirect()->back()->with('error', 'ไม่สามารถระบุตำแหน่งไฟล์ได้: ไม่พบประเภทเอกสาร');
		}
		
		$workgroup = $wgModel->find($category['work_group_id']);
		if (!$workgroup) {
			log_message('error', 'Could not determine remote path for document ID: ' . $id . '. Workgroup not found.');
			return redirect()->back()->with('error', 'ไม่สามารถระบุตำแหน่งไฟล์ได้: ไม่พบกลุ่มงาน');
		}

		$categorySlug = $category['slug'] ?? 'uncategorized';
		$workgroupSlug = $workgroup['slug'] ?? 'unassigned';
		$fyPrefix = !empty($doc['fiscal_year']) ? ($doc['fiscal_year'] . '/') : '';

		// สร้าง URL เต็มไปยังไฟล์
		$fileUrl = rtrim($baseFileUrl, '/') . '/' . $fyPrefix . $workgroupSlug . '/' . $categorySlug . '/' . rawurlencode($doc['filename']);

		// สั่งให้เบราว์เซอร์ redirect ไปยัง URL ของไฟล์โดยตรง
		return redirect()->to($fileUrl);
	}

    /**
     * Upload a file to the remote server.
     *
     * @param \CodeIgniter\HTTP\Files\UploadedFile $file The file object.
     * @param string $remotePath The path on the remote server.
     * @return array The result of the upload.
     */
    /**
     * Upload a file to the remote server with automatic chunking for large files.
     *
     * @param \CodeIgniter\HTTP\Files\UploadedFile $file The file object.
     * @param string $remotePath The path on the remote server.
     * @param string $desiredFilename The desired filename on the remote server.
     * @return array The result of the upload.
     */
    private function _uploadFileToRemoteServer($file, string $remotePath, string $desiredFilename): array
    {
        $uploadUrl = env('upload.server.url');
        $authToken = env('upload.secret.token');

        if (!$uploadUrl || !$authToken) {
            log_message('error', 'Upload server URL or auth token is not configured in .env file.');
            return ['status' => 'error', 'message' => 'ตั้งค่าเซิร์ฟเวอร์อัปโหลดไม่สมบูรณ์'];
        }

        $filePath = $file->getTempName();
        $fileSize = $file->getSize();
        $chunkSize = 512 * 1024; // 512 KB per chunk to stay well under Nginx 1MB client_max_body_size

        // If file is smaller than or equal to 500 KB, send as standard single upload
        if ($fileSize <= $chunkSize) {
            return $this->_sendUploadRequest($uploadUrl, $authToken, [
                'path'             => $remotePath,
                'desired_filename' => $desiredFilename,
                'file'             => new \CURLFile($filePath, $file->getMimeType(), $file->getClientName())
            ], $remotePath);
        }

        // Otherwise, perform Chunked Upload (หั่นไฟล์ส่งทีละส่วน)
        $totalChunks = (int) ceil($fileSize / $chunkSize);
        $handle = fopen($filePath, 'rb');
        if (!$handle) {
            return ['status' => 'error', 'message' => 'ไม่สามารถอ่านไฟล์ต้นฉบับได้'];
        }

        $chunkIndex = 0;
        $finalResult = null;

        try {
            while (!feof($handle) && $chunkIndex < $totalChunks) {
                $chunkContent = fread($handle, $chunkSize);
                if ($chunkContent === false || strlen($chunkContent) === 0) {
                    break;
                }

                // Create temp file for this chunk
                $tempChunkPath = tempnam(sys_get_temp_dir(), 'skj_chk_');
                file_put_contents($tempChunkPath, $chunkContent);

                $postData = [
                    'path'             => $remotePath,
                    'filename'         => $desiredFilename,
                    'desired_filename' => $desiredFilename,
                    'chunk_index'      => $chunkIndex,
                    'total_chunks'     => $totalChunks,
                    'file'             => new \CURLFile($tempChunkPath, 'application/octet-stream', $file->getClientName())
                ];

                $chunkResult = $this->_sendUploadRequest($uploadUrl, $authToken, $postData, $remotePath);
                @unlink($tempChunkPath);

                if ($chunkResult['status'] === 'error') {
                    fclose($handle);
                    return $chunkResult;
                }

                if ($chunkResult['status'] === 'success') {
                    $finalResult = $chunkResult;
                }

                $chunkIndex++;
            }
            fclose($handle);

            if ($finalResult && $finalResult['status'] === 'success') {
                return $finalResult;
            }

            return ['status' => 'error', 'message' => 'การส่งข้อมูลแบบแยกส่วน (Chunk) ไม่สมบูรณ์'];

        } catch (\Exception $e) {
            if (is_resource($handle)) {
                fclose($handle);
            }
            log_message('error', 'Chunk upload exception: ' . $e->getMessage());
            return ['status' => 'error', 'message' => 'เกิดข้อผิดพลาดขณะส่งไฟล์แบบแยกชิ้นส่วน: ' . $e->getMessage()];
        }
    }

    /**
     * Send a single HTTP upload request to the remote server.
     */
    private function _sendUploadRequest(string $uploadUrl, string $authToken, array $postData, string $remotePath): array
    {
        try {
            $client = service('curlrequest');

            $response = $client->post($uploadUrl, [
                'multipart'   => $postData,
                'headers'     => [
                    'X-Auth-Token' => $authToken
                ],
                'http_errors' => false,
                'timeout'     => 60
            ]);

            $statusCode = $response->getStatusCode();
            $body = json_decode($response->getBody(), true);

            if ($statusCode === 200 && isset($body['status'])) {
                if ($body['status'] === 'success') {
                    return [
                        'status'      => 'success',
                        'filename'    => $body['filename'] ?? ($postData['desired_filename'] ?? 'file'),
                        'remote_path' => $remotePath
                    ];
                } elseif ($body['status'] === 'chunk_saved' || $body['status'] === 'chunk_success') {
                    return [
                        'status'      => 'chunk_saved',
                        'chunk_index' => $body['chunk_index'] ?? 0
                    ];
                }
            }

            if ($statusCode === 413) {
                return [
                    'status'  => 'error',
                    'message' => 'เซิร์ฟเวอร์ปลายทางปฏิเสธไฟล์เนื่องจากขนาดเกินขีดจำกัด (HTTP 413 Payload Too Large) กรุณาอัปเดตสคริปต์ upload.php บนเซิร์ฟเวอร์ปลายทาง'
                ];
            }

            $errorMessage = $body['message'] ?? ("HTTP {$statusCode}: เกิดข้อผิดพลาดจากเซิร์ฟเวอร์จัดเก็บไฟล์");
            log_message('error', "Remote upload failed: {$errorMessage} (Status: {$statusCode})");
            return ['status' => 'error', 'message' => "ไม่สามารถอัปโหลดไฟล์ได้: {$errorMessage}"];

        } catch (\Exception $e) {
            log_message('error', 'cURL Error during upload: ' . $e->getMessage());
            return ['status' => 'error', 'message' => 'เกิดข้อผิดพลาดในการเชื่อมต่อเซิร์ฟเวอร์: ' . $e->getMessage()];
        }
    }

    /**
     * Delete a file from the remote server.
     *
     * @param string $remoteFilePath The full path to the file on the remote server.
     * @return bool True on success, false on failure.
     */
    private function _deleteFileFromRemoteServer(string $remoteFilePath): bool
    {
        $deleteUrl = env('upload.server.delete.url');
        $authToken = env('upload.secret.token');

        if (!$deleteUrl || !$authToken) {
            log_message('error', 'Delete server URL or auth token is not configured in .env file.');
            return false;
        }

        try {
            $client = service('curlrequest');

            // The delete.php script expects path and a 'files' array
            $path = dirname($remoteFilePath);
            $filename = basename($remoteFilePath);
             $jsonData = json_encode([
                'path' => $path,
                'files' => [$filename]
            ]);

            $response = $client->setBody($jsonData)->post($deleteUrl, [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'X-Auth-Token' => $authToken
                ],
                'http_errors' => false
            ]);

            $statusCode = $response->getStatusCode();
            $body = json_decode($response->getBody(), true);

            if ($statusCode === 200 && isset($body['status']) && ($body['status'] === 'success' || $body['status'] === 'partial_success')) {
                if (!empty($body['failed'])) {
                    log_message('warning', 'A file failed to delete on remote server: ' . json_encode($body['failed']));
                }
                return true;
            } else {
                $errorMessage = $body['message'] ?? 'An unknown error occurred during file deletion.';
                log_message('error', "Remote file deletion failed: {$errorMessage} (Status: {$statusCode})");
                return false;
            }
        } catch (\Exception $e) {
            log_message('error', 'cURL Error during deletion: ' . $e->getMessage());
            return false;
        }
    }

	public function edit($id = null)
	{
		if (!$id) return redirect()->back()->with('error', 'ไม่ระบุไฟล์');

		$docModel = new DocumentModel();
		$wgModel = new WorkgroupModel();
		$catModel = new CategoryModel();

		$doc = $docModel->find($id);
		if (!$doc) return redirect()->back()->with('error', 'ไม่พบไฟล์');

		// --- Authorization Check ---
		$userStatus = session()->get('status');
		$userWorkGroupId = session()->get('work_group_id');
		$userPersId = session()->get('pers_id');

		if ($userStatus !== 'Super Admin' && $userStatus !== 'Admin') {
			$category = $catModel->find($doc['category_id']);
			$docWorkGroupId = $category['work_group_id'] ?? null;
			if ($doc['uploaded_by'] != $userPersId && $docWorkGroupId != $userWorkGroupId) {
				return redirect()->back()->with('error', 'คุณไม่มีสิทธิ์แก้ไขไฟล์นี้');
			}
		}

		$data['doc'] = $doc;
		$data['user_status'] = $userStatus;
		$data['user_work_group_id'] = $userWorkGroupId;
		
		if ($userStatus === 'Super Admin' || $userStatus === 'Admin') {
			$data['work_groups'] = $wgModel->orderBy('id', 'ASC')->findAll();
		} else {
			$data['work_groups'] = $wgModel->where('id', $userWorkGroupId)->findAll();
		}

		// Get the work group ID for the current category to pre-select it
		$currentCategory = $catModel->find($doc['category_id']);
		$data['current_work_group_id'] = $currentCategory['work_group_id'] ?? null;

		echo view('admin/PageAdminDocuments/AdminEdit', $data);
	}

	public function update($id = null)
	{
		if (!$id) return redirect()->back()->with('error', 'ไม่ระบุไฟล์');

		$docModel = new DocumentModel();
		$catModel = new CategoryModel();
		$wgModel = new WorkgroupModel();

		$doc = $docModel->find($id);
		if (!$doc) return redirect()->back()->with('error', 'ไม่พบไฟล์');

		// --- Authorization Check (same as edit) ---
		$userStatus = session()->get('status');
		$userWorkGroupId = session()->get('work_group_id');
		$userPersId = session()->get('pers_id');

		if ($userStatus !== 'Super Admin' && $userStatus !== 'Admin') {
			$category = $catModel->find($doc['category_id']);
			$docWorkGroupId = $category['work_group_id'] ?? null;
			if ($doc['uploaded_by'] != $userPersId && $docWorkGroupId != $userWorkGroupId) {
				return redirect()->back()->with('error', 'คุณไม่มีสิทธิ์แก้ไขไฟล์นี้');
			}
		}

		$isAjax = $this->request->isAJAX() 
			|| $this->request->getPost('is_ajax') === '1' 
			|| (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest');

		$validate = $this->validate([
			'title' => [
				'rules' => 'required|max_length[255]',
				'label' => 'หัวข้อเอกสาร',
				'errors' => ['required' => 'กรุณากรอกหัวข้อเอกสาร']
			],
			'official_id' => 'permit_empty|max_length[255]',
			'fiscal_year' => 'permit_empty|is_natural_no_zero',
			'category_id' => [
				'rules' => 'required|is_natural_no_zero',
				'label' => 'หมวดหมู่เอกสาร',
				'errors' => ['required' => 'กรุณาเลือกหมวดหมู่เอกสาร', 'is_natural_no_zero' => 'กรุณาเลือกหมวดหมู่เอกสาร']
			],
			'file' => [
				'rules' => 'permit_empty|max_size[file,51200]|ext_in[file,pdf,doc,docx,xls,xlsx,csv,jpg,jpeg,png,webp]',
				'label' => 'ไฟล์',
				'errors' => [
					'max_size' => 'ไฟล์มีขนาดใหญ่เกินกำหนด (ขนาดสูงสุดไม่เกิน 50 MB)',
					'ext_in'   => 'ประเภทไฟล์ไม่ถูกต้อง รองรับเฉพาะ PDF, Word (.doc, .docx), Excel (.xls, .xlsx) หรือ รูปภาพ (.jpg, .png) เท่านั้น'
				]
			]
		]);

		if (!$validate) {
			$errors = $this->validator->getErrors();
			if ($isAjax) {
				return $this->response->setJSON([
					'status' => 'error',
					'message' => implode('<br>', $errors),
					'errors' => $errors
				]);
			}
			return redirect()->back()->withInput()->with('errors', $errors);
		}

		$categoryId = $this->request->getPost('category_id');
		$fiscalYear = (int) ($this->request->getPost('fiscal_year') ?: ($doc['fiscal_year'] ?? getFiscalYear()));
		$updateData = [
			'title' => $this->request->getPost('title'),
			'official_id' => $this->request->getPost('official_id'),
			'fiscal_year' => $fiscalYear,
			'category_id' => $categoryId
		];

		$file = $this->request->getFile('file');
		if ($file && $file->isValid() && !$file->hasMoved()) {
			// If new file uploaded, delete old one and upload new one
			
			// 1. Determine paths
			$category = $catModel->find($categoryId);
			$workgroup = $wgModel->find($category['work_group_id']);
			$remotePath = "{$fiscalYear}/{$workgroup['slug']}/{$category['slug']}";

			// Sanitize filename
			$safeTitle = strtok($updateData['title'], " \n\t"); 
			$rawFilename = ($updateData['official_id'] ? $updateData['official_id'] . '_' : '') . $safeTitle;
			$sanitizedFilename = preg_replace('/[^a-zA-Z0-9_\-\.]/', '', $rawFilename);
			$desiredFilename = $sanitizedFilename . '_' . time() . '.' . $file->getExtension();

			// 2. Delete old file
			$oldCategory = $catModel->find($doc['category_id']);
			$oldWg = $wgModel->find($oldCategory['work_group_id']);
			$oldFyPrefix = !empty($doc['fiscal_year']) ? ($doc['fiscal_year'] . '/') : '';
			$oldRemoteFilePath = "{$oldFyPrefix}{$oldWg['slug']}/{$oldCategory['slug']}/{$doc['filename']}";
			$this->_deleteFileFromRemoteServer($oldRemoteFilePath);

			// 3. Upload new file
			$uploadResult = $this->_uploadFileToRemoteServer($file, $remotePath, $desiredFilename);
			if ($uploadResult['status'] === 'success') {
				$updateData['filename'] = $uploadResult['filename'];
				$updateData['original_name'] = $file->getClientName();
				$updateData['mime'] = $file->getClientMimeType();
				$updateData['size'] = $file->getSize();
			} else {
				if ($isAjax) {
					return $this->response->setJSON([
						'status' => 'error',
						'message' => $uploadResult['message']
					]);
				}
				return redirect()->back()->with('error', $uploadResult['message']);
			}
		}

		$docModel->update($id, $updateData);
		
		// Get work_group_id to stay on the same tab
		$finalCategory = $catModel->find($categoryId);
		$wgId = $finalCategory['work_group_id'] ?? '';

		if ($isAjax) {
			return $this->response->setJSON([
				'status' => 'success',
				'message' => 'บันทึกการแก้ไขข้อมูลเรียบร้อยแล้ว',
				'redirect' => site_url('admin/documents?wg=' . $wgId)
			]);
		}

		return redirect()->to('/admin/documents?wg=' . $wgId)->with('success', 'ปรับปรุงข้อมูลเรียบร้อย');
	}

	// เพิ่ม: ลบไฟล์ (metadata + ไฟล์จริง) โดย id
	public function delete($id = null)
	{
		if (!$id) {
			return redirect()->back()->with('error', 'ไม่ระบุไฟล์ที่จะลบ');
		}

		$docModel = new DocumentModel();
		$catModel = new CategoryModel();
		$wgModel  = new WorkgroupModel();
		$doc = $docModel->find($id);

		if (!$doc) {
			return redirect()->back()->with('error', 'ไม่พบไฟล์ในระบบ');
		}

		// --- Authorization Check ---
		$userStatus = session()->get('status');
		$userWorkGroupId = session()->get('work_group_id');
		$userPersId = session()->get('pers_id');

		if ($userStatus !== 'Super Admin' && $userStatus !== 'Admin') {
			$category = $catModel->find($doc['category_id']);
			$docWorkGroupId = $category['work_group_id'] ?? null;

			// ตรวจสอบความถูกต้อง: เป็นเจ้าของไฟล์ หรือ อยู่ในกลุ่มงานเดียวกัน
			$isOwner = ($doc['uploaded_by'] == $userPersId);
			$isSameGroup = ($docWorkGroupId && $docWorkGroupId == $userWorkGroupId);

			if (!$isOwner && !$isSameGroup) {
				return redirect()->back()->with('error', 'คุณมีสิทธิ์ลบได้เฉพาะไฟล์ที่คุณเพิ่มเอง หรือไฟล์ที่อยู่ในกลุ่มงานที่คุณสังกัดเท่านั้น');
			}
		}
		// --- End Authorization Check ---

		try {
			// สร้าง path ของไฟล์บน remote server จาก slugs
			$category = $catModel->find($doc['category_id']); // Re-fetch for safety, though we have it
			if ($category) {
				$workgroup = $wgModel->find($category['work_group_id']);
				if ($workgroup) {
					$categorySlug = $category['slug'] ?? 'uncategorized';
					$workgroupSlug = $workgroup['slug'] ?? 'unassigned';
					$fyPrefix = !empty($doc['fiscal_year']) ? ($doc['fiscal_year'] . '/') : '';
					
					$remoteFilePath = "{$fyPrefix}{$workgroupSlug}/{$categorySlug}/{$doc['filename']}";

					// สั่งลบไฟล์จาก remote server
					if (!$this->_deleteFileFromRemoteServer($remoteFilePath)) {
						// หากลบไม่สำเร็จ ให้ log ไว้ แต่ยังคงดำเนินการลบข้อมูลใน DB ต่อ
						log_message('warning', 'Failed to delete remote file, but proceeding with DB record deletion: ' . $remoteFilePath);
					}
				} else {
					log_message('warning', 'Could not determine remote path for document ID: ' . $id . '. Workgroup not found.');
				}
			} else {
				log_message('warning', 'Could not determine remote path for document ID: ' . $id . '. Category not found.');
			}

			// Get workgroup ID before deleting for redirect
			$category = $catModel->find($doc['category_id']);
			$wgId = $category['work_group_id'] ?? '';

			// ลบเรคคอร์ดจากฐานข้อมูลเสมอ ไม่ว่าการลบไฟล์ข้างบนจะสำเร็จหรือไม่
			$docModel->delete($id);

			return redirect()->to('/admin/documents?wg=' . $wgId)->with('success', 'ลบไฟล์เรียบร้อยแล้ว');
			
		} catch (\Exception $e) {
			log_message('error', 'Delete failed for id ' . $id . ': ' . $e->getMessage());
			return redirect()->back()->with('error', 'เกิดข้อผิดพลาดขณะลบไฟล์');
		}
	}

	// เพิ่ม: สร้างหมวดหมู่เริ่มต้น 4 หมวด (เรียกอัตโนมัติจาก CLI หรือ admin เมื่อจำเป็น)
	public function seedCategories()
	{
		$cats = [
			['name' => 'ฝ่ายวิชากร', 'slug' => 'academic'],
			['name' => 'บริหารทั่วไป', 'slug' => 'administration'],
			['name' => 'ฝ่ายงบประมาณและแผน', 'slug' => 'budget-plan'],
			['name' => 'บุคลากร', 'slug' => 'human-resources'],
		];

		$model = new \App\Models\CategoryModel();

		$created = [];
		foreach ($cats as $c) {
			$exists = $model->where('slug', $c['slug'])->first();
			if (! $exists) {
				try {
					$model->insert($c);
					$created[] = $c['slug'];
				} catch (\Exception $e) {
					log_message('error', 'seedCategories error: '.$e->getMessage());
				}
			}
		}

		if (empty($created)) {
			return redirect()->back()->with('info', 'หมวดหมู่เริ่มต้นมีอยู่แล้ว');
		}

		return redirect()->back()->with('success', 'สร้างหมวดหมู่เริ่มต้น: '.implode(', ', $created));
	}


}

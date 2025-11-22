<?php namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\DocumentModel;
use App\Models\CategoryModel;
use App\Models\WorkgroupModel;

class AdminDocument extends BaseController
{
	public function upload()
	{
		helper(['form']);
		$wgModel = new WorkgroupModel();
		$data['work_groups'] = $wgModel->orderBy('id', 'ASC')->findAll();
		$data['categories'] = []; // Start with empty categories

		if ($this->request->getMethod() === 'post') {
			$validate = $this->validate([
				'title' => 'required|max_length[255]',
				'official_id' => 'permit_empty|max_length[255]',
				'category_id' => 'required|is_natural_no_zero',
				'file' => [
					'rules' => 'uploaded[file]|max_size[file,5120]|ext_in[file,pdf,doc,docx,jpg,png]',
					'label' => 'ไฟล์'
				]
			]);

			if (!$validate) {
				$data['errors'] = $this->validator->getErrors();
			} else {
				$file = $this->request->getFile('file');

				// ตรวจสอบว่ายังเป็นไฟล์ที่ถูกอัปโหลดอย่างถูกต้อง
				if (! $file || ! $file->isValid() || $file->hasMoved()) {
					$data['errors'] = ['file' => 'ไฟล์ไม่ถูกต้องหรือเกิดข้อผิดพลาดขณะอัปโหลด'];
					echo view('admin/PageAdminDocuments/AdminUpload', $data);
					return;
				}

				// เปลี่ยนจากการสร้างโฟลเดอร์ตรงนี้ให้เรียก helper:
				$targetDir = $this->ensureUploadDir();

				// เพิ่มการตรวจสอบ MIME แบบพื้นฐาน (เสริมจาก validation)
				$allowedMimes = [
					'application/pdf',
					'application/msword',
					'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
					'image/jpeg',
					'image/png'
				];
				$mime = $file->getClientMimeType();
				if (! in_array($mime, $allowedMimes)) {
					$data['errors'] = ['file' => 'ประเภทไฟล์ไม่รองรับ'];
					echo view('admin/PageAdminDocuments/AdminUpload', $data);
					return;
				}

				// ย้ายไฟล์ด้วยชื่อสุ่มและจัดการข้อผิดพลาด
				$newName = $file->getRandomName();
				try {
					$file->move($targetDir, $newName);

					$model = new DocumentModel();
					$model->save([
						'title' => $this->request->getPost('title'),
						'official_id' => $this->request->getPost('official_id'),
						'category_id' => $this->request->getPost('category_id') ?: null,
						'filename' => $newName,
						'original_name' => $file->getClientName(),
						'mime' => $mime,
						'size' => $file->getSize(),
						'uploaded_by' => session()->get('pers_id') // Save the uploader's ID
					]);

					return redirect()->to('/')->with('success','อัปโหลดเรียบร้อย');
				} catch (\Exception $e) {
					// บันทึกข้อผิดพลาดง่าย ๆ (ไม่แสดงรายละเอียดเชิงเทคนิคให้ผู้ใช้)
					log_message('error', 'Upload failed: ' . $e->getMessage());
					$data['errors'] = ['file' => 'เกิดข้อผิดพลาดขณะบันทึกไฟล์ กรุณาลองใหม่'];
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
		echo view('admin/PageAdminDocuments/AdminFiles', $data);
	}

	// เพิ่ม: ดาวน์โหลดไฟล์โดย id (ปลอดภัย ใช้ response->download)
	public function download($id = null)
	{
		if (! $id) {
			return redirect()->back()->with('error', 'ไม่ระบุไฟล์ที่จะดาวน์โหลด');
		}

		$model = new DocumentModel();
		$doc = $model->find($id);
		if (! $doc) {
			return redirect()->back()->with('error', 'ไม่พบไฟล์ในระบบ');
		}

		$path = WRITEPATH . 'uploads/forms/' . $doc['filename'];
		if (! is_file($path)) {
			log_message('error', 'File not found on disk: ' . $path);
			return redirect()->back()->with('error', 'ไฟล์ไม่พร้อมใช้งาน');
		}

		// ใช้ response->download เพื่อบังคับดาวน์โหลด และตั้งชื่อไฟล์ให้ตรงกับ original_name
		return $this->response->download($path, $doc['original_name']);
	}

	// เพิ่ม: ลบไฟล์ (metadata + ไฟล์จริง) โดย id
	public function delete($id = null)
	{
		if (! $id) {
			return redirect()->back()->with('error', 'ไม่ระบุไฟล์ที่จะลบ');
		}

		$model = new DocumentModel();
		$doc = $model->find($id);
		if (! $doc) {
			return redirect()->back()->with('error', 'ไม่พบไฟล์ในระบบ');
		}

		$path = WRITEPATH . 'uploads/forms/' . $doc['filename'];

		try {
			// ลบไฟล์จากดิสก์ (ถ้ามี)
			if (is_file($path)) {
				@unlink($path);
			}

			// ลบเรคคอร์ดจากฐานข้อมูล
			$model->delete($id);

			return redirect()->back()->with('success', 'ลบไฟล์เรียบร้อยแล้ว');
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

	// เพิ่ม: สร้าง/คืนค่าโฟลเดอร์อัปโหลดเดียวกันทุกที่
	private function ensureUploadDir(): string
	{
		$dir = WRITEPATH . 'uploads' . DIRECTORY_SEPARATOR . 'forms' . DIRECTORY_SEPARATOR;
		if (! is_dir($dir)) {
			@mkdir($dir, 0755, true);
			// ถ้าต้องการ บันทึกสิทธิ์หรือ log เมื่อสร้างไม่ได้
			if (! is_dir($dir)) {
				log_message('error', 'Cannot create upload dir: '.$dir);
				throw new \RuntimeException('ไม่สามารถสร้างโฟลเดอร์อัปโหลดได้');
			}
		}
		return $dir;
	}
}

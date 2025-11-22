<?php

namespace App\Controllers\User;

use App\Controllers\BaseController;
use App\Models\DocumentModel;
use App\Models\CategoryModel;
use App\Models\WorkgroupModel;

class UserDocument extends \App\Controllers\BaseController
{
    // หน้าแรก: แสดงรายการทั้งหมด
    public function index()
    {
        $wgModel = new WorkgroupModel();
        $catModel = new CategoryModel();
        $docModel = new DocumentModel();

        // --- Data for Sidebar ---
        $workgroups = $wgModel->orderBy('id', 'ASC')->findAll();
        $sidebarData = [];
        foreach ($workgroups as $wg) {
            $categories = $catModel->where('work_group_id', $wg['id'])->orderBy('name', 'ASC')->findAll();
            $sidebarData[] = [
                'workgroup' => $wg,
                'categories' => $categories
            ];
        }
        $data['sidebarData'] = $sidebarData;

        // --- Data for Main Content ---
        // Fetch all categories that have documents to avoid empty groups
        $allCategories = $catModel
            ->select('tb_doc_categories.id, tb_doc_categories.name, tb_doc_categories.slug')
            ->join('tb_doc_documents', 'tb_doc_documents.category_id = tb_doc_categories.id')
            ->groupBy('tb_doc_categories.id')
            ->findAll();

        $categorizedDocuments = [];
        foreach ($allCategories as $category) {
            $documents = $docModel->where('category_id', $category['id'])
                                       ->orderBy('created_at', 'DESC')
                                       ->findAll();
            if (!empty($documents)) {
                $categorizedDocuments[] = [
                    'category' => $category,
                    'documents' => $documents
                ];
            }
        }
        $data['categorizedDocuments'] = $categorizedDocuments;
        $data['activeCategory'] = null; // No active category on the main page

        return view('user/documents/UserDocumentsIndex', $data);
    }

    // ดูเฉพาะหมวดหมู่ (slug)
    public function category($slug)
    {
        $wgModel = new WorkgroupModel();
        $catModel = new CategoryModel();
        $docModel = new DocumentModel();

        // --- Data for Sidebar (same as index) ---
        $workgroups = $wgModel->orderBy('id', 'ASC')->findAll();
        $sidebarData = [];
        foreach ($workgroups as $wg) {
            $categories = $catModel->where('work_group_id', $wg['id'])->orderBy('name', 'ASC')->findAll();
            $sidebarData[] = [
                'workgroup' => $wg,
                'categories' => $categories
            ];
        }
        $data['sidebarData'] = $sidebarData;

        // --- Data for Main Content ---
        $cat = $catModel->getBySlug($slug);
        if (!$cat) {
            return redirect()->to('/')->with('error', 'ไม่พบหมวดหมู่');
        }

        $documents = $docModel->where('category_id', $cat['id'])
                                   ->orderBy('created_at', 'DESC')
                                   ->paginate(12);

        $data['categorizedDocuments'] = [
            [
                'category' => $cat,
                'documents' => $documents
            ]
        ];
        $data['pager'] = $docModel->pager;
        $data['activeCategory'] = $cat;

        return view('user/documents/UserDocumentsIndex', $data);
    }

    // ดาวน์โหลดไฟล์
    public function download($id)
    {
        $model = new DocumentModel();
        $doc = $model->find($id);
        if (!$doc) {
            return redirect()->back()->with('error', 'ไม่พบไฟล์');
        }
        $path = WRITEPATH . 'uploads/forms/' . $doc['filename'];
        if (!is_file($path)) {
            log_message('error', 'File not found: ' . $path);
            return redirect()->back()->with('error', 'ไฟล์ไม่พร้อมใช้งาน');
        }
        return $this->response->download($path, $doc['original_name']);
    }
}

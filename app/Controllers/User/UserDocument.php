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

    // ดาวน์โหลดไฟล์ (เปลี่ยนเป็น redirect เพื่อเปิดในแท็บใหม่)
    public function download($id)
    {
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
}

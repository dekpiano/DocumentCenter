<?php namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\WorkgroupModel;
use CodeIgniter\Database\Exceptions\DatabaseException;

class AdminCategory extends BaseController
{
    public function __construct()
    {
        helper(['form', 'text']);
    }

    /**
     * Display a list of categories, grouped by work group.
     */
    public function index()
    {
        $catModel = new CategoryModel();
        $wgModel = new WorkgroupModel();

        // Fetch all categories with their associated work group name
        $categories = $catModel
            ->select('tb_doc_categories.*, tb_doc_work_groups.name as work_group_name')
            ->join('tb_doc_work_groups', 'tb_doc_work_groups.id = tb_doc_categories.work_group_id', 'left')
            ->orderBy('tb_doc_work_groups.name, tb_doc_categories.name', 'ASC')
            ->findAll();

        // Group categories by work group
        $grouped_categories = [];
        foreach ($categories as $cat) {
            $work_group_name = $cat['work_group_name'] ?? 'Unassigned';
            $grouped_categories[$work_group_name][] = $cat;
        }

        $data['grouped_categories'] = $grouped_categories;
        return view('admin/PageAdminCategories/AdminIndex', $data);
    }

    /**
     * Display the form to create a new category.
     */
    public function create()
    {
        $wgModel = new WorkgroupModel();
        $data['work_groups'] = $wgModel->orderBy('name', 'ASC')->findAll();
        $data['category'] = null; // No category data for creation
        return view('admin/PageAdminCategories/AdminForm', $data);
    }

    /**
     * Process the form submission and store a new category.
     */
    public function store()
    {
        $catModel = new CategoryModel();

        // If slug is empty, generate from name
        if (empty($this->request->getPost('slug'))) {
            helper('text'); // For url_title
            $_POST['slug'] = url_title($this->request->getPost('name'), '-', true);
        }

        // Validate input
        $rules = [
            'work_group_id' => 'required|is_natural_no_zero',
            'name' => 'required|max_length[255]',
            'slug' => 'required|max_length[255]|is_unique[tb_doc_categories.slug]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            $catModel->insert([
                'work_group_id' => $this->request->getPost('work_group_id'),
                'name' => $this->request->getPost('name'),
                'slug' => $this->request->getPost('slug'),
            ]);
            return redirect()->to(site_url('admin/categories'))->with('success', 'เพิ่มประเภทเอกสารเรียบร้อยแล้ว');
        } catch (DatabaseException $e) {
            log_message('error', 'Category store error: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'เกิดข้อผิดพลาดในการบันทึกข้อมูล: ' . $e->getMessage());
        }
    }

    /**
     * Display the form to edit an existing category.
     */
    public function edit($id = null)
    {
        $catModel = new CategoryModel();
        $category = $catModel->find($id);

        if (! $category) {
            return redirect()->to(site_url('admin/categories'))->with('error', 'ไม่พบประเภทเอกสาร');
        }

        $wgModel = new WorkgroupModel();
        $data['work_groups'] = $wgModel->orderBy('name', 'ASC')->findAll();
        $data['category'] = $category;
        return view('admin/PageAdminCategories/AdminForm', $data);
    }

    /**
     * Process the form submission and update an existing category.
     */
    public function update($id = null)
    {
        $catModel = new CategoryModel();
        $category = $catModel->find($id);

        if (! $category) {
            return redirect()->to(site_url('admin/categories'))->with('error', 'ไม่พบประเภทเอกสาร');
        }

        // If slug is empty, generate from name
        if (empty($this->request->getPost('slug'))) {
            helper('text'); // For url_title
            $_POST['slug'] = url_title($this->request->getPost('name'), '-', true);
        }

        // Validate input
        $rules = [
            'work_group_id' => 'required|is_natural_no_zero',
            'name' => 'required|max_length[255]',
            'slug' => "required|max_length[255]|is_unique[tb_doc_categories.slug,id,{$id}]", // Exclude current ID from unique check
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            $catModel->update($id, [
                'work_group_id' => $this->request->getPost('work_group_id'),
                'name' => $this->request->getPost('name'),
                'slug' => $this->request->getPost('slug'),
            ]);
            return redirect()->to(site_url('admin/categories'))->with('success', 'แก้ไขประเภทเอกสารเรียบร้อยแล้ว');
        } catch (DatabaseException $e) {
            log_message('error', 'Category update error: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'เกิดข้อผิดพลาดในการบันทึกข้อมูล: ' . $e->getMessage());
        }
    }

    /**
     * Delete a category.
     */
    public function delete($id = null)
    {
        $catModel = new CategoryModel();
        $category = $catModel->find($id);

        if (! $category) {
            return redirect()->to(site_url('admin/categories'))->with('error', 'ไม่พบประเภทเอกสาร');
        }

        try {
            $catModel->delete($id);
            return redirect()->to(site_url('admin/categories'))->with('success', 'ลบประเภทเอกสารเรียบร้อยแล้ว');
        } catch (DatabaseException $e) {
            log_message('error', 'Category delete error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'เกิดข้อผิดพลาดในการลบข้อมูล: ' . $e->getMessage());
        }
    }
}

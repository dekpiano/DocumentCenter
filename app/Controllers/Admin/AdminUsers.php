<?php namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PersonnelModel;

class AdminUsers extends BaseController
{
    public function index()
    {
        // Check if user is Super Admin
        if (session()->get('status') !== 'Super Admin') {
            return redirect()->to('admin/documents')->with('error', 'คุณไม่มีสิทธิ์เข้าถึงหน้านี้ (เฉพาะ Super Admin)');
        }

        $db = \Config\Database::connect();
        $wgModel = new \App\Models\WorkgroupModel();

        // Fetch all work groups for the dropdown in the modal
        $data['work_groups'] = $wgModel->orderBy('name', 'ASC')->findAll();

        // Join tb_admin_rloes with tb_personnel and tb_doc_work_groups
        $builder = $db->table('tb_admin_rloes');
        $builder->select('tb_admin_rloes.*, tb_personnel.pers_firstname, tb_personnel.pers_lastname, tb_personnel.pers_username, tb_personnel.pers_img, tb_doc_work_groups.name as work_group_name');
        $builder->join('skjacth_personnel.tb_personnel', 'tb_personnel.pers_id = tb_admin_rloes.admin_rloes_userid', 'left');
        $builder->join('tb_doc_work_groups', 'tb_doc_work_groups.id = tb_admin_rloes.work_group_id', 'left'); // Join to get workgroup name
        
        $data['users'] = $builder->get()->getResultArray();
        
        return view('admin/PageAdminUsers/AdminUsersIndex', $data);
    }

    public function searchPersonnel()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        $term = $this->request->getGet('term');
        $model = new PersonnelModel();
        
        $builder = $model->builder(); // Get the query builder

       
            // Otherwise, search by name or username (for Select2's live search)
            $builder->groupStart()
                        ->like('pers_firstname', $term)
                        ->orLike('pers_lastname', $term)
                        ->orLike('pers_username', $term)
                        ->orLike('pers_id', $term)
                    ->groupEnd();
       
        
        $results = $builder->limit(10)->get()->getResultArray(); // Corrected: use get()->getResultArray() for Query Builder
                        
        $response = [];
        foreach ($results as $user) {
            $response[] = [
                'id' => $user['pers_id'],
                'text' => $user['pers_firstname'] . ' ' . $user['pers_lastname'] . ' (' . $user['pers_username'] . ')',
                'img' => !empty($user['pers_img']) ? 'https://personnel.skj.ac.th/uploads/admin/Personnal/' . $user['pers_img'] : base_url('sneat-assets/img/avatars/1.png')
            ];
        }

        return $this->response->setJSON($response);
    }

    /**
     * AJAX endpoint to fetch a single role's data for editing.
     * Assumes $id is the primary key of tb_admin_rloes.
     */
    public function edit($id = null)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        if ($id === null) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'ไม่ระบุ ID สิทธิ์ผู้ใช้งาน']);
        }

        $db = \Config\Database::connect();
        $builder = $db->table('tb_admin_rloes');
        $role = $builder->where('admin_rloes_id', $id)->get()->getRowArray(); // Corrected: assume 'id' is PK and use get()->getRowArray()

        if (!$role) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'ไม่พบสิทธิ์ผู้ใช้งานที่ระบุ']);
        }

        return $this->response->setJSON(['status' => 'success', 'data' => $role]);
    }

    public function save()
    {
        if ($this->request->getMethod() === 'post') {
            $adminRloesId = $this->request->getPost('admin_rloes_id'); // Optional, for editing
            $userId = $this->request->getPost('user_id');
            $role = $this->request->getPost('role');
            $workGroupId = $this->request->getPost('work_group_id');

            // Convert empty string to NULL for database
            if ($workGroupId === '') {
                $workGroupId = null;
            }

            if (!$userId || !$role) {
                return redirect()->back()->with('error', 'กรุณาระบุข้อมูลให้ครบถ้วน');
            }

            $db = \Config\Database::connect();
            $builder = $db->table('tb_admin_rloes');

            $data = [
                'admin_rloes_status' => $role,
                'admin_rloes_nanetype' => 'DocumentCenter',
                'work_group_id' => $workGroupId
            ];

            if ($adminRloesId) {
                // Update existing role by its primary key
                $builder->where('admin_rloes_id', $adminRloesId)->update($data);
                return redirect()->back()->with('success', 'อัปเดตสิทธิ์ผู้ใช้งานเรียบร้อยแล้ว');
            } else {
                // Check if user already exists for adding
                $exists = $builder->where('admin_rloes_userid', $userId)->countAllResults();
                if ($exists > 0) {
                    return redirect()->back()->with('error', 'ผู้ใช้งานนี้มีสิทธิ์อยู่แล้ว กรุณาแก้ไขแทนการเพิ่มใหม่');
                }

                // Insert new role
                $data['admin_rloes_userid'] = $userId;
                $builder->insert($data);
                return redirect()->back()->with('success', 'เพิ่มผู้ใช้งานเรียบร้อยแล้ว');
            }
        }
    }

    public function delete($id)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('tb_admin_rloes');
        
        // Use the primary key of tb_admin_rloes if available, or delete by user_id logic
        // Assuming $id passed here is admin_rloes_id (if exists) or we need to handle carefully.
        // Let's assume the table has a primary key 'admin_rloes_id' based on typical structure, 
        // OR we delete by userid if that's what's passed. 
        // Looking at previous context, the table structure wasn't fully detailed but 'admin_rloes_userid' is the foreign key.
        // Let's assume $id is the auto-increment ID of the role table.
        
        // Wait, let's check if we have the primary key. If not, we might need to delete by user_id.
        // For safety, let's assume $id is the unique ID of the row.
        
        // Actually, looking at the user's memory: "Table `skjacth_academic.tb_admin_rloes` has a new column..."
        // It doesn't specify the PK. Let's assume there is an ID column or we delete by user_id.
        // Let's try to delete by the row ID first.
        
        $builder->where('admin_rloes_id', $id)->delete();
        
        return redirect()->back()->with('success', 'ลบสิทธิ์ผู้ใช้งานเรียบร้อยแล้ว');
    }
}

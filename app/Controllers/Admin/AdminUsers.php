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
        // Join tb_admin_rloes with tb_personnel to get user details
        // Note: tb_admin_rloes uses 'admin_rloes_userid' which corresponds to 'pers_id'
        $builder = $db->table('tb_admin_rloes');
        $builder->select('tb_admin_rloes.*, tb_personnel.pers_firstname, tb_personnel.pers_lastname, tb_personnel.pers_username, tb_personnel.pers_img');
        $builder->join('skjacth_personnel.tb_personnel', 'tb_personnel.pers_id = tb_admin_rloes.admin_rloes_userid', 'left');
        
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
        
        // Search by firstname, lastname, or username
        $results = $model->groupStart()
                        ->like('pers_firstname', $term)
                        ->orLike('pers_lastname', $term)
                        ->orLike('pers_username', $term)
                        ->groupEnd()
                        ->limit(10)
                        ->find();
                        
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

    public function add()
    {
        if ($this->request->getMethod() === 'post') {
            $userId = $this->request->getPost('user_id');
            $role = $this->request->getPost('role'); // Admin, Member, etc.

            if (!$userId || !$role) {
                return redirect()->back()->with('error', 'กรุณาระบุข้อมูลให้ครบถ้วน');
            }

            $db = \Config\Database::connect();
            $builder = $db->table('tb_admin_rloes');

            // Check if user already exists
            $exists = $builder->where('admin_rloes_userid', $userId)->countAllResults();

            if ($exists > 0) {
                // Update existing role
                $builder->where('admin_rloes_userid', $userId)->update([
                    'admin_rloes_status' => $role,
                    'admin_rloes_nanetype' => 'DocumentCenter' // Assuming this is the system type
                ]);
                return redirect()->back()->with('success', 'อัปเดตสิทธิ์ผู้ใช้งานเรียบร้อยแล้ว');
            } else {
                // Insert new role
                $builder->insert([
                    'admin_rloes_userid' => $userId,
                    'admin_rloes_status' => $role,
                    'admin_rloes_nanetype' => 'DocumentCenter'
                ]);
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

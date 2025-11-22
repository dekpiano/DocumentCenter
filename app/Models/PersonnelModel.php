<?php

namespace App\Models;

use CodeIgniter\Model;

class PersonnelModel extends Model
{
    protected $DBGroup          = 'personnel'; // Use the 'personnel' database group
    protected $table            = 'tb_personnel';
    protected $primaryKey       = 'pers_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'login_oauth_uid', 'updated_at', 'pers_prefix', 'pers_firstname', 'pers_lastname',
        'pers_id_card', 'pers_nickname', 'pers_britday', 'pers_address', 'pers_phone',
        'pers_nationality', 'pers_race', 'pers_religion', 'pers_marital_status', 'pers_blood_type',
        'pers_department', 'pers_position', 'pers_groupleade', 'pers_numberGroup', 'pers_learning',
        'pers_workother_id', 'pers_academic', 'pers_facebook', 'pers_instagram', 'pers_youtube',
        'pers_line', 'pers_twitter', 'pers_username', 'pers_password', 'pers_changepassword',
        'pers_status', 'pers_img', 'pers_dataUpdate', 'pers_userEdit'
    ];

    // Dates
    protected $useTimestamps = false; // The table doesn't seem to have created_at/updated_at by default
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at'; // Adjust if your table uses different column names
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    /**
     * Finds a personnel record by username.
     *
     * @param string $username
     * @return array|null
     */
    public function findByUsername(string $username): ?array
    {
        return $this->where('pers_username', $username)->first();
    }
}

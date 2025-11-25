<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class WorkGroupSeeder extends Seeder
{
    public function run()
    {
        // First, truncate the table to avoid duplicate entries if seeder is run multiple times
        $this->db->table('tb_doc_work_groups')->truncate();

        $data = [
            [
                'name' => 'กลุ่มงานบริหารวิชาการ',
                'slug' => 'academic-affairs'
            ],
            [
                'name' => 'กลุ่มงานบริหารงบประมาณ แผนและประกันคุณภาพการศึกษา',
                'slug' => 'budget-planning-quality-assurance'
            ],
            [
                'name' => 'กลุ่มงานบริหารงานบุคคล',
                'slug' => 'human-resource-management'
            ],
            [
                'name' => 'กลุ่มงานบริหารทั่วไป',
                'slug' => 'general-administration'
            ],
        ];

        // Using Query Builder
        $this->db->table('tb_doc_work_groups')->insertBatch($data);
    }
}
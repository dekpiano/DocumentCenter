<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class WorkGroupSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['name' => 'กลุ่มงานบริหารวิชาการ'],
            ['name' => 'กลุ่มงานบริหารงบประมาณ แผนและประกันคุณภาพการศึกษา'],
            ['name' => 'กลุ่มงานบริหารงานบุคคล'],
            ['name' => 'กลุ่มงานบริหารทั่วไป'],
        ];

        // Using Query Builder
        $this->db->table('tb_doc_work_groups')->insertBatch($data);
    }
}
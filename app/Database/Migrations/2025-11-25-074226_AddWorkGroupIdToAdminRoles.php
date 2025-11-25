<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddWorkGroupIdToAdminRoles extends Migration
{
    public function up()
    {
        $fields = [
            'work_group_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
        ];
        $this->forge->addColumn('tb_admin_rloes', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('tb_admin_rloes', 'work_group_id');
    }
}
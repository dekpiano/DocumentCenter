<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddSlugToWorkGroups extends Migration
{
    public function up()
    {
        $fields = [
            'slug' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => false,
                'after'      => 'name', // Place it after the 'name' column
            ],
        ];
        $this->forge->addColumn('tb_doc_work_groups', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('tb_doc_work_groups', 'slug');
    }
}
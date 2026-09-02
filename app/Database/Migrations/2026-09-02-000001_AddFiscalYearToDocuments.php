<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddFiscalYearToDocuments extends Migration
{
    public function up()
    {
        $fields = [
            'fiscal_year' => [
                'type'       => 'INT',
                'constraint' => 4,
                'null'       => true,
                'after'      => 'official_id',
            ],
        ];

        $this->forge->addColumn('tb_doc_documents', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('tb_doc_documents', 'fiscal_year');
    }
}

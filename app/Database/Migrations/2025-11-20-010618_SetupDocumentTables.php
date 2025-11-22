<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class SetupDocumentTables extends Migration
{
    public function up()
    {
        // --- TABLE CREATION ---

        // 1. Work Groups Table
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name' => ['type' => 'VARCHAR', 'constraint' => '255'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('tb_doc_work_groups');

        // 2. Categories Table (without foreign key yet)
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'work_group_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'name' => ['type' => 'VARCHAR', 'constraint' => '255'],
            'slug' => ['type' => 'VARCHAR', 'constraint' => '255'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('slug');
        $this->forge->createTable('tb_doc_categories');

        // 3. Documents Table (without foreign key yet)
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'category_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'title' => ['type' => 'VARCHAR', 'constraint' => '255'],
            'official_id' => ['type' => 'VARCHAR', 'constraint' => '255', 'null' => true],
            'filename' => ['type' => 'VARCHAR', 'constraint' => '255'],
            'original_name' => ['type' => 'VARCHAR', 'constraint' => '255'],
            'mime' => ['type' => 'VARCHAR', 'constraint' => '100'],
            'size' => ['type' => 'INT', 'constraint' => 11],
            'description' => ['type' => 'TEXT', 'null' => true],
            'uploaded_by' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('tb_doc_documents');
        
        // --- FOREIGN KEY CREATION ---
        // Now add constraints to the existing tables. This is often more reliable.
        $this->forge->addForeignKey('work_group_id', 'tb_doc_work_groups', 'id', 'CASCADE', 'CASCADE');
        $this->forge->processIndexes('tb_doc_categories');

        $this->forge->addForeignKey('category_id', 'tb_doc_categories', 'id', 'CASCADE', 'CASCADE');
        $this->forge->processIndexes('tb_doc_documents');
    }

    public function down()
    {
        // It's good practice to drop foreign keys before tables if possible,
        // but dropping tables in reverse order of creation usually handles this.
        $this->forge->dropTable('tb_doc_documents', true, true); // cascade drops
        $this->forge->dropTable('tb_doc_categories', true, true);
        $this->forge->dropTable('tb_doc_work_groups', true, true);
    }
}

<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCategorie extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'nom' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('categorie');
    }

    public function down()
    {
        $this->forge->dropTable('categorie');
    }
}
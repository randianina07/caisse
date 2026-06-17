<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProduits extends Migration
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
            'designation' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
            ],
            'id_categorie' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'prix' => [
                'type' => 'DECIMAL',
                'constraint' => '10,2',
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('id_categorie', 'categorie', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('produits');
    }

    public function down()
    {
        $this->forge->dropTable('produits');
    }
}
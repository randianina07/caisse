<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateStock extends Migration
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
            'id_produit' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'type_mouvement' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
            ],
            'quantite' => [
                'type' => 'INT',
                'constraint' => 11,
            ],
            'date' => [
                'type' => 'DATETIME',
                'default' => 'CURRENT_TIMESTAMP',
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('id_produit', 'produits', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('stock');
    }

    public function down()
    {
        $this->forge->dropTable('stock');
    }
}
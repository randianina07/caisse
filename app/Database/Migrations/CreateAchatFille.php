<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAchatFille extends Migration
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
            'id_achat' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'id_produit' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'quantite' => [
                'type' => 'INT',
                'constraint' => 11,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('id_achat', 'achat', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('id_produit', 'produits', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('achat_fille');
    }

    public function down()
    {
        $this->forge->dropTable('achat_fille');
    }
}
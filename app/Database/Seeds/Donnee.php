<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class Donnee extends Seeder
{
    public function run()
    {
        $this->db->table('user')->insertBatch([
            [
                'nom' => 'caissier1',
                'password' => password_hash('caissier1', PASSWORD_DEFAULT),
            ],
            [
                'nom' => 'caissier2',
                'password' => password_hash('caissier2', PASSWORD_DEFAULT),
            ],
        ]);

        $this->db->table('caisse')->insertBatch([
            [
                'numero_caisse' => 'Caisse 1',
            ],
            [
                'numero_caisse' => 'Caisse 2',
            ],
        ]);

        $this->db->table('categorie')->insertBatch([
            [
                'nom' => 'Vetements',
            ],
            [
                'nom' => 'Accessoires',
            ],
        ]);

        $this->db->table('produits')->insertBatch([
            [
                'designation' => 'Pull',
                'id_categorie' => 1,
                'prix' => 50000.00,
            ],
            [
                'designation' => 'T-shirt',
                'id_categorie' => 1,
                'prix' => 25000.00,
            ],
            [
                'designation' => 'Pantalon',
                'id_categorie' => 1,
                'prix' => 40000.00,
            ],
            [
                'designation' => 'Ceinture',
                'id_categorie' => 2,
                'prix' => 15000.00,
            ],
            [
                'designation' => 'Chapeau',
                'id_categorie' => 2,
                'prix' => 20000.00,
            ],
        ]);
    }
}
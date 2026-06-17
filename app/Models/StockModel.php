<?php

namespace App\Models;

use CodeIgniter\Model;

class StockModel extends Model{
      protected $table = 'stock';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;

        protected $allowedFields = [
        'id_produit',
        'type_mouvement',
        'quantite',
        'date'
    ];
}
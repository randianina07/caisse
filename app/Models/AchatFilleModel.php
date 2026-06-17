<?php

namespace App\Models;

use CodeIgniter\Model;

class AchatModel extends Model{
      protected $table = 'achat_fille';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;

        protected $allowedFields = [
        'id_achat',
        'id_produit',
        'quantite'
    ];
}
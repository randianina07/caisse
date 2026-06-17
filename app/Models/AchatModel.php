<?php

namespace App\Models;

use CodeIgniter\Model;

class AchatModel extends Model{
      protected $table = 'achat';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;

        protected $allowedFields = [
        'id_caisse',
        'date_achat',
        'id_user'
    ];
}
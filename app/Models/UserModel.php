<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model{
       protected $table = 'user';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;

        protected $allowedFields = [
        'nom',
        'password'
    ];
     protected $validationRules = [
        'nom' => "required|regex_match[/^[A-Za-zÀ-ÖØ-öø-ÿ' -]{2,255}$/]|max_length[255]",
        'password' => 'required|min_length[6]'
    ];

    protected $validationMessages = [
        'nom' => [
            'required' => 'Le nom est requis',
            'regex_match' => 'Le nom contient des caractères invalides',
            'max_length' => 'Le nom ne peut pas dépasser 255 caractères',
        ],
        'password' => [
            'required' => 'Le mot de passe est requis',
            'min_length' => 'Le mot de passe doit contenir au moins 6 caractères',
        ],
    ];
        protected $beforeInsert = ['hashPassword'];
       protected $beforeUpdate = ['hashPassword'];

    protected function hashPassword(array $data)
    {
        if (isset($data['data']['password'])) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
        }
        return $data;
    }


}
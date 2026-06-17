<?php

namespace App\Controllers;

class Achat extends BaseController
{
    public function accueil()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }
   
    $caisseModel = new CaisseModel();
    $data['caisses'] = $caisseModel->findAll();

        $data['caisses'] = $caisses;

    
        return view('accueil', $data);
    }

    public function choisir_caisse()
    {
        $caisseId = $this->request->getPost('caisse_id');

        if ($caisseId) {
            $db      = \Config\Database::connect();
            $builder = $db->table('caisse');
            
            $caisse = $builder->where('id', $caisseId)->get()->getRow();

            if ($caisse) {
                session()->set([
                    'caisse_id'     => $caisse->id,
                    'numero_caisse' => $caisse->numero_caisse 
                ]);

                session()->setFlashdata('success', 'Bienvenue sur la ' . $caisse->numero);
                return redirect()->to('/achat/saisie');
            }
        }

        session()->setFlashdata('error', 'Veuillez sélectionner une caisse valide.');
        return redirect()->to('/achat/accueil');
    }
}
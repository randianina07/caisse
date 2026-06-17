<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function loginForm()
    {
        return view('auth/login');
    }

    public function login()
    {
        
        if ($this->request->is('post')) {
            $nom        = $this->request->getPost('nom'); 
            $motDePasse = $this->request->getPost('mot_de_passe');

            $userModel = new UserModel();

            $user = $userModel->where('nom', $nom)->first();

           
            if ($user && password_verify($motDePasse, $user['password'])) {
                
                session()->set([
                    'user_id'   => $user['id'],
                    'nom'       => $user['nom'],
                    'logged_in' => true,
                ]);

                return redirect()->to('/achat/accueil'); 
            }

            
            return redirect()->back()->with('error', 'Identifiants invalides.');
        }

        return redirect()->to('/auth/login');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/auth/login');
    }
}
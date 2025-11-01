<?php

namespace App\Controllers\AdminControllers;


use App\Controllers\BaseController; 
use App\Models\UserModel;//important to use the model

class AuthController extends BaseController
{

   
 public function login()
    {
        $session = session();
        $userModel = new UserModel();

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $user = $userModel->where('email', $email)->first();

        if ($user && password_verify($password, $user['password'])) {
            $sessionData = [
                'user_id' => $user['id'],
                'user_name' => $user['name'],
                'user_email' => $user['email'],
                'user_role' => $user['role'],
                'is_logged_in' => true,
            ];
            $session->set($sessionData);

            return redirect()->to(site_url('Triovista/dashboard'));
        } else {
            return redirect()->back()->with('error', 'Invalid email or password');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/Triovista/login');
    }
}

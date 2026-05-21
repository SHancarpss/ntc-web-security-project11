<?php

namespace App\Controllers;

class Login extends BaseController
{
    /**
     * Shows the Login Form
     */
    public function index()
    {
        return view('login_view');
    }

    /**
     * Handles the "Check-in" logic (Authentication)
     */
    public function authenticate()
    {
        $session = session();
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $db = \Config\Database::connect();
        

        $user = $db->table('users')->where('email', $email)->get()->getRow();

        
        if ($user && password_verify($password, $user->password)) {
            
            
            $session->set([
                'isLoggedIn' => true,
                'role'       => $user->role, 
                'email'      => $user->email,
            ]);

            return redirect()->to('/dashboard');
        } else {
            
            return redirect()->to('/login')->with('msg', 'Invalid Email or Password');
        }
    }


    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }

}
<?php

namespace App\Controllers;

use App\Models\UserModel;

class Signup extends BaseController
{
    public function index()
    {
        // This shows the signup form
        return view('signup_view');
    }

    public function register()
    {
        $userModel = new UserModel();

        // This is the data we are sending to the database
        $data = [
            'email'    => $this->request->getPost('email'),
            
            // THE SECURITY PART: Scrambling the password
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            
            'role'     => 'user' // Every new person starts as a regular 'user'
        ];

        // This saves the data using the Model we made in Step 1
        $userModel->insert($data);

        // Send them to the login page with a success message
        return redirect()->to('/login')->with('msg', 'Registration Successful! You can now login.');
    }
}
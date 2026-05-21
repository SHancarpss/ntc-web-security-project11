<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        $session = session();

        // The Bouncer Check (from your professor's screenshot)
        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        // If they are logged in, show this:
        return "<h1>Welcome to the Secret Dashboard!</h1> 
                <p>You are successfully logged in.</p>
                <a href='" . base_url('logout') . "'>Logout</a>";
    }
}
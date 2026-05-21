<?php

namespace App\Controllers;

class Admin extends BaseController
{
    public function index()
    {
        $session = session();

        // 1. THE GATEKEEPER: Verify the 'isLoggedIn' pass AND the 'admin' role
        if (!$session->get('isLoggedIn') || $session->get('role') !== 'admin') {
            
            // We use base_url() here to ensure the link never breaks
            $loginLink = base_url('login');

            return "
                <div style='text-align: center; margin-top: 50px; font-family: Arial, sans-serif;'>
                    <h1 style='color: #d9534f;'>🚫 Access Denied</h1>
                    <p>You do not have the <b>Admin</b> permissions required to view this page.</p>
                    <hr style='width: 300px;'>
                    <a href='{$loginLink}' style='color: #0275d8; text-decoration: none;'>← Return to Login</a>
                </div>
            ";
        }

        // 2. THE SECRET AREA: Only authorized Admins see this
        return "
            <div style='text-align: center; margin-top: 50px; font-family: Arial, sans-serif;'>
                <h1 style='color: #5cb85c;'>🔓 Welcome to the Hashed Admin Area!</h1>
                <p>Status: <b>Authorized Admin</b> (" . esc($session->get('email')) . ")</p>
                <br>
                <a href='" . base_url('logout') . "' style='color: #d9534f;'>Logout</a>
            </div>
        ";
    }
}
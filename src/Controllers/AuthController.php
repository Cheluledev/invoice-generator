<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\View;
use App\Models\User;

class AuthController
{
    public function showLogin():void
    {
        View::render('auth/login', [], false);
    }
    public function login():void
    {
        $username = trim((string) ($_POST['username'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        $user = User::findByUsername($username);
        
        if($user !==null && password_verify($password, $user['password_hash'])){
            Auth::login($user['id'],$user['$username']);
            header('Location: /invoices');
            exit();
        }

        View::render('auth/login',['error' => 'Invalid username or password.'],false);
    }
    
    public function logout():void 
    {
        Auth::logout();
        header('Location: /login');
        exit();
    }
}

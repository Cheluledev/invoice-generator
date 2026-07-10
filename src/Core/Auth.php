<?php
declare(strict_types=1);
namespace App\core;

class Auth {

    public static function check(): bool
    {
        return isset($_SESSION['user_id']);
    }

    public static function login(int $userId, string $username): void {
        $_SESSION['user_id']=$userId;
        $_SESSION['username']=$username;
    }

    public static function logout():void 
    {
        $_SESSION = [];
        session_destroy();
    }

    public static function username():?string 
    {
        return $_SESSION['username'] ?? null;
    }
}
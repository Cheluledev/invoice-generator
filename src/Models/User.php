<?php

declare(strict_types=1);

namespace App\Models;

use App\core\Database;
use PDO;

class User
{
    public static function findByUsername(string $username): ?array {

        $query = 'SELECT * FROM users WHERE username = :username;';
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare($query);
        $stmt->execute(['username'=>$username]);
        $user=$stmt->fetch(PDO::FETCH_ASSOC);

        return $user ?: null;
    }
}
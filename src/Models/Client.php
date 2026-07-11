<?php

declare(strict_types=1);

namespace App\Models;

use App\core\Database; 
use PDO;

class Client {
    public static function all():array {
        $query = 'SELECT * FROM clients ORDER BY last_name ASC, first_name ASC;';
        $pdo = Database::getConnection();
        $stmt = $pdo->query($query);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public static function find(int $id):array
    {
        $pdo = Database::getConnection();
        $query = 'SELECT * FROM clients WHERE id=:id;';
        $stmt=$pdo->prepare($query);
        $stmt->execute(['id',$id]);
        $client = $stmt->fetch(PDO::FETCH_ASSOC);

        return $client ?: null;
    }

    public static function create(array $data): int
    {
        $pdo = Database::getConnection();
        $query = 'INSERT INTO clients (first_name,last_name,email,address) VALUES (:first_name,:last_name,:email,:address)';
        $stmt = $pdo->prepare($query);
        $stmt->execute([
            'first_name'=>$data['first_name'],
            'last_name'=>$data['last_name'],
            'email'=>$data['email'] ?? null,
            'address'=>$data['address'] ?? null,
        ]);
        return (int) $pdo->lastInsertId();
    }
}

<?php

declare(strict_types=1);

namespace App\Models;

use App\core\Database; 
use PDO;

class Client {
    public static function all():array {
        $query = 'SELECT * FROM clients ORDER BY name ASC;';
        $pdo = Database::getConnection();
        $stmt = $pdo->query($query);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);

    }
}

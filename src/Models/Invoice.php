<?php

declare(strict_types=1);

namespace App\Models;

use App\core\Database;
use PDO;
use Throwable;

Class Invoice
{
    public static function all(): array {

        $pdo = Database::getConnection();
        $query = 'SELECT invoices.*, clients.name AS client_name,
                    (SELECT COALESCE(SUM(quantity * unit_price), 0)
                       FROM invoice_items
                      WHERE invoice_items.invoice_id = invoices.id) AS total
               FROM invoices
               JOIN clients ON clients.id = invoices.client_id
              ORDER BY invoices.created_at DESC;';
        $stmt = $pdo->query($query);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function find(int $id): ?array 
    {
        $pdo = Database::getConnection();
        
    }
}
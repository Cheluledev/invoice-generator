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
        $query = 'SELECT invoices.*, CONCAT(clients.first_name, \' \', clients.last_name) AS client_name, (SELECT COALESCE(SUM(quantity * unit_price), 0) FROM invoice_items WHERE invoice_items.invoice_id = invoices.id) AS total FROM invoices JOIN clients ON clients.id = invoices.client_id ORDER BY invoices.created_at DESC;';

        $stmt = $pdo->query($query);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function find(int $id): ?array 
    {
        $pdo = Database::getConnection();
        $query = 'SELECT invoices.*, CONCAT(clients.first_name, \' \', clients.last_name) AS client_name, clients.email AS client_email, clients.address AS client_address FROM invoices JOIN clients ON clients.id=invoices.client_id WHERE invoices.id=:id';
        $stmt = $pdo->prepare($query);
        $stmt->execute(['id'=>$id]);
        $invoice = $stmt->fetch(PDO::FETCH_ASSOC);

        if($invoice ===false){
            return null;
        }

        $itemsStmt = $pdo->prepare('SELECT * FROM invoice_items WHERE invoice_id = :id');
        $itemsStmt->execute(['id'=>$id]);
        $invoice['items'] = $itemsStmt->fetchAll(PDO::FETCH_ASSOC);

        return $invoice;
    }

    public static function nextInvoiceNumber(): string
    {
        $pdo = Database::getConnection();
        $count = (int) $pdo->query('SELECT COUNT(*) FROM invoices')->fetchColumn();

        return 'INV' . str_pad((string) ($count+1),4,'0',STR_PAD_LEFT);
    }

    public static function create(array $data, array $items):int
    {
        $pdo=Database::getConnection();
        $pdo->beginTransaction();

        try{
            $query = 'INSERT INTO invoices (invoice_number, client_id, issue_date, due_date, status, notes) VALUES(:invoice_number, :client_id, :issue_date, :due_date, :status, :notes)';
            $stmt=$pdo->prepare($query);
        
        $stmt->execute([
            'invoice_number' => $data['invoice_number'],
                'client_id' => $data['client_id'],
                'issue_date' => $data['issue_date'],
                'due_date' => $data['due_date'],
                'status' => $data['status'] ?? 'unpaid',
                'notes' => $data['notes'] ?? null,
        ]); 

        $invoiceId = (int) $pdo->lastInsertId();

        $itemsStmt = $pdo->prepare('INSERT INTO invoice_items (invoice_id, description, quantity, unit_price) VALUES (:invoice_id, :description, :quantity, :unit_price)');

        foreach($items as $item){
            $itemsStmt->execute([
                'invoice_id' => $invoiceId,
                'description' => $item['description'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
            ]);
        }

        $pdo->commit();
        return $invoiceId;

        } catch(Throwable $e){
            $pdo->rollBack();
            throw $e;
        }
    }

    public function updateStatus(int $id, string $status): void 
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('UPDATE invoices SET status = :status WHERE id = :id')->execute(['status' => $status, 'id' => $id]);
    }
}
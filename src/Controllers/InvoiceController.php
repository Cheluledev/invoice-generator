<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Models\Client;
use App\Models\Invoice;

class InvoiceController
{
    public function index(): void
    {
        $invoices = Invoice::all();
        View::render('invoices/index', ['invoices' => $invoices]);
    }

    public function create(): void
    {
        $clients = Client::all();

        if ($clients === []) {
            View::render('invoices/create', [
                'clients' => [],
                'nextNumber' => Invoice::nextInvoiceNumber(),
                'error' => 'Add a client first before creating an invoice.',
            ]);
            return;
        }

        View::render('invoices/create', [
            'clients' => $clients,
            'nextNumber' => Invoice::nextInvoiceNumber(),
        ]);
    }

    public function store(): void
    {
        $descriptions = $_POST['description'] ?? [];
        $quantities = $_POST['quantity'] ?? [];
        $unitPrices = $_POST['unit_price'] ?? [];

        $items = [];
        foreach ($descriptions as $index => $description) {
            $description = trim((string) $description);
            if ($description === '') {
                continue;
            }

            $items[] = [
                'description' => $description,
                'quantity' => (float) ($quantities[$index] ?? 0),
                'unit_price' => (float) ($unitPrices[$index] ?? 0),
            ];
        }

        if ($items === []) {
            header('Location: /invoices/create');
            exit;
        }

        $invoiceId = Invoice::create([
            'invoice_number' => (string) $_POST['invoice_number'],
            'client_id' => (int) $_POST['client_id'],
            'issue_date' => (string) $_POST['issue_date'],
            'due_date' => (string) $_POST['due_date'],
            'notes' => trim((string) ($_POST['notes'] ?? '')) ?: null,
        ], $items);

        header('Location: /invoices/' . $invoiceId);
        exit;
    }

    public function show(string $id): void
    {
        $invoice = Invoice::find((int) $id);

        if ($invoice === null) {
            http_response_code(404);
            echo 'Invoice not found.';
            return;
        }

        View::render('invoices/show', ['invoice' => $invoice]);
    }

    public function print(string $id): void
    {
        $invoice = Invoice::find((int) $id);

        if ($invoice === null) {
            http_response_code(404);
            echo 'Invoice not found.';
            return;
        }

        View::render('invoices/print', ['invoice' => $invoice], false);
    }
}
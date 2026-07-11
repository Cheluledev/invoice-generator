<?php
/** @var array<string, mixed> $invoice */
declare(strict_types=1);

$total = array_reduce($invoice['items'], static function (float $carry, array $item): float {
    return $carry + ((float) $item['quantity'] * (float) $item['unit_price']);
}, 0.0);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice <?= htmlspecialchars((string) $invoice['invoice_number'], ENT_QUOTES) ?></title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body class="print-page">
    <button onclick="window.print()" class="btn btn-primary no-print">Print / Save as PDF</button>

    <div class="invoice-sheet">
        <div class="invoice-header">
            <div>
                <h1>INVOICE</h1>
                <p><?= htmlspecialchars((string) $invoice['invoice_number'], ENT_QUOTES) ?></p>
            </div>
            <div class="invoice-meta">
                <p><strong>Issue Date:</strong> <?= htmlspecialchars((string) $invoice['issue_date'], ENT_QUOTES) ?></p>
                <p><strong>Due Date:</strong> <?= htmlspecialchars((string) $invoice['due_date'], ENT_QUOTES) ?></p>
            </div>
        </div>

        <div class="invoice-client">
            <strong>Bill To:</strong>
            <p><?= htmlspecialchars((string) $invoice['client_name'], ENT_QUOTES) ?></p>
            <?php if (!empty($invoice['client_email'])): ?>
                <p><?= htmlspecialchars((string) $invoice['client_email'], ENT_QUOTES) ?></p>
            <?php endif; ?>
            <?php if (!empty($invoice['client_address'])): ?>
                <p><?= nl2br(htmlspecialchars((string) $invoice['client_address'], ENT_QUOTES)) ?></p>
            <?php endif; ?>
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th>Description</th>
                    <th class="align-right">Qty</th>
                    <th class="align-right">Unit Price</th>
                    <th class="align-right">Line Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($invoice['items'] as $item): ?>
                    <tr>
                        <td><?= htmlspecialchars((string) $item['description'], ENT_QUOTES) ?></td>
                        <td class="align-right"><?= number_format((float) $item['quantity'], 2) ?></td>
                        <td class="align-right">$<?= number_format((float) $item['unit_price'], 2) ?></td>
                        <td class="align-right">$<?= number_format((float) $item['quantity'] * (float) $item['unit_price'], 2) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="totals-box">
            <span>Total Due:</span>
            <strong>$<?= number_format($total, 2) ?></strong>
        </div>

        <?php if (!empty($invoice['notes'])): ?>
            <div class="invoice-notes">
                <strong>Notes</strong>
                <p><?= nl2br(htmlspecialchars((string) $invoice['notes'], ENT_QUOTES)) ?></p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
<?php
/** @var array<string, mixed> $invoice */
declare(strict_types=1);

$total = array_reduce($invoice['items'], static function (float $carry, array $item): float {
    return $carry + ((float) $item['quantity'] * (float) $item['unit_price']);
}, 0.0);
?>
<div class="page-header">
    <h1>Invoice <?= htmlspecialchars((string) $invoice['invoice_number'], ENT_QUOTES) ?></h1>
    <a href="/invoices/<?= (int) $invoice['id'] ?>/print" target="_blank" class="btn btn-primary">Print / Save as PDF</a>
</div>

<div class="card">
    <p><strong>Client:</strong> <?= htmlspecialchars((string) $invoice['client_name'], ENT_QUOTES) ?></p>
    <p><strong>Issue Date:</strong> <?= htmlspecialchars((string) $invoice['issue_date'], ENT_QUOTES) ?></p>
    <p><strong>Due Date:</strong> <?= htmlspecialchars((string) $invoice['due_date'], ENT_QUOTES) ?></p>
    <p><strong>Status:</strong>
        <span class="badge badge-<?= htmlspecialchars((string) $invoice['status'], ENT_QUOTES) ?>">
            <?= htmlspecialchars((string) $invoice['status'], ENT_QUOTES) ?>
        </span>
    </p>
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
    <span>Total:</span>
    <strong>$<?= number_format($total, 2) ?></strong>
</div>

<?php if (!empty($invoice['notes'])): ?>
    <div class="card">
        <strong>Notes:</strong>
        <p><?= nl2br(htmlspecialchars((string) $invoice['notes'], ENT_QUOTES)) ?></p>
    </div>
<?php endif; ?>
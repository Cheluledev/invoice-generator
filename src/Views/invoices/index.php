<?php
/** @var array<int, array<string, mixed>> $invoices */
declare(strict_types=1);
?>
<div class="page-header">
    <h1>Invoices</h1>
    <a href="/invoices/create" class="btn btn-primary">+ New Invoice</a>
</div>

<?php if ($invoices === []): ?>
    <p class="empty-state">No invoices yet. Create your first one to get started.</p>
<?php else: ?>
    <table class="table">
        <thead>
            <tr>
                <th>Number</th>
                <th>Client</th>
                <th>Issue Date</th>
                <th>Due Date</th>
                <th>Status</th>
                <th class="align-right">Total</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($invoices as $invoice): ?>
                <tr>
                    <td><?= htmlspecialchars((string) $invoice['invoice_number'], ENT_QUOTES) ?></td>
                    <td><?= htmlspecialchars((string) $invoice['client_name'], ENT_QUOTES) ?></td>
                    <td><?= htmlspecialchars((string) $invoice['issue_date'], ENT_QUOTES) ?></td>
                    <td><?= htmlspecialchars((string) $invoice['due_date'], ENT_QUOTES) ?></td>
                    <td>
                        <span class="badge badge-<?= htmlspecialchars((string) $invoice['status'], ENT_QUOTES) ?>">
                            <?= htmlspecialchars((string) $invoice['status'], ENT_QUOTES) ?>
                        </span>
                    </td>
                    <td class="align-right">$<?= number_format((float) $invoice['total'], 2) ?></td>
                    <td><a href="/invoices/<?= (int) $invoice['id'] ?>">View</a></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
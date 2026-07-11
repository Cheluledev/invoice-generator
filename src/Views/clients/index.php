<?php
/** @var array<int, array<string, mixed>> $clients */
declare(strict_types=1);
?>
<div class="page-header">
    <h1>Clients</h1>
    <a href="/clients/create" class="btn btn-primary">+ New Client</a>
</div>

<?php if ($clients === []): ?>
    <p class="empty-state">No clients yet. Add one to start creating invoices.</p>
<?php else: ?>
    <table class="table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Address</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($clients as $client): ?>
                <tr>
                    <td><?= htmlspecialchars($client['first_name'] . ' ' . $client['last_name'], ENT_QUOTES) ?></td>
                    <td><?= htmlspecialchars((string) ($client['email'] ?? ''), ENT_QUOTES) ?></td>
                    <td><?= htmlspecialchars((string) ($client['address'] ?? ''), ENT_QUOTES) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
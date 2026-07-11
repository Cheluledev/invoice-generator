<?php
/** @var array<int, array<string, mixed>> $clients */
/** @var string $nextNumber */
/** @var string|null $error */
declare(strict_types=1);
?>
<h1>New Invoice</h1>

<?php if (!empty($error)): ?>
    <p class="alert alert-error">
        <?= htmlspecialchars($error, ENT_QUOTES) ?>
        <a href="/clients/create">Add a client &rarr;</a>
    </p>
<?php endif; ?>

<?php if ($clients !== []): ?>
<form method="post" action="/invoices" id="invoice-form">
    <div class="form-grid">
        <div>
            <label for="invoice_number">Invoice Number</label>
            <input type="text" id="invoice_number" name="invoice_number" value="<?= htmlspecialchars($nextNumber, ENT_QUOTES) ?>" required>
        </div>
        <div>
            <label for="client_id">Client</label>
            <select id="client_id" name="client_id" required>
                <?php foreach ($clients as $client): ?>
                    <option value="<?= (int) $client['id'] ?>"><?= htmlspecialchars($client['first_name'] . ' ' . $client['last_name'], ENT_QUOTES) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label for="issue_date">Issue Date</label>
            <input type="date" id="issue_date" name="issue_date" value="<?= date('Y-m-d') ?>" required>
        </div>
        <div>
            <label for="due_date">Due Date</label>
            <input type="date" id="due_date" name="due_date" value="<?= date('Y-m-d', strtotime('+14 days')) ?>" required>
        </div>
    </div>

    <h2>Line Items</h2>
    <table class="table" id="items-table">
        <thead>
            <tr>
                <th>Description</th>
                <th style="width:100px">Qty</th>
                <th style="width:140px">Unit Price</th>
                <th style="width:120px">Line Total</th>
                <th style="width:40px"></th>
            </tr>
        </thead>
        <tbody id="items-body">
            <tr class="item-row">
                <td><input type="text" name="description[]" required></td>
                <td><input type="number" name="quantity[]" min="0" step="0.01" value="1" required class="qty"></td>
                <td><input type="number" name="unit_price[]" min="0" step="0.01" value="0" required class="price"></td>
                <td class="line-total align-right">$0.00</td>
                <td><button type="button" class="btn-remove-row" title="Remove row">&times;</button></td>
            </tr>
        </tbody>
    </table>

    <button type="button" id="add-row" class="btn btn-secondary">+ Add Line Item</button>

    <div class="totals-box">
        <span>Total:</span>
        <strong id="grand-total">$0.00</strong>
    </div>

    <label for="notes">Notes</label>
    <textarea id="notes" name="notes" rows="3" placeholder="Payment terms, thank-you note, etc."></textarea>

    <button type="submit" class="btn btn-primary">Save Invoice</button>
</form>

<script>
(function () {
    var itemsBody = document.getElementById('items-body');
    var grandTotalEl = document.getElementById('grand-total');

    function rowTemplate() {
        var row = document.createElement('tr');
        row.className = 'item-row';
        row.innerHTML =
            '<td><input type="text" name="description[]" required></td>' +
            '<td><input type="number" name="quantity[]" min="0" step="0.01" value="1" required class="qty"></td>' +
            '<td><input type="number" name="unit_price[]" min="0" step="0.01" value="0" required class="price"></td>' +
            '<td class="line-total align-right">$0.00</td>' +
            '<td><button type="button" class="btn-remove-row" title="Remove row">&times;</button></td>';
        return row;
    }

    function recalculate() {
        var grandTotal = 0;
        document.querySelectorAll('.item-row').forEach(function (row) {
            var qty = parseFloat(row.querySelector('.qty').value) || 0;
            var price = parseFloat(row.querySelector('.price').value) || 0;
            var lineTotal = qty * price;
            row.querySelector('.line-total').textContent = '$' + lineTotal.toFixed(2);
            grandTotal += lineTotal;
        });
        grandTotalEl.textContent = '$' + grandTotal.toFixed(2);
    }

    document.getElementById('add-row').addEventListener('click', function () {
        itemsBody.appendChild(rowTemplate());
    });

    itemsBody.addEventListener('click', function (event) {
        if (event.target.classList.contains('btn-remove-row')) {
            var rows = document.querySelectorAll('.item-row');
            if (rows.length > 1) {
                event.target.closest('tr').remove();
                recalculate();
            }
        }
    });

    itemsBody.addEventListener('input', recalculate);
    recalculate();
})();
</script>
<?php endif; ?>
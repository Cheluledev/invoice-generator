<?php
/** @var string|null $error */
declare(strict_types=1);
?>
<h1>New Client</h1>

<?php if (!empty($error)): ?>
    <p class="alert alert-error"><?= htmlspecialchars($error, ENT_QUOTES) ?></p>
<?php endif; ?>

<form method="post" action="/clients" class="card">
    <label for="first_name">First Name</label>
    <input type="text" id="first_name" name="first_name" required autofocus>

    <label for="last_name">Last Name</label>
    <input type="text" id="last_name" name="last_name" required>

    <label for="email">Email</label>
    <input type="email" id="email" name="email">

    <label for="address">Address</label>
    <textarea id="address" name="address" rows="3"></textarea>

    <button type="submit" class="btn btn-primary">Save Client</button>
</form>
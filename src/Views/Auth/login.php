<?php
/** @var string|null $error */
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Invoice Generator</title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body class="centered-page">
    <form class="card login-card" method="post" action="/login">
        <h1>Invoice Generator</h1>

        <?php if (!empty($error)): ?>
            <p class="alert alert-error"><?= htmlspecialchars($error, ENT_QUOTES) ?></p>
        <?php endif; ?>

        <label for="username">Username</label>
        <input type="text" id="username" name="username" required autofocus>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>

        <button type="submit" class="btn btn-primary">Log in</button>
    </form>
</body>
</html>
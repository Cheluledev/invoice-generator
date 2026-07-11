<?php
/** @var string|null $username */
declare(strict_types=1);

use App\Core\Auth;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Invoice Generator</title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<header class="topnav">
    <div class="brand"><a href="/invoices">Invoice Generator</a></div>
    <nav>
        <a href="/invoices">Invoices</a>
        <a href="/clients">Clients</a>
        <span class="username"><?= htmlspecialchars(Auth::username() ?? '', ENT_QUOTES) ?></span>
        <a href="/logout">Logout</a>
    </nav>
</header>
<main class="container">
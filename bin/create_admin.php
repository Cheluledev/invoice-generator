<?php

declare(strict_types=1);

require __DIR__ . '/../src/autoload.php';

use App\Core\Database;

if (PHP_SAPI !== 'cli') {
    exit('This script must be run from the command line.' . PHP_EOL);
}

$firstName = $argv[1] ?? null;
$lastName = $argv[2] ?? null;
$username = $argv[3] ?? null;
$password = $argv[4] ?? null;

if ($firstName === null || $lastName === null || $username === null || $password === null) {
    exit('Usage: php bin/create_admin.php <first_name> <last_name> <username> <password>' . PHP_EOL);
}

$pdo = Database::getConnection();
$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare(
    'INSERT INTO users (first_name, last_name, username, password_hash) VALUES (:first_name, :last_name, :username, :password_hash)'
);
$stmt->execute([
    'first_name' => $firstName,
    'last_name' => $lastName,
    'username' => $username,
    'password_hash' => $hash,
]);

echo "Admin user '{$username}' created successfully." . PHP_EOL;
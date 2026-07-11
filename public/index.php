<?php
declare(strict_types=1);

require __DIR__ . '/../src/autoload.php';

use App\Controllers\AuthController;
use App\Controllers\ClientController;
use App\Controllers\InvoiceController;
use App\Core\Auth;
use App\Core\Router;

session_start();

$router = new Router();

$authController = new AuthController();
$invoiceController = new InvoiceController();
$clientController = new ClientController();

$router->get('login', [$authController, 'showLogin']);
$router->post('/login', [$authController, 'login']);
$router->get('/logout', [$authController, 'logout']);

$router->get('/', [$invoiceController, 'index']);

$router->get('/invoices', [$invoiceController, 'index']);
$router->get('/invoices/create', [$invoiceController, 'create']);
$router->post('/invoices', [$invoiceController, 'store']);
$router->get('/invoices/{id}', [$invoiceController, 'show']);
$router->get('/invoices/{id}/print', [$invoiceController, 'print']);

$router->get('/clients', [$clientController, 'index']);
$router->get('/clients/create', [$clientController, 'create']);
$router->post('/clients', [$clientController, 'store']);

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
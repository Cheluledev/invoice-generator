<?php

declare(strict_types=1);

namespace App\Controllers;

use App\core\view;
use App\Models\Client;

class ClientController
{
    public function index():void {
        $clients=Client::all();
        View::render('clients/index',['clients'=>$clients]);
    }
    

    public function create():void 
    {
        View::render('clients/create');
    }

    public function store():void
    {
        $firstName = trim((string) ($_POST['first_name'] ?? ''));
        $lastName = trim((string) ($_POST['last_name'] ?? ''));

        if($firstName === '' || $lastName === ''){
            View::render('clients/create',['error'=>'Client name is required.']);
        }

        Client::create([
            'first_name' => $firstName,
            'last_name' => $lastName,
            'email' => trim((string) ($_POST['email'] ?? '')) ?: null,
            'address' => trim((string) ($_POST['address'] ?? '')) ?: null,
        ]);

        header('Location: /clients');
        exit;
    }
}




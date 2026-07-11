<?php

declare(strict_types=1);

namespace App\core;

class view
{
    public static function render(string $view, array $data =[], bool $withLayout=true):void{
        extract($data);
        $viewFile = __DIR__ . '/../Views/' .$view . '.php';
        
        if($withLayout){
        require __DIR__ . '/../Views/partials/header.php';
    }
    require $viewFile;

    if($withLayout){
        require __DIR__ . '/../Views/partials/footer.php';
    }
    }
}
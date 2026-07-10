<?php
declare(strict_types=1);

namespace App\core;
use PDO;
use PDOException;


class Database
{
    private static ?PDO $connection = null;

    private static function getConnection(): PDO
    {
        if(self::$connection===null){
            $config = require __DIR__ . '/../../config/config.php';

            $dsn = sprintf(
                'mysql:host=%s;dbname=%s;charset=utf8mb4',
                $config['db_host'],
                $config['db_name']
            );

            try{
                self::$connection = new PDO($dsn,$config['db_user'],$config['db_pass'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC
                ]);
            }catch(PDOException $e){
                die('Database Connection Failed: ' . $e->getMessage());
            }

        }
        return self::$connection;
        }
    }
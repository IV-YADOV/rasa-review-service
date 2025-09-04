<?php
namespace App;

use PDO;

final class Database
{
    public function __construct(private Config $config) {}

    public function pdo(): PDO
    {
        $dsn  = $this->config->get('db_dsn');
        $user = $this->config->get('db_user');
        $pass = $this->config->get('db_pass');
        return new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
}

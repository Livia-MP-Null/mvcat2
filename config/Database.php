<?php
declare(strict_types=1);
namespace Config;
use PDO;
use PDOException;

class Database
{
    private static ?PDO $instancia = null;

    private function __construct() {}

    public static function getConexao(): PDO
    {
        if (self::$instancia === null) {
            try {
                self::$instancia = new PDO(
    'pgsql:host=192.168.10.55;port=5432;dbname=mvc',
    'mvc',
    'LIli3004',
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]
);
            } catch (PDOException $e) {
                throw new PDOException('Erro de conexão com o banco: ' . $e->getMessage());
            }
        }

        return self::$instancia;
    }
}
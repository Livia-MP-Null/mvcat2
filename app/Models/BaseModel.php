<?php

declare(strict_types=1);

namespace App\Models;

use Config\Database;
use PDO;

abstract class BaseModel
{
    protected PDO $pdo;
    protected string $tabela;

    public function __construct()
    {
        $this->pdo = Database::getConexao();
    }

    public function buscarPorId(int $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM {$this->tabela} WHERE id = :id");
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $registro = $stmt->fetch();
        return $registro ?: null;
    }

    public function excluir(int $id): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM {$this->tabela} WHERE id = :id");
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }
}
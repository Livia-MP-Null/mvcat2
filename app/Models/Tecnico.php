<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

class Tecnico extends BaseModel
{
    protected string $tabela = 'tecnicos';

    public function listarAtivos(): array
    {
        $stmt = $this->pdo->query("SELECT * FROM tecnicos WHERE ativo = TRUE ORDER BY nome ASC");
        return $stmt->fetchAll();
    }

    public function criar(string $nome, string $especialidade): bool
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO tecnicos (nome, especialidade, ativo) VALUES (:nome, :especialidade, TRUE)"
        );
        $stmt->bindValue(':nome', $nome, PDO::PARAM_STR);
        $stmt->bindValue(':especialidade', $especialidade, PDO::PARAM_STR);

        return $stmt->execute();
    }
}
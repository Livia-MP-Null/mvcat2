<?php

declare(strict_types=1);

namespace App\Models;

use InvalidArgumentException;
use PDO;

class Chamado extends BaseModel
{
    protected string $tabela = 'chamados';

    public function listarTodos(): array
    {
        $sql = "SELECT c.*, t.nome AS tecnico_nome
                FROM chamados c
                LEFT JOIN tecnicos t ON c.tecnico_id = t.id
                ORDER BY c.id DESC";

        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

    public function listarPorStatus(string $status): array
    {
        $statusNormalizado = mb_strtolower(trim($status));
        $permitidos = ['aberto', 'em andamento', 'concluido'];

        if (!in_array($statusNormalizado, $permitidos, true)) {
            throw new InvalidArgumentException("Status inválido: {$status}");
        }

        $sql = "SELECT c.*, t.nome AS tecnico_nome
                FROM chamados c
                LEFT JOIN tecnicos t ON c.tecnico_id = t.id
                WHERE LOWER(c.status) = :status
                ORDER BY c.id DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':status', $statusNormalizado, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchAll();
    }
}
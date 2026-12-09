<?php

declare(strict_types=1);

namespace App\Models;

use Config\Database;
use InvalidArgumentException;
use PDO;

class Chamado
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConexao();
        $this->db->exec("ALTER TABLE chamados ADD COLUMN IF NOT EXISTS prioridade VARCHAR(30) NOT NULL DEFAULT 'Media'");
        $this->db->exec("UPDATE chamados SET status = 'Aberto' WHERE status = 'aberto'");
    }

    public function listarTodos(): array
    {
        $sql = "SELECT c.*, t.nome AS tecnico_nome
                FROM chamados c
                LEFT JOIN tecnicos t ON c.tecnico_id = t.id
                ORDER BY c.id DESC";

        $stmt = $this->db->query($sql);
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

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':status', $statusNormalizado, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function buscarPorId(int $id): ?array
    {
        $sql = "SELECT c.*, t.nome AS tecnico_nome
                FROM chamados c
                LEFT JOIN tecnicos t ON c.tecnico_id = t.id
                WHERE c.id = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $dado = $stmt->fetch();
        return $dado ?: null;
    }

    public function criar(string $titulo, string $descricao, string $prioridade): bool
    {
        $sql = "INSERT INTO chamados (titulo, descricao, prioridade, status)
                VALUES (:titulo, :descricao, :prioridade, 'Aberto')";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':titulo'     => $titulo,
            ':descricao'  => $descricao,
            ':prioridade' => $prioridade,
        ]);
    }

    public function atualizar(int $id, string $titulo, string $descricao, string $prioridade, string $status): bool
    {
        $sql = "UPDATE chamados
                SET titulo = :titulo,
                    descricao = :descricao,
                    prioridade = :prioridade,
                    status = :status
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'         => $id,
            ':titulo'     => $titulo,
            ':descricao'  => $descricao,
            ':prioridade' => $prioridade,
            ':status'     => $status,
        ]);
    }

    public function excluir(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM chamados WHERE id = :id");
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Tecnico;
use Throwable;

class TecnicoController
{
    public function index(): void
    {
        header('Content-Type: application/json; charset=utf-8');

        try {
            $tecnicoModel = new Tecnico();
            echo json_encode($tecnicoModel->listarAtivos(), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        } catch (Throwable $e) {
            http_response_code(500);
            echo json_encode(['erro' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
        }
    }

    public function perfil(string $id = '0'): void
    {
        echo "<h2>Detalhes do técnico #{$id}</h2>";
    }

    public function criar(): void
    {
        header('Content-Type: application/json; charset=utf-8');

        try {
            $tecnicoModel = new Tecnico();
            $ok = $tecnicoModel->criar('Carlos Silva', 'Redes');

            echo json_encode(['sucesso' => $ok], JSON_UNESCAPED_UNICODE);
        } catch (Throwable $e) {
            http_response_code(500);
            echo json_encode(['erro' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
        }
    }
}
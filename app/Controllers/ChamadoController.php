<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Chamado;
use Throwable;

class ChamadoController
{
    public function index(): void
    {
        echo "<h2>Lista de Exercícios Graduais</h2>";
        echo "<p>Rota padrão adicionada com sucesso</p>";
    }

    public function criar(): void
    {
        echo "<h1>Formulário para novo chamado</h1>";
    }

    public function detalhes(string $id = '0'): void
    {
        echo "<h2>Detalhes do chamado técnico #{$id}</h2>";
    }

    public function filtrar(string $status = 'aberto'): void
    {
        header('Content-Type: application/json; charset=utf-8');

        try {
            $chamadoModel = new Chamado();
            $resultados = $chamadoModel->listarPorStatus($status);

            echo json_encode($resultados, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        } catch (Throwable $e) {
            http_response_code(400);
            echo json_encode(
                ['erro' => mb_convert_encoding($e->getMessage(), 'UTF-8', 'UTF-8, ISO-8859-1')],
                JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE
            );
        }
    }
}
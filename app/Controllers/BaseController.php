<?php

declare(strict_types=1);

namespace App\Controllers;

abstract class BaseController
{
    protected function render(string $view, array $dados = []): void
    {
        extract($dados);
        $caminho = dirname(__DIR__) . "/Views/{$view}.php";

        if (!file_exists($caminho)) {
            http_response_code(500);
            exit("View não encontrada: {$view}");
        }

        require $caminho;
    }

    protected function redirect(string $url, int $statusCode = 302): void
    {
        http_response_code($statusCode);
        header("Location: {$url}");
        exit;
    }

    protected function jsonResponse(array $dados, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($dados, JSON_UNESCAPED_UNICODE);
        exit;
    }
}
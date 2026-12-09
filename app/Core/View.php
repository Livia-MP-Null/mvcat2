<?php

declare(strict_types=1);

namespace App\Core;

class View
{
    public static function render(string $view, array $dados = []): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        extract($dados);
        $caminhoView = dirname(__DIR__) . "/Views/{$view}.php";

        if (!file_exists($caminhoView)) {
            http_response_code(500);
            exit("View não encontrada: {$view}");
        }

        $layout = dirname(__DIR__) . "/Views/layouts/base.php";
        if (file_exists($layout)) {
            ob_start();
            require $caminhoView;
            $conteudo = ob_get_clean();
            require $layout;
            return;
        }

        require $caminhoView;
    }

    public static function escapar(mixed $valor): string
    {
        return htmlspecialchars((string) ($valor ?? ''), ENT_QUOTES, 'UTF-8');
    }

    public static function csrfField(): string
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        $token = self::escapar($_SESSION['csrf_token']);
        return "<input type=\"hidden\" name=\"csrf_token\" value=\"{$token}\">";
    }
}
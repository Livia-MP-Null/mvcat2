<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Models\Chamado;
use InvalidArgumentException;

require_once __DIR__ . '/BaseController.php';
require_once dirname(__DIR__) . '/Core/View.php';
require_once dirname(__DIR__) . '/Models/Chamado.php';

class ChamadoController extends BaseController
{
    private Chamado $chamadoModel;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->chamadoModel = new Chamado();
    }

    public function index(): void
    {
        $this->listar();
    }

    public function listar(): void
    {
        $statusFiltro = trim((string) ($_GET['status'] ?? ''));

        try {
            $chamados = $statusFiltro !== ''
                ? $this->chamadoModel->listarPorStatus($statusFiltro)
                : $this->chamadoModel->listarTodos();
        } catch (InvalidArgumentException $e) {
            $_SESSION['flash_erros'] = [$e->getMessage()];
            $chamados = $this->chamadoModel->listarTodos();
        }

        View::render('chamados/listar', [
            'tituloPagina' => 'Chamados - LogiTech',
            'chamados'     => $chamados,
            'filtroAtual'  => $statusFiltro,
            'mensagem'     => $_SESSION['flash_mensagem'] ?? null,
            'erros'        => $_SESSION['flash_erros'] ?? [],
        ]);

        unset($_SESSION['flash_mensagem'], $_SESSION['flash_erros']);
    }

    public function criar(): void
    {
        View::render('chamados/criar', [
            'tituloPagina' => 'Novo Chamado - LogiTech',
            'old'          => $_SESSION['flash_old'] ?? [],
            'erros'        => $_SESSION['flash_erros'] ?? [],
        ]);

        unset($_SESSION['flash_old'], $_SESSION['flash_erros']);
    }

    public function salvar(): void
    {
        $this->exigirMetodo('POST');
        $this->validarCsrf();

        $titulo = trim((string) ($_POST['titulo'] ?? ''));
        $descricao = trim((string) ($_POST['descricao'] ?? ''));
        $prioridade = trim((string) ($_POST['prioridade'] ?? 'Media'));

        if ($titulo === '') {
            $_SESSION['flash_erros'] = ['O título é obrigatório.'];
            $_SESSION['flash_old'] = $_POST;
            $this->redirecionar('?url=chamado/criar');
        }

        $this->chamadoModel->criar($titulo, $descricao, $prioridade);
        $_SESSION['flash_mensagem'] = 'Chamado criado com sucesso!';
        $this->redirecionar('?url=chamado/listar');
    }

    public function editar(string $id = '0'): void
    {
        $chamadoId = (int) ($_GET['id'] ?? $id);
        $chamado = $chamadoId > 0 ? $this->chamadoModel->buscarPorId($chamadoId) : null;

        if (!$chamado) {
            $_SESSION['flash_erros'] = ['Chamado não encontrado.'];
            $this->redirecionar('?url=chamado/listar');
        }

        View::render('chamados/editar', [
            'tituloPagina' => "Editar Chamado #{$chamadoId}",
            'chamado'      => $chamado,
            'old'          => $_SESSION['flash_old'] ?? [],
            'erros'        => $_SESSION['flash_erros'] ?? [],
        ]);

        unset($_SESSION['flash_old'], $_SESSION['flash_erros']);
    }

    public function atualizar(): void
    {
        $this->exigirMetodo('POST');
        $this->validarCsrf();

        $id = (int) ($_POST['id'] ?? 0);
        $titulo = trim((string) ($_POST['titulo'] ?? ''));
        $descricao = trim((string) ($_POST['descricao'] ?? ''));
        $prioridade = trim((string) ($_POST['prioridade'] ?? ''));
        $status = trim((string) ($_POST['status'] ?? ''));

        $atual = $this->chamadoModel->buscarPorId($id);
        if (!$atual) {
            $_SESSION['flash_erros'] = ['Chamado não encontrado.'];
            $this->redirecionar('?url=chamado/listar');
        }

        if (($atual['status'] ?? '') === 'Concluido' && $prioridade !== ($atual['prioridade'] ?? '')) {
            $_SESSION['flash_erros'] = ['Chamado Concluido não pode ter a prioridade alterada.'];
            $this->redirecionar("?url=chamado/editar&id={$id}");
        }

        $erros = [];
        if ($titulo === '') {
            $erros[] = 'O título é obrigatório.';
        }
        if (!in_array($prioridade, ['Baixa', 'Media', 'Alta'], true)) {
            $erros[] = 'Prioridade inválida.';
        }
        if (!in_array($status, ['Aberto', 'Em Andamento', 'Concluido'], true)) {
            $erros[] = 'Status inválido.';
        }

        if (!empty($erros)) {
            $_SESSION['flash_erros'] = $erros;
            $_SESSION['flash_old'] = $_POST;
            $this->redirecionar("?url=chamado/editar&id={$id}");
        }

        $this->chamadoModel->atualizar($id, $titulo, $descricao, $prioridade, $status);
        $_SESSION['flash_mensagem'] = 'Chamado atualizado com sucesso!';
        $this->redirecionar('?url=chamado/listar');
    }

    public function excluir(string $id = '0'): void
    {
        $this->exigirMetodo('POST');
        $this->validarCsrf();

        $chamadoId = (int) ($_POST['id'] ?? $id);
        $atual = $this->chamadoModel->buscarPorId($chamadoId);

        if (!$atual) {
            $_SESSION['flash_erros'] = ['Chamado não encontrado.'];
            $this->redirecionar('?url=chamado/listar');
        }

        if (($atual['status'] ?? '') === 'Concluido') {
            $_SESSION['flash_erros'] = ['Chamado Concluido não pode ser excluído por auditoria.'];
            $this->redirecionar('?url=chamado/listar');
        }

        $this->chamadoModel->excluir($chamadoId);
        $_SESSION['flash_mensagem'] = 'Chamado excluído com sucesso!';
        $this->redirecionar('?url=chamado/listar');
    }

    private function validarCsrf(): void
    {
        $tokenRecebido = (string) ($_POST['csrf_token'] ?? '');
        $tokenSessao = (string) ($_SESSION['csrf_token'] ?? '');

        if ($tokenRecebido === '' || $tokenSessao === '' || !hash_equals($tokenSessao, $tokenRecebido)) {
            http_response_code(403);
            exit('403 Forbidden - Token CSRF inválido ou ausente.');
        }

        unset($_SESSION['csrf_token']);
    }

    private function exigirMetodo(string $metodoEsperado): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== $metodoEsperado) {
            http_response_code(405);
            header("Allow: {$metodoEsperado}");
            exit("Método não permitido. Use {$metodoEsperado}.");
        }
    }

    private function redirecionar(string $destino): never
    {
        header("Location: {$destino}");
        exit;
    }
}
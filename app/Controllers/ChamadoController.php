<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Chamado;
use InvalidArgumentException;

require_once __DIR__ . '/BaseController.php';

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

    // Listagem principal em HTML
    public function index(): void
    {
        $this->render('chamados/index', [
            'chamados' => $this->chamadoModel->listarTodos(),
            'erro'     => $_SESSION['flash_erro'] ?? null,
            'sucesso'  => $_SESSION['flash_sucesso'] ?? null,
        ]);

        unset($_SESSION['flash_erro'], $_SESSION['flash_sucesso']);
    }

    // Rota antiga de filtro JSON mantida funcionando
    public function filtrar(string $status = 'aberto'): void
    {
        try {
            $chamados = $this->chamadoModel->listarPorStatus($status);
            $this->jsonResponse($chamados, 200);
        } catch (InvalidArgumentException $e) {
            $this->jsonResponse(['erro' => $e->getMessage()], 400);
        }
    }

    // Nível 1: Carrega o formulário de edição
    public function editar(string $id = '0'): void
    {
        $chamadoId = (int) $id;
        if ($chamadoId <= 0) {
            $_SESSION['flash_erro'] = 'Chamado não encontrado';
            $this->redirect('/chamado');
        }

        $chamado = $this->chamadoModel->buscarPorId($chamadoId);
        if (!$chamado) {
            $_SESSION['flash_erro'] = 'Chamado não encontrado';
            $this->redirect('/chamado');
        }

        $this->render('chamados/editar', [
            'chamado' => $chamado,
            'old'     => $_SESSION['flash_old'] ?? [],
            'erro'    => $_SESSION['flash_erro'] ?? null,
        ]);

        unset($_SESSION['flash_old'], $_SESSION['flash_erro']);
    }

    // Nível 1 + Nível 2: Atualiza via POST com PRG e regra de Concluido
    public function atualizar(): void
    {
        $this->exigirMetodo('POST');

        $dados = $this->sanitizarEntrada($_POST);
        $atual = $this->chamadoModel->buscarPorId($dados['id']);

        if (!$atual) {
            $_SESSION['flash_erro'] = 'Chamado não encontrado';
            $this->redirect('/chamado');
        }

        // Nível 2: Chamado Concluido não pode ter a prioridade alterada
        if (($atual['status'] ?? '') === 'Concluido' && $dados['prioridade'] !== ($atual['prioridade'] ?? '')) {
            $_SESSION['flash_erro'] = 'Chamado com status Concluido não pode ter sua prioridade alterada.';
            $this->redirect("/chamado/editar/{$dados['id']}");
        }

        $erroValidacao = $this->validarDados($dados);
        if ($erroValidacao !== null) {
            $_SESSION['flash_erro'] = $erroValidacao;
            $_SESSION['flash_old']  = $_POST;
            $this->redirect("/chamado/editar/{$dados['id']}");
        }

        $this->chamadoModel->atualizar(
            $dados['id'],
            $dados['titulo'],
            $dados['descricao'],
            $dados['prioridade'],
            $dados['status']
        );

        $_SESSION['flash_sucesso'] = 'Chamado atualizado com sucesso!';
        $this->redirect('/chamado');
    }

    // Nível 2: Chamado Concluido não pode ser excluído
    public function excluir(string $id = '0'): void
    {
        $chamadoId = (int) $id;
        $atual = $this->chamadoModel->buscarPorId($chamadoId);

        if (!$atual) {
            $_SESSION['flash_erro'] = 'Chamado não encontrado';
            $this->redirect('/chamado');
        }

        if (($atual['status'] ?? '') === 'Concluido') {
            $_SESSION['flash_erro'] = 'Chamado com status Concluido não pode ser excluído por auditoria.';
            $this->redirect('/chamado');
        }

        $this->chamadoModel->excluir($chamadoId);
        $_SESSION['flash_sucesso'] = 'Chamado excluído com sucesso!';
        $this->redirect('/chamado');
    }

    // Nível 3: Endpoint REST JSON
    public function apiListar(): void
    {
        $this->exigirMetodo('GET');
        $chamados = $this->chamadoModel->listarTodos();
        $this->jsonResponse($chamados, 200);
    }

    // --- Métodos auxiliares privados (Clean Code da Rubrica) ---

    private function exigirMetodo(string $metodoEsperado): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== $metodoEsperado) {
            http_response_code(405);
            header("Allow: {$metodoEsperado}");
            exit("Método não permitido. Use {$metodoEsperado}.");
        }
    }

    private function sanitizarEntrada(array $post): array
    {
        return [
            'id'         => (int) ($post['id'] ?? 0),
            'titulo'     => trim((string) ($post['titulo'] ?? '')),
            'descricao'  => trim((string) ($post['descricao'] ?? '')),
            'prioridade' => trim((string) ($post['prioridade'] ?? '')),
            'status'     => trim((string) ($post['status'] ?? '')),
        ];
    }

    private function validarDados(array $dados): ?string
    {
        $statusPermitidos      = ['Aberto', 'Em Andamento', 'Concluido'];
        $prioridadesPermitidas = ['Baixa', 'Media', 'Alta'];

        if ($dados['id'] <= 0) {
            http_response_code(400);
            return 'ID de chamado inválido.';
        }
        if ($dados['titulo'] === '' || mb_strlen($dados['titulo']) > 150) {
            return 'O título é obrigatório e deve ter no máximo 150 caracteres.';
        }
        if (!in_array($dados['prioridade'], $prioridadesPermitidas, true)) {
            return 'Prioridade inválida.';
        }
        if (!in_array($dados['status'], $statusPermitidos, true)) {
            return 'Status inválido. Use Aberto, Em Andamento ou Concluido.';
        }

        return null;
    }
}
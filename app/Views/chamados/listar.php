<?php
use App\Core\View;
/** @var array $chamados */
/** @var string $filtroAtual */
?>
<h2>Lista de Chamados</h2>

<?php require dirname(__DIR__) . '/partials/alertas.php'; ?>

<p>
    <strong>Filtrar por status:</strong>
    <a href="?url=chamado/listar">Todos</a> |
    <a href="?url=chamado/listar&status=Aberto">Abertos</a> |
    <a href="?url=chamado/listar&status=Em%20Andamento">Em Andamento</a> |
    <a href="?url=chamado/listar&status=Concluido">Concluídos</a>
</p>

<table border="1" cellpadding="8" cellspacing="0">
    <thead>
        <tr>
            <th>ID</th>
            <th>Título</th>
            <th>Prioridade</th>
            <th>Status</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($chamados)): ?>
            <tr><td colspan="5">Nenhum chamado encontrado.</td></tr>
        <?php else: ?>
            <?php foreach ($chamados as $c): ?>
                <tr>
                    <td><?= (int) $c['id'] ?></td>
                    <td><?= View::escapar($c['titulo']) ?></td>
                    <td><?= View::escapar($c['prioridade']) ?></td>
                    <td><?= View::escapar($c['status']) ?></td>
                    <td>
                        <a href="?url=chamado/editar&id=<?= (int) $c['id'] ?>">Editar</a>
                        <form method="POST" action="?url=chamado/excluir" style="display:inline;" onsubmit="return confirm('Excluir este chamado?');">
                            <?= View::csrfField() ?>
                            <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
                            <button type="submit">Excluir</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>
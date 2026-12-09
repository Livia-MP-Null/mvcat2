<?php
use App\Core\View;
/** @var array $chamado */
/** @var array $old */
$old = $old ?? [];
?>
<h2>Editar Chamado #<?= (int) $chamado['id'] ?></h2>

<?php require dirname(__DIR__) . '/partials/alertas.php'; ?>

<form method="POST" action="?url=chamado/atualizar">
    <?= View::csrfField() ?>
    <input type="hidden" name="id" value="<?= (int) $chamado['id'] ?>">

    <label>Título:</label><br>
    <input type="text" name="titulo" value="<?= View::escapar($old['titulo'] ?? $chamado['titulo']) ?>"><br><br>

    <label>Descrição:</label><br>
    <textarea name="descricao"><?= View::escapar($old['descricao'] ?? ($chamado['descricao'] ?? '')) ?></textarea><br><br>

    <label>Prioridade:</label><br>
    <?php $prioAtual = $old['prioridade'] ?? $chamado['prioridade']; ?>
    <select name="prioridade">
        <?php foreach (['Baixa', 'Media', 'Alta'] as $p): ?>
            <option value="<?= $p ?>" <?= $prioAtual === $p ? 'selected' : '' ?>><?= View::escapar($p) ?></option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Status:</label><br>
    <?php $statusAtual = $old['status'] ?? $chamado['status']; ?>
    <select name="status">
        <?php foreach (['Aberto', 'Em Andamento', 'Concluido'] as $s): ?>
            <option value="<?= $s ?>" <?= $statusAtual === $s ? 'selected' : '' ?>><?= View::escapar($s) ?></option>
        <?php endforeach; ?>
    </select><br><br>

    <button type="submit">Salvar Alterações</button>
    <a href="?url=chamado/listar">Cancelar</a>
</form>
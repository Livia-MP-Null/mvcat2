<?php
use App\Core\View;
$old = $old ?? [];
?>
<h2>Abrir Novo Chamado</h2>

<?php require dirname(__DIR__) . '/partials/alertas.php'; ?>

<form method="POST" action="?url=chamado/salvar">
    <?= View::csrfField() ?>

    <label>Título:</label><br>
    <input type="text" name="titulo" value="<?= View::escapar($old['titulo'] ?? '') ?>"><br><br>

    <label>Descrição:</label><br>
    <textarea name="descricao"><?= View::escapar($old['descricao'] ?? '') ?></textarea><br><br>

    <label>Prioridade:</label><br>
    <select name="prioridade">
        <?php foreach (['Baixa', 'Media', 'Alta'] as $p): ?>
            <option value="<?= $p ?>" <?= ($old['prioridade'] ?? 'Media') === $p ? 'selected' : '' ?>><?= View::escapar($p) ?></option>
        <?php endforeach; ?>
    </select><br><br>

    <button type="submit">Registrar Chamado</button>
    <a href="?url=chamado/listar">Voltar</a>
</form>
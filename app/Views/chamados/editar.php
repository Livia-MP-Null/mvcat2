<?php
/** @var array $chamado */
/** @var array $old */
/** @var string|null $erro */
$old = $old ?? [];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head><meta charset="UTF-8"><title>Editar Chamado</title></head>
<body>
    <h1>Editar Chamado #<?= (int)$chamado['id'] ?></h1>
    <?php if (!empty($erro)): ?><p style="color:red;"><?= htmlspecialchars($erro) ?></p><?php endif; ?>

    <form method="POST" action="/chamado/atualizar">
        <input type="hidden" name="id" value="<?= (int)$chamado['id'] ?>">

        <label>Título:</label><br>
        <input type="text" name="titulo" value="<?= htmlspecialchars($old['titulo'] ?? $chamado['titulo']) ?>"><br><br>

        <label>Descrição:</label><br>
        <textarea name="descricao"><?= htmlspecialchars($old['descricao'] ?? ($chamado['descricao'] ?? '')) ?></textarea><br><br>

        <label>Prioridade:</label><br>
        <?php $prioAtual = $old['prioridade'] ?? $chamado['prioridade']; ?>
        <select name="prioridade">
            <?php foreach (['Baixa', 'Media', 'Alta'] as $p): ?>
                <option value="<?= $p ?>" <?= $prioAtual === $p ? 'selected' : '' ?>><?= $p ?></option>
            <?php endforeach; ?>
        </select><br><br>

        <label>Status:</label><br>
        <?php $statusAtual = $old['status'] ?? $chamado['status']; ?>
        <select name="status">
            <?php foreach (['Aberto', 'Em Andamento', 'Concluido'] as $s): ?>
                <option value="<?= $s ?>" <?= $statusAtual === $s ? 'selected' : '' ?>><?= $s ?></option>
            <?php endforeach; ?>
        </select><br><br>

        <button type="submit">Salvar Alterações</button>
        <a href="/chamado">Voltar</a>
    </form>
</body>
</html>
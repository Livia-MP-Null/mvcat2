<?php
/** @var array $chamados */
/** @var string|null $erro */
/** @var string|null $sucesso */
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Chamados - LogiTech</title>
</head>
<body>
    <h1>Central de Suporte — LogiTech</h1>

    <?php if (!empty($erro)): ?>
        <p style="color: red; font-weight: bold;"><?= htmlspecialchars($erro) ?></p>
    <?php endif; ?>

    <?php if (!empty($sucesso)): ?>
        <p style="color: green; font-weight: bold;"><?= htmlspecialchars($sucesso) ?></p>
    <?php endif; ?>

    <p>
        <a href="/chamado/apiListar" target="_blank">Ver API REST (JSON)</a>
    </p>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Descrição</th>
                <th>Prioridade</th>
                <th>Status</th>
                <th>Técnico</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($chamados)): ?>
                <tr>
                    <td colspan="7">Nenhum chamado cadastrado.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($chamados as $c): ?>
                    <tr>
                        <td><?= (int) $c['id'] ?></td>
                        <td><?= htmlspecialchars((string) $c['titulo']) ?></td>
                        <td><?= htmlspecialchars((string) ($c['descricao'] ?? '')) ?></td>
                        <td><?= htmlspecialchars((string) $c['prioridade']) ?></td>
                        <td><?= htmlspecialchars((string) $c['status']) ?></td>
                        <td><?= htmlspecialchars((string) ($c['tecnico_nome'] ?? 'Não atribuído')) ?></td>
                        <td>
                            <a href="/chamado/editar/<?= (int) $c['id'] ?>">Editar</a> |
                            <a href="/chamado/excluir/<?= (int) $c['id'] ?>" onclick="return confirm('Deseja realmente excluir este chamado?');">Excluir</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
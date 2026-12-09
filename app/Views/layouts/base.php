<?php
/** @var string $conteudo */
/** @var string|null $tituloPagina */
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title><?= \App\Core\View::escapar($tituloPagina ?? 'LogiTech Sistemas') ?></title>
</head>
<body>
    <header>
        <h1>Central de Suporte — LogiTech</h1>
        <nav>
            <a href="?url=chamado/listar">Listar Chamados</a> |
            <a href="?url=chamado/criar">Novo Chamado</a>
        </nav>
        <hr>
    </header>

    <main>
        <?= $conteudo ?>
    </main>
</body>
</html>
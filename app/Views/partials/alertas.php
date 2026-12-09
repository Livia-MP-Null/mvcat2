<?php
use App\Core\View;
?>
<?php if (!empty($mensagem)): ?>
    <p style="color: green; font-weight: bold;"><?= View::escapar($mensagem) ?></p>
<?php endif; ?>

<?php if (!empty($erros) && is_array($erros)): ?>
    <ul style="color: red; font-weight: bold;">
        <?php foreach ($erros as $erroItem): ?>
            <li><?= View::escapar($erroItem) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
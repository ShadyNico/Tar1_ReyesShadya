<?php ob_start(); ?>
<h2>Enlaces por Categoría</h2>
<!-- Parte dónde hay que mostrar los enlaces categorizados -->
<?php foreach ($enlacesCategorizados as $categoria => $enlaces): ?>
<section class="card">
<h3><?= htmlspecialchars($categoria) ?></h3>
<ul>
<?php foreach ($enlaces as $e): ?>
<li><a href="<?= $e['url'] ?>" target="_blank"><?= $e['descripcion'] ?></a></li>
<?php endforeach; ?>
</ul>
</section>
<?php endforeach; ?>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/app.blade.php';
?>

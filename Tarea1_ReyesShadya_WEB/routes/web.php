<?php
// Simulación de rutas estilo Laravel
require_once __DIR__ . '/../app/Http/Controllers/LinksController.php';

$controller = new LinksController();
$controller->index();

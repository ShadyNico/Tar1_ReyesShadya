<?php
class LinksController {

    public function index() {
        require_once __DIR__ . '/../../Models/Link.php';
        $enlacesCategorizados = Link::getAll();
        require_once __DIR__ . '/../../../resources/views/links/index.blade.php';
    }
}

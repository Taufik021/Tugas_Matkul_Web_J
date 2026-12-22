<?php

require_once __DIR__ . '/Controller/KatalogController.php';

/**
 * Front Controller / Entry Point Week_7 (BangunSewa MVC).
 * Alur: User -> Request -> index.php -> KatalogController -> Process (Model) -> View
 */
$controller = new KatalogController();
$controller->handleRequest();

<?php
require_once 'controllers/ProductoController.php';
$controller = new ProductoController();
$action = $_GET['action'] ?? 'index';

if ($action == 'save') { $controller->save(); }
elseif ($action == 'edit') {
    $prod = $controller->producto->getById($_GET['id']);
    require 'views/form.php';
} elseif ($action == 'create') { require 'views/form.php'; }
elseif ($action == 'delete') { $controller->delete($_GET['id']); }
else { $controller->index(); }
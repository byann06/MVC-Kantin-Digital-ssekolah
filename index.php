<?php

require_once __DIR__ . '/controllers/KantinController.php';

$page = isset($_GET['page']) ? $_GET['page'] : 'home';
$item = isset($_GET['item']) ? $_GET['item'] : null;

$controller = new KantinController();

if ($page === 'kantin') {
    if ($item) {
        $controller->showDetail($item);
    } else {
        $controller->showAllMenus();
    }
} else {
 
    $controller->showAllMenus();
}

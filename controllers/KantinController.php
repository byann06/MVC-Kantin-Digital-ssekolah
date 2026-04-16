<?php

require_once __DIR__ . '/../models/MenuModel.php';

class KantinController {
    private $model;

    public function __construct() {
        $this->model = new MenuModel();
    }

    public function showAllMenus() {
        $menus = $this->model->getAllMenus();
        require_once __DIR__ . '/../views/tampilan_menu.php';
    }

    public function showDetail($slug) {
        $menu = $this->model->getMenuBySlug($slug);
        $allMenus = $this->model->getAllMenus();
        if ($menu) {
            require_once __DIR__ . '/../views/detail_menu.php';
        } else {
            require_once __DIR__ . '/../views/not_found.php';
        }
    }
}

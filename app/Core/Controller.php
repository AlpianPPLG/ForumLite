<?php

namespace App\Core;

class Controller {
    public function view($view, $data = []) {
        extract($data);
        require_once __DIR__ . '/../Views/' . $view . '.php';
    }

    public function redirect($url) {
        header("Location: " . BASE_URL . $url);
        exit;
    }
    
    public function json($data) {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}

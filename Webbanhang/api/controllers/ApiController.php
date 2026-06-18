<?php
namespace App\Api\Controllers;

abstract class ApiController {
    protected function json(array $data, int $status = 200) {
        http_response_code($status);
        echo json_encode($data); 
        exit;
    }

    protected function getBody() { 
        return json_decode(file_get_contents('php://input'), true) ?? []; 
    }

    protected function user() { 
        return $GLOBALS['user'] ?? null; 
    }
}

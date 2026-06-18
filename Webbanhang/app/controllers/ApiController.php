<?php
namespace App\Controllers;

// Stub controller to satisfy legacy MVC routing when /api endpoints are accessed via old router.
// It does not implement any functionality; actual API logic resides in api/controllers/*.php.
// Returning a JSON error if invoked.
class ApiController {
    public function __construct() {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['error' => 'Legacy route called. Use /api/... endpoints.']);
        exit;
    }
}

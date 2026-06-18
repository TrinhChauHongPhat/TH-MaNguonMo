<?php
namespace App\Api\Controllers;

class CategoryApiController extends ApiController {
    public function index() { 
        $this->json(['categories' => []]); 
    }
    
    public function show($params) { 
        $this->json(['category' => $params['id']]); 
    }
    
    public function create() { 
        $this->json(['message' => 'Category created'], 201); 
    }
    
    public function update($params) { 
        $this->json(['message' => 'Category updated: ' . $params['id']]); 
    }
    
    public function delete($params) {
        $hasProducts = false; // Mock DB check
        if ($hasProducts) {
            $this->json(['error' => 'Cannot delete, products exist in this category'], 400);
        }
        $this->json(['message' => 'Category deleted']);
    }
}

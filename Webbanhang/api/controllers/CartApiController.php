<?php
namespace App\Api\Controllers;

class CartApiController extends ApiController {
    public function index() { 
        $this->json(['cart' => [], 'total' => 0]); 
    }
    
    public function add() {
        $data = $this->getBody();
        if (($data['qty'] ?? 0) <= 0) {
            $this->json(['error' => 'Invalid quantity'], 400);
        }
        $this->json(['message' => 'Added to cart successfully']);
    }
    
    public function update($params) { 
        $this->json(['message' => 'Quantity updated for item: ' . $params['id']]); 
    }
    
    public function delete($params) { 
        $this->json(['message' => 'Item removed from cart: ' . $params['id']]); 
    }
    
    public function clear() { 
        $this->json(['message' => 'Cart cleared successfully']); 
    }
}

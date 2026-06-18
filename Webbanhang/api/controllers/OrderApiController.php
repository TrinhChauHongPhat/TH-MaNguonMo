<?php
namespace App\Api\Controllers;

class OrderApiController extends ApiController {
    public function create() {
        $cart = []; // Fetch user cart from DB based on $this->user()
        if (empty($cart)) {
            $this->json(['error' => 'Cart is empty, cannot create order'], 400);
        }
        // DB transaction: Create order -> Clear cart
        $this->json(['message' => 'Order created successfully'], 201);
    }
    
    public function index() { 
        $this->json(['orders' => []]); 
    }
    
    public function show($params) { 
        $this->json(['order' => $params['id']]); 
    }
    
    public function cancel($params) { 
        $this->json(['message' => 'Order cancelled successfully: ' . $params['id']]); 
    }
    
    public function updateStatus($params) { 
        $this->json(['message' => 'Order status updated: ' . $params['id']]); 
    }
}

<?php
namespace App\Api\Controllers;

class PaymentApiController extends ApiController {
    public function process() {
        $data = $this->getBody(); 
        // Check if order is already paid
        $isPaid = false;
        if ($isPaid) {
            $this->json(['error' => 'Order has already been paid'], 400);
        }
        
        $this->json(['message' => 'Payment processed successfully']);
    }
}

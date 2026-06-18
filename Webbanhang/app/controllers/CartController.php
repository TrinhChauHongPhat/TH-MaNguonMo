<?php
require_once('app/config/database.php');

class CartController {
    private $db;
    
    public function __construct() {
        $this->db = (new Database())->getConnection();
        
        
        // Khởi tạo giỏ hàng nếu chưa có
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
    }
    
    // Hiển thị giỏ hàng
    public function index() {
        $cart = $_SESSION['cart'];
        $total = 0;
        
        // Tính tổng tiền
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        
        // Cập nhật số lượng sản phẩm trong giỏ để hiển thị trên header
        $_SESSION['cart_count'] = array_sum(array_column($cart, 'quantity'));
        
        include 'app/views/cart/index.php';
    }
    
    // Thêm sản phẩm vào giỏ
    public function add() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $product_id = $_POST['product_id'] ?? 0;
            $name = $_POST['name'] ?? '';
            $price = $_POST['price'] ?? 0;
            $quantity = $_POST['quantity'] ?? 1;
            
            // Kiểm tra sản phẩm đã có trong giỏ chưa
            if (isset($_SESSION['cart'][$product_id])) {
                $_SESSION['cart'][$product_id]['quantity'] += $quantity;
            } else {
                $_SESSION['cart'][$product_id] = [
                    'id' => $product_id,
                    'name' => $name,
                    'price' => $price,
                    'quantity' => $quantity
                ];
            }
            
            // Cập nhật số lượng
            $_SESSION['cart_count'] = array_sum(array_column($_SESSION['cart'], 'quantity'));
            
            // Chuyển hướng về trang giỏ hàng hoặc trang sản phẩm
            header('Location: /Cart');
        }
    }
    
    // Cập nhật số lượng sản phẩm trong giỏ
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $product_id = $_POST['product_id'] ?? 0;
            $quantity = $_POST['quantity'] ?? 1;
            
            if ($quantity <= 0) {
                // Nếu số lượng <= 0 thì xóa sản phẩm
                unset($_SESSION['cart'][$product_id]);
            } else {
                // Cập nhật số lượng mới
                if (isset($_SESSION['cart'][$product_id])) {
                    $_SESSION['cart'][$product_id]['quantity'] = $quantity;
                }
            }
            
            // Cập nhật số lượng
            $_SESSION['cart_count'] = array_sum(array_column($_SESSION['cart'], 'quantity'));
            
            header('Location: /Cart');
        }
    }
    
    // Xóa sản phẩm khỏi giỏ
    public function remove() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $product_id = $_POST['product_id'] ?? 0;
            
            if (isset($_SESSION['cart'][$product_id])) {
                unset($_SESSION['cart'][$product_id]);
            }
            
            // Cập nhật số lượng
            $_SESSION['cart_count'] = array_sum(array_column($_SESSION['cart'], 'quantity'));
            
            header('Location: /Cart');
        }
    }
    
    // Xóa toàn bộ giỏ hàng
    public function clear() {
        $_SESSION['cart'] = [];
        $_SESSION['cart_count'] = 0;
        header('Location: /Cart');
    }
    
    // Thanh toán
    public function checkout() {
        // Kiểm tra đã đăng nhập chưa
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['error'] = 'Vui lòng đăng nhập để thanh toán!';
            header('Location: /Auth/login');
            return;
        }
        
        $cart = $_SESSION['cart'];
        if (empty($cart)) {
            header('Location: /Cart');
            return;
        }
        
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        
        include 'app/views/cart/checkout.php';
    }
}
?>
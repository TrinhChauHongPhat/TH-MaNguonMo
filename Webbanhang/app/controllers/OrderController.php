<?php
require_once('app/config/database.php');

class OrderController {
    private $db;
    
    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->db = (new Database())->getConnection();
    }
    
    // Hiển thị form thanh toán
    public function checkout() {
        // Kiểm tra đã đăng nhập chưa
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['error'] = 'Vui lòng đăng nhập để thanh toán!';
            header('Location: /Auth/login');
            return;
        }
        
        $cart = $_SESSION['cart'] ?? [];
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
    
    // Xử lý xác nhận đặt hàng
    public function submit() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Kiểm tra đã đăng nhập
            if (!isset($_SESSION['user_id'])) {
                header('Location: /Auth/login');
                return;
            }
            
            $user_id = $_SESSION['user_id'];
            $fullname = $_POST['fullname'] ?? '';
            $phone = $_POST['phone'] ?? '';
            $address = $_POST['address'] ?? '';
            $note = $_POST['note'] ?? '';
            
            $cart = $_SESSION['cart'] ?? [];
            if (empty($cart)) {
                header('Location: /Cart');
                return;
            }
            
            // Tính tổng tiền
            $total = 0;
            foreach ($cart as $item) {
                $total += $item['price'] * $item['quantity'];
            }
            
            try {
                // Bắt đầu transaction
                $this->db->beginTransaction();
                
                // 1. Thêm vào bảng orders
                $query = "INSERT INTO orders (user_id, fullname, phone, address, note, total, status, created_at) 
                          VALUES (:user_id, :fullname, :phone, :address, :note, :total, 'pending', NOW())";
                $stmt = $this->db->prepare($query);
                $stmt->bindParam(':user_id', $user_id);
                $stmt->bindParam(':fullname', $fullname);
                $stmt->bindParam(':phone', $phone);
                $stmt->bindParam(':address', $address);
                $stmt->bindParam(':note', $note);
                $stmt->bindParam(':total', $total);
                $stmt->execute();
                
                $order_id = $this->db->lastInsertId();
                
                // 2. Thêm vào bảng order_details
                $query = "INSERT INTO order_details (order_id, product_id, quantity, price) 
                          VALUES (:order_id, :product_id, :quantity, :price)";
                $stmt = $this->db->prepare($query);
                
                foreach ($cart as $item) {
                    $stmt->bindParam(':order_id', $order_id);
                    $stmt->bindParam(':product_id', $item['id']);
                    $stmt->bindParam(':quantity', $item['quantity']);
                    $stmt->bindParam(':price', $item['price']);
                    $stmt->execute();
                }
                
                // Commit transaction
                $this->db->commit();
                
                // Xóa giỏ hàng sau khi đặt hàng thành công
                $_SESSION['cart'] = [];
                $_SESSION['cart_count'] = 0;
                
                // Chuyển đến trang thành công
                $_SESSION['success'] = 'Đặt hàng thành công!';
                header('Location: /Order/success');
                
            } catch (Exception $e) {
                // Rollback nếu có lỗi
                $this->db->rollBack();
                $_SESSION['error'] = 'Đặt hàng thất bại: ' . $e->getMessage();
                header('Location: /Cart/checkout');
            }
        }
    }
    
    // Trang đặt hàng thành công
    public function success() {
        include 'app/views/order/success.php';
    }
    
    // Lịch sử đơn hàng
    public function history() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /Auth/login');
            return;
        }
        
        $user_id = $_SESSION['user_id'];
        
        $query = "SELECT * FROM orders WHERE user_id = :user_id ORDER BY created_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        $orders = $stmt->fetchAll(PDO::FETCH_OBJ);
        
        include 'app/views/order/history.php';
    }
    
    // Xem chi tiết đơn hàng
    public function detail($id) {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /Auth/login');
            return;
        }
        
        $user_id = $_SESSION['user_id'];
        
        // Lấy thông tin đơn hàng
        $query = "SELECT * FROM orders WHERE id = :id AND user_id = :user_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        $order = $stmt->fetch(PDO::FETCH_OBJ);
        
        if (!$order) {
            echo "<div class='container mt-4'><div class='alert alert-danger'>Không tìm thấy đơn hàng!</div></div>";
            return;
        }
        
        // Lấy chi tiết sản phẩm trong đơn hàng
        $query = "SELECT od.*, p.name as product_name 
                  FROM order_details od 
                  JOIN product p ON od.product_id = p.id 
                  WHERE od.order_id = :order_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':order_id', $id);
        $stmt->execute();
        $details = $stmt->fetchAll(PDO::FETCH_OBJ);
        
        include 'app/views/order/detail.php';
    }
}
?>
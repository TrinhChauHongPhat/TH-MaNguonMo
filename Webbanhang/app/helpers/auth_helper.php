<?php
/**
 * auth_helper.php - Hàm hỗ trợ kiểm tra đăng nhập và phân quyền
 */

// Kiểm tra người dùng đã đăng nhập chưa
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Kiểm tra người dùng có quyền admin không
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

// Yêu cầu đăng nhập, nếu chưa thì chuyển về trang login
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: /Auth/login');
        exit;
    }
}

// Yêu cầu quyền admin, nếu không thì chuyển về trang sản phẩm
function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        header('Location: /Products');
        exit;
    }
}
?>
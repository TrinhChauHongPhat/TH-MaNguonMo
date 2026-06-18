<?php
require_once('app/config/database.php');
require_once('app/models/UserModel.php');
require_once('app/helpers/auth_helper.php');

class AdminController {
    private $userModel;
    private $db;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        // Chỉ admin mới được truy cập controller này
        requireAdmin();

        $this->db = (new Database())->getConnection();
        $this->userModel = new UserModel($this->db);
    }

    // Hiển thị danh sách người dùng
    public function users() {
        $users = $this->userModel->getAllUsers();
        include 'app/views/admin/users.php';
    }

    // Khóa / mở khóa tài khoản
    public function toggleStatus($id) {
        if ($id == $_SESSION['user_id']) {
            $_SESSION['error'] = 'Bạn không thể thay đổi trạng thái của chính mình.';
            header('Location: /Admin/users');
            return;
        }
        $user = $this->userModel->getUserById($id);
        if ($user) {
            $newStatus = $user->is_active ? 0 : 1;
            $this->userModel->toggleUserStatus($id, $newStatus);
            $_SESSION['success'] = 'Cập nhật trạng thái thành công.';
        } else {
            $_SESSION['error'] = 'Người dùng không tồn tại.';
        }
        header('Location: /Admin/users');
    }

    // Xóa người dùng
    public function delete($id) {
        if ($id == $_SESSION['user_id']) {
            $_SESSION['error'] = 'Bạn không thể xóa tài khoản của chính mình.';
        } else {
            $this->userModel->deleteUser($id);
            $_SESSION['success'] = 'Đã xóa người dùng.';
        }
        header('Location: /Admin/users');
    }
}
?>
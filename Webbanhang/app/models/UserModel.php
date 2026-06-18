<?php
class UserModel {
    private $conn;
    private $table_name = "users";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Đăng ký
    public function register($username, $email, $password) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE username = :username OR email = :email";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            return ['error' => 'Tên đăng nhập hoặc email đã tồn tại!'];
        }

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $query = "INSERT INTO " . $this->table_name . " (username, email, password, role, is_active) 
                  VALUES (:username, :email, :password, 'user', 1)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $hashed_password);
        
        if ($stmt->execute()) {
            return ['success' => true];
        }
        return ['error' => 'Đăng ký thất bại!'];
    }

    // Đăng nhập
    public function login($username, $password) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE username = :username OR email = :username";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_OBJ);
        
        if ($user && password_verify($password, $user->password)) {
            return $user;
        }
        return false;
    }

    // Lấy user theo id
    public function getUserById($id) {
        $query = "SELECT id, username, email, role, is_active, avatar, email_verified_at 
                  FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    // Lấy user theo email
    public function getUserByEmail($email) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE email = :email";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    // Cập nhật hồ sơ (username, email, avatar)
    public function updateProfile($id, $username, $email, $avatar = null) {
        if ($avatar) {
            $query = "UPDATE " . $this->table_name . " SET username = :username, email = :email, avatar = :avatar WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':avatar', $avatar);
        } else {
            $query = "UPDATE " . $this->table_name . " SET username = :username, email = :email WHERE id = :id";
            $stmt = $this->conn->prepare($query);
        }
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':email', $email);
        return $stmt->execute();
    }

    // Đổi mật khẩu (sửa lỗi)
    public function changePassword($id, $oldPassword, $newPassword) {
        // Lấy mật khẩu cũ từ DB
        $query = "SELECT password FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_OBJ);

        if (!$user) {
            return false;
        }

        // Kiểm tra mật khẩu cũ
        if (!password_verify($oldPassword, $user->password)) {
            return false;
        }

        // Mã hóa mật khẩu mới
        $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
        $update = "UPDATE " . $this->table_name . " SET password = :password WHERE id = :id";
        $stmt = $this->conn->prepare($update);
        $stmt->bindParam(':password', $newHash);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    // Tạo token reset mật khẩu
    public function createResetToken($email) {
        $token = bin2hex(random_bytes(32));
        $expiry = date('Y-m-d H:i:s', strtotime('+1 hour'));
        $query = "UPDATE " . $this->table_name . " SET reset_token = :token, reset_token_expiry = :expiry WHERE email = :email";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':token', $token);
        $stmt->bindParam(':expiry', $expiry);
        $stmt->bindParam(':email', $email);
        return $stmt->execute() ? $token : false;
    }

    // Kiểm tra token reset
    public function checkResetToken($token) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE reset_token = :token AND reset_token_expiry > NOW()";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':token', $token);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    // Cập nhật mật khẩu bằng token
    public function updatePasswordByToken($token, $newPassword) {
        $hashed = password_hash($newPassword, PASSWORD_DEFAULT);
        $query = "UPDATE " . $this->table_name . " SET password = :password, reset_token = NULL, reset_token_expiry = NULL WHERE reset_token = :token";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':password', $hashed);
        $stmt->bindParam(':token', $token);
        return $stmt->execute();
    }

    // Tạo token xác thực email
    public function createVerificationToken($userId) {
        $token = bin2hex(random_bytes(32));
        $query = "UPDATE " . $this->table_name . " SET verification_token = :token WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':token', $token);
        $stmt->bindParam(':id', $userId);
        $stmt->execute();
        return $token;
    }

    // Xác thực email
    public function verifyEmail($token) {
        $query = "UPDATE " . $this->table_name . " SET email_verified_at = NOW(), verification_token = NULL WHERE verification_token = :token";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':token', $token);
        return $stmt->execute() && $stmt->rowCount() > 0;
    }

    // Remember Me
    public function getUserByRememberToken($token) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE remember_token = :token";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':token', $token);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    public function updateRememberToken($userId, $token) {
        $query = "UPDATE " . $this->table_name . " SET remember_token = :token WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':token', $token);
        $stmt->bindParam(':id', $userId);
        return $stmt->execute();
    }

    // Quản lý người dùng (admin)
    public function getAllUsers() {
        $query = "SELECT id, username, email, role, is_active, avatar, email_verified_at, created_at 
                  FROM " . $this->table_name . " ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function toggleUserStatus($id, $isActive) {
        $query = "UPDATE " . $this->table_name . " SET is_active = :is_active WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':is_active', $isActive);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function deleteUser($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
?>
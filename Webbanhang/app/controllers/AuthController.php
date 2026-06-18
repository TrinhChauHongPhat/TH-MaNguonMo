<?php
require_once('app/config/database.php');
require_once('app/models/UserModel.php');

class AuthController {
    private $userModel;
    private $db;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->db = (new Database())->getConnection();
        $this->userModel = new UserModel($this->db);
    }

    // Hiển thị form đăng nhập
    public function login() {
        include 'app/views/auth/login.php';
    }

    // Xử lý đăng nhập
    public function doLogin() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';
            $remember = isset($_POST['remember']);
    
            $user = $this->userModel->login($username, $password);
            
            if ($user && $user->is_active == 1) {
                // === BUỘC XÓA SESSION VÀ COOKIE CŨ HOÀN TOÀN ===
                // Xóa cookie remember_me cũ nếu có
                if (isset($_COOKIE['remember_me'])) {
                    setcookie('remember_me', '', time() - 3600, '/');
                }
                // Xóa session hiện tại và tạo session mới
                session_unset();
                session_destroy();
                session_start(); // Bắt đầu session mới
                
                // Gán session mới từ database
                $_SESSION['user_id'] = $user->id;
                $_SESSION['username'] = $user->username;
                $_SESSION['role'] = $user->role; // Lấy trực tiếp từ DB
                $_SESSION['avatar'] = $user->avatar;
    
                if ($remember) {
                    $token = bin2hex(random_bytes(32));
                    $this->userModel->updateRememberToken($user->id, $token);
                    setcookie('remember_me', $token, time() + 86400 * 30, '/');
                } else {
                    // Nếu không chọn remember, đảm bảo xóa token cũ trong DB
                    $this->userModel->updateRememberToken($user->id, null);
                }
    
                if (empty($user->email_verified_at)) {
                    $_SESSION['warning'] = 'Vui lòng xác thực email để đầy đủ tính năng.';
                }
                header('Location: /Products');
                exit;
            } else {
                $error = $user ? 'Tài khoản đã bị khóa!' : 'Sai tên đăng nhập hoặc mật khẩu!';
                include 'app/views/auth/login.php';
            }
        }
    }

    // Ghi nhớ đăng nhập (Remember Me)
    public function checkRememberMe() {
        if (!isset($_SESSION['user_id']) && isset($_COOKIE['remember_me'])) {
            $token = $_COOKIE['remember_me'];
            $user = $this->userModel->getUserByRememberToken($token);
            if ($user && $user->is_active == 1) {
                $_SESSION['user_id'] = $user->id;
                $_SESSION['username'] = $user->username;
                $_SESSION['role'] = $user->role;
                $_SESSION['avatar'] = $user->avatar;
            }
        }
    }

    // Đăng xuất
    public function logout() {
        if (isset($_SESSION['user_id'])) {
            $this->userModel->updateRememberToken($_SESSION['user_id'], null);
        }
        setcookie('remember_me', '', time() - 3600, '/');
        session_destroy();
        header('Location: /Products');
    }

    // Hiển thị form đăng ký
    public function register() {
        include 'app/views/auth/register.php';
    }

    // Xử lý đăng ký
    public function doRegister() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = $_POST['username'] ?? '';
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';

            $errors = [];
            if (empty($username)) $errors[] = 'Vui lòng nhập tên đăng nhập';
            if (empty($email)) $errors[] = 'Vui lòng nhập email';
            if (empty($password)) $errors[] = 'Vui lòng nhập mật khẩu';
            if ($password !== $confirm_password) $errors[] = 'Mật khẩu xác nhận không khớp';
            if (strlen($password) < 6) $errors[] = 'Mật khẩu phải có ít nhất 6 ký tự';

            if (!empty($errors)) {
                include 'app/views/auth/register.php';
                return;
            }

            $result = $this->userModel->register($username, $email, $password);
            
            if (isset($result['success'])) {
                // Tạo token xác thực email (tuỳ chọn, có thể bỏ qua nếu chưa cấu hình mail)
                // $userId = $this->db->lastInsertId();
                // $token = $this->userModel->createVerificationToken($userId);
                // $verificationLink = "http://{$_SERVER['HTTP_HOST']}/Auth/verifyEmail?token={$token}";
                // $_SESSION['success'] = 'Đăng ký thành công! Vui lòng kiểm tra email để xác thực.';
                $_SESSION['success'] = 'Đăng ký thành công! Vui lòng đăng nhập.';
                header('Location: /Auth/login');
            } else {
                $errors = [$result['error']];
                include 'app/views/auth/register.php';
            }
        }
    }

    // Quên mật khẩu - form
    public function forgotPassword() {
        include 'app/views/auth/forgot_password.php';
    }

    // Xử lý gửi link reset
    public function doForgotPassword() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email = $_POST['email'] ?? '';
            $user = $this->userModel->getUserByEmail($email);
            if ($user) {
                $token = $this->userModel->createResetToken($email);
                $link = "http://{$_SERVER['HTTP_HOST']}/Auth/resetPassword?token={$token}";
                // Ở đây bạn cần gửi mail. Tạm thời thông báo link:
                $_SESSION['success'] = "Link reset đã được gửi (demo: $link)";
            } else {
                $_SESSION['error'] = 'Email không tồn tại.';
            }
            header('Location: /Auth/forgotPassword');
        }
    }

    // Hiển thị form đặt lại mật khẩu
    public function resetPassword() {
        $token = $_GET['token'] ?? '';
        $user = $this->userModel->checkResetToken($token);
        if (!$user) {
            $_SESSION['error'] = 'Token không hợp lệ hoặc đã hết hạn.';
            header('Location: /Auth/login');
            exit;
        }
        include 'app/views/auth/reset_password.php';
    }

    // Xử lý đặt lại mật khẩu
    public function doResetPassword() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $token = $_POST['token'] ?? '';
            $password = $_POST['password'] ?? '';
            $confirm = $_POST['confirm_password'] ?? '';
            if ($password !== $confirm) {
                $_SESSION['error'] = 'Mật khẩu xác nhận không khớp.';
                header("Location: /Auth/resetPassword?token={$token}");
                return;
            }
            if (strlen($password) < 6) {
                $_SESSION['error'] = 'Mật khẩu phải có ít nhất 6 ký tự.';
                header("Location: /Auth/resetPassword?token={$token}");
                return;
            }
            if ($this->userModel->updatePasswordByToken($token, $password)) {
                $_SESSION['success'] = 'Đặt lại mật khẩu thành công. Vui lòng đăng nhập.';
                header('Location: /Auth/login');
            } else {
                $_SESSION['error'] = 'Có lỗi xảy ra, vui lòng thử lại.';
                header("Location: /Auth/resetPassword?token={$token}");
            }
        }
    }

    // Xác thực email
    public function verifyEmail() {
        $token = $_GET['token'] ?? '';
        if ($this->userModel->verifyEmail($token)) {
            $_SESSION['success'] = 'Xác thực email thành công!';
        } else {
            $_SESSION['error'] = 'Token không hợp lệ.';
        }
        header('Location: /Auth/login');
    }

    // Hồ sơ cá nhân
    public function profile() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /Auth/login');
            return;
        }
        $user = $this->userModel->getUserById($_SESSION['user_id']);
        include 'app/views/auth/profile.php';
    }

    // Cập nhật hồ sơ
    public function updateProfile() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /Auth/login');
            return;
        }
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_SESSION['user_id'];
            $username = $_POST['username'] ?? '';
            $email = $_POST['email'] ?? '';
            $avatar = null;

            if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] == 0) {
                $target_dir = "public/uploads/avatars/";
                if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);
                $ext = pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION);
                $filename = 'user_' . $id . '_' . time() . '.' . $ext;
                $target_file = $target_dir . $filename;
                if (move_uploaded_file($_FILES['avatar']['tmp_name'], $target_file)) {
                    $avatar = $filename;
                    // Xóa ảnh cũ nếu có
                    if (!empty($_SESSION['avatar']) && file_exists($target_dir . $_SESSION['avatar'])) {
                        unlink($target_dir . $_SESSION['avatar']);
                    }
                    $_SESSION['avatar'] = $avatar;
                }
            }

            if ($this->userModel->updateProfile($id, $username, $email, $avatar)) {
                $_SESSION['username'] = $username;
                $_SESSION['success'] = 'Cập nhật hồ sơ thành công!';
            } else {
                $_SESSION['error'] = 'Cập nhật thất bại.';
            }
            header('Location: /Auth/profile');
        }
    }

    // Đổi mật khẩu - hiển thị form
    public function changePassword() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /Auth/login');
            return;
        }
        include 'app/views/auth/change_password.php';
    }

    // Xử lý đổi mật khẩu
    public function doChangePassword() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /Auth/login');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $old = $_POST['old_password'] ?? '';
            $new = $_POST['new_password'] ?? '';
            $confirm = $_POST['confirm_password'] ?? '';

            if ($new !== $confirm) {
                $_SESSION['error'] = 'Mật khẩu mới không khớp.';
                header('Location: /Auth/changePassword');
                return;
            }
            if (strlen($new) < 6) {
                $_SESSION['error'] = 'Mật khẩu mới phải có ít nhất 6 ký tự.';
                header('Location: /Auth/changePassword');
                return;
            }

            $result = $this->userModel->changePassword($_SESSION['user_id'], $old, $new);
            if ($result) {
                $_SESSION['success'] = 'Đổi mật khẩu thành công!';
            } else {
                $_SESSION['error'] = 'Mật khẩu cũ không đúng.';
            }
            header('Location: /Auth/changePassword');
        }
    }
}
?>
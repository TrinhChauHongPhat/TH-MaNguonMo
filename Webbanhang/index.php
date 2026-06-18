<?php
session_start();

// THÊM DÒNG NÀY ĐỂ NẠP HELPER PHÂN QUYỀN
require_once 'app/helpers/auth_helper.php';

// Autoload các model và controller cần thiết
require_once 'app/config/database.php';
require_once 'app/models/UserModel.php';
require_once 'app/models/ProductModel.php';
require_once 'app/models/CategoryModel.php';
require_once 'app/controllers/AuthController.php';
require_once 'app/controllers/ProductsController.php';
require_once 'app/controllers/CartController.php';
require_once 'app/controllers/CategoryController.php';
require_once 'app/controllers/OrderController.php';
require_once 'app/controllers/AdminController.php';

// Xử lý ghi nhớ đăng nhập (Remember Me)
$auth = new AuthController();
$auth->checkRememberMe();

// 1. Lấy và làm sạch URL
$url = $_GET['url'] ?? '';
$url = rtrim($url, '/');
$url = filter_var($url, FILTER_SANITIZE_URL);
$url = explode('/', $url);

// 2. Xác định tên Controller (viết hoa chữ cái đầu)
$controllerName = isset($url[0]) && $url[0] != '' ? ucfirst(strtolower($url[0])) . 'Controller' : 'ProductsController';

// 3. Xác định tên Action (hàm bên trong controller)
$action = isset($url[1]) && $url[1] != '' ? strtolower($url[1]) : 'index';

// 4. Lấy tham số (phần còn lại sau action)
$params = array_slice($url, 2);

// 5. Kiểm tra file Controller có tồn tại
$controllerFile = 'app/controllers/' . $controllerName . '.php';
if (!file_exists($controllerFile)) {
    die("Lỗi: Không tìm thấy file controller: " . $controllerFile);
}

// 6. Nạp file Controller
require_once $controllerFile;

// 7. Kiểm tra class có tồn tại
if (!class_exists($controllerName)) {
    die("Lỗi: Class $controllerName không tồn tại trong file $controllerFile");
}

// 8. Khởi tạo đối tượng Controller
$controller = new $controllerName();

// 9. Kiểm tra action có tồn tại
if (!method_exists($controller, $action)) {
    die("Lỗi: Hàm '$action' không tồn tại trong class '$controllerName'");
}

// 10. Gọi action với các tham số
call_user_func_array([$controller, $action], $params);
?>
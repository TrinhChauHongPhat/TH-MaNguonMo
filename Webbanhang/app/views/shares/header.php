<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý sản phẩm</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        .product-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 5px;
        }
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }
        .price {
            color: #e74c3c;
            font-weight: bold;
            font-size: 1.2rem;
        }
        .price-large {
            font-size: 1.5rem;
            color: #e74c3c;
            font-weight: bold;
        }
        .description {
            color: #666;
            font-size: 0.9rem;
        }
        .navbar-brand i {
            margin-right: 8px;
        }
        .table-actions {
            display: flex;
            gap: 5px;
        }
        .btn-action {
            padding: 5px 10px;
            font-size: 12px;
        }
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 60px 0;
            margin-bottom: 40px;
            border-radius: 0 0 20px 20px;
        }
        .cart-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background: #e74c3c;
            color: white;
            border-radius: 50%;
            padding: 2px 6px;
            font-size: 10px;
        }
        .nav-cart {
            position: relative;
        }
        .dropdown-item i {
            margin-right: 8px;
        }
        .avatar-small {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 5px;
        }
        .alert-flash {
            position: fixed;
            top: 80px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
            animation: fadeOut 5s forwards;
        }
        @keyframes fadeOut {
            0% { opacity: 1; }
            70% { opacity: 1; }
            100% { opacity: 0; visibility: hidden; }
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="/Products">
            <i class="fas fa-store"></i>
            Quản lý sản phẩm
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" 
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ml-auto">
                <!-- Menu Danh mục Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="categoryDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-folder"></i> Danh mục
                    </a>
                    <div class="dropdown-menu" aria-labelledby="categoryDropdown">
                        <a class="dropdown-item" href="/Products?category=1">
                            <i class="fas fa-mobile-alt"></i> Điện thoại
                        </a>
                        <a class="dropdown-item" href="/Products?category=2">
                            <i class="fas fa-laptop"></i> Laptop
                        </a>
                        <a class="dropdown-item" href="/Products?category=3">
                            <i class="fas fa-tablet-alt"></i> Máy tính bảng
                        </a>
                        <a class="dropdown-item" href="/Products?category=4">
                            <i class="fas fa-headphones"></i> Phụ kiện
                        </a>
                        <a class="dropdown-item" href="/Products?category=5">
                            <i class="fas fa-music"></i> Thiết bị âm thanh
                        </a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="/Products">
                            <i class="fas fa-list"></i> Tất cả sản phẩm
                        </a>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/Products">
                        <i class="fas fa-list"></i> Sản phẩm
                    </a>
                </li>
                
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item">
                        <a class="nav-link nav-cart" href="/Cart">
                            <i class="fas fa-shopping-cart"></i> Giỏ hàng
                            <?php if (isset($_SESSION['cart_count']) && $_SESSION['cart_count'] > 0): ?>
                                <span class="cart-badge"><?= $_SESSION['cart_count'] ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                    
                    <!-- CHỈ HIỂN THỊ NẾU LÀ ADMIN (đã sửa) -->
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="/Products/add">
                                <i class="fas fa-plus-circle"></i> Thêm sản phẩm
                            </a>
                        </li>
                    <?php endif; ?>
                    
                    <!-- Dropdown user với avatar -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown">
                            <?php if (!empty($_SESSION['avatar'])): ?>
                                <img src="/public/uploads/avatars/<?= htmlspecialchars($_SESSION['avatar']) ?>" 
                                     class="avatar-small" alt="Avatar">
                            <?php else: ?>
                                <i class="fas fa-user-circle fa-lg"></i>
                            <?php endif; ?>
                            <?= htmlspecialchars($_SESSION['username']) ?>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right">
                            <a class="dropdown-item" href="/Auth/profile">
                                <i class="fas fa-id-card"></i> Hồ sơ cá nhân
                            </a>
                            <a class="dropdown-item" href="/Auth/changePassword">
                                <i class="fas fa-key"></i> Đổi mật khẩu
                            </a>
                            <a class="dropdown-item" href="/Cart">
                                <i class="fas fa-shopping-cart"></i> Giỏ hàng
                            </a>
                            <a class="dropdown-item" href="/Order/history">
                                <i class="fas fa-history"></i> Lịch sử đơn hàng
                            </a>
                            <!-- CHỈ HIỂN THỊ NẾU LÀ ADMIN -->
                            <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="/Admin/users">
                                    <i class="fas fa-users-cog"></i> Quản lý người dùng
                                </a>
                            <?php endif; ?>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="/Auth/logout">
                                <i class="fas fa-sign-out-alt"></i> Đăng xuất
                            </a>
                        </div>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="/Cart">
                            <i class="fas fa-shopping-cart"></i> Giỏ hàng
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/Auth/login">
                            <i class="fas fa-sign-in-alt"></i> Đăng nhập
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/Auth/register">
                            <i class="fas fa-user-plus"></i> Đăng ký
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<div class="hero-section text-center">
    <div class="container">
        <h1 class="display-4">
            <i class="fas fa-boxes"></i> Quản lý sản phẩm
        </h1>
        <p class="lead">Hệ thống quản lý sản phẩm chuyên nghiệp và hiệu quả</p>
    </div>
</div>

<div class="container mt-4">
    <!-- Hiển thị thông báo flash -->
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i> <?= $_SESSION['success'] ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle"></i> <?= $_SESSION['error'] ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['warning'])): ?>
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <i class="fas fa-info-circle"></i> <?= $_SESSION['warning'] ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <?php unset($_SESSION['warning']); ?>
    <?php endif; ?>
</div>
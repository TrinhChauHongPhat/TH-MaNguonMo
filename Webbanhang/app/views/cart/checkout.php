<?php include 'app/views/shares/header.php'; ?>

<h2><i class="fas fa-credit-card"></i> Thanh toán</h2>

<div class="row">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Thông tin nhận hàng</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="/Order/submit">
                    <div class="form-group">
                        <label>Họ tên</label>
                        <input type="text" name="fullname" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Số điện thoại</label>
                        <input type="tel" name="phone" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Địa chỉ giao hàng</label>
                        <textarea name="address" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Ghi chú (nếu có)</label>
                        <textarea name="note" class="form-control" rows="2"></textarea>
                    </div>
                    <button type="submit" class="btn btn-success btn-block">
                        <i class="fas fa-check-circle"></i> Xác nhận đặt hàng
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">Đơn hàng của bạn</h5>
            </div>
            <div class="card-body">
                <?php foreach ($cart as $item): ?>
                    <div class="d-flex justify-content-between mb-2">
                        <span><?= htmlspecialchars($item['name']) ?> x <?= $item['quantity'] ?></span>
                        <span class="price"><?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?>đ</span>
                    </div>
                <?php endforeach; ?>
                <hr>
                <div class="d-flex justify-content-between">
                    <strong>Tổng cộng:</strong>
                    <strong class="price-large"><?= number_format($total, 0, ',', '.') ?>đ</strong>
                </div>
            </div>
        </div>
        
        <a href="/Cart" class="btn btn-secondary btn-block mt-3">
            <i class="fas fa-arrow-left"></i> Quay lại giỏ hàng
        </a>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>
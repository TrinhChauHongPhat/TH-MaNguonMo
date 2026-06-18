<?php include 'app/views/shares/header.php'; ?>

<h2><i class="fas fa-shopping-cart"></i> Giỏ hàng của bạn</h2>

<?php if (empty($cart)): ?>
    <div class="alert alert-info text-center">
        <i class="fas fa-info-circle fa-2x mb-3"></i>
        <h4>Giỏ hàng trống!</h4>
        <p>Hãy <a href="/Products" class="alert-link">tiếp tục mua sắm</a>.</p>
    </div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead class="thead-light">
                <tr class="text-center">
                    <th>Sản phẩm</th>
                    <th>Đơn giá</th>
                    <th>Số lượng</th>
                    <th>Thành tiền</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cart as $item): ?>
                    <tr>
                        <td><?= htmlspecialchars($item['name']) ?></td>
                        <td class="text-center"><?= number_format($item['price'], 0, ',', '.') ?>đ</td>
                        <td class="text-center" style="width: 150px;">
                            <form method="POST" action="/Cart/update" class="form-inline">
                                <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
                                <input type="number" name="quantity" value="<?= $item['quantity'] ?>" 
                                       min="1" class="form-control form-control-sm" style="width: 70px;">
                                <button type="submit" class="btn btn-sm btn-primary ml-2">
                                    <i class="fas fa-sync-alt"></i>
                                </button>
                            </form>
                        </td>
                        <td class="text-center price"><?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?>đ</td>
                        <td class="text-center">
                            <form method="POST" action="/Cart/remove">
                                <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Xóa sản phẩm này?')">
                                    <i class="fas fa-trash"></i> Xóa
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr class="table-active">
                    <td colspan="3" class="text-right"><strong>Tổng cộng:</strong></td>
                    <td class="text-center price-large"><?= number_format($total, 0, ',', '.') ?>đ</td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
    </div>
    
    <div class="d-flex justify-content-between mt-3">
        <a href="/Products" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Tiếp tục mua sắm
        </a>
        <div>
            <form method="POST" action="/Cart/clear" class="d-inline">
                <button type="submit" class="btn btn-danger" onclick="return confirm('Xóa toàn bộ giỏ hàng?')">
                    <i class="fas fa-trash-alt"></i> Xóa tất cả
                </button>
            </form>
            <a href="/Cart/checkout" class="btn btn-success ml-2">
                <i class="fas fa-credit-card"></i> Thanh toán
            </a>
        </div>
    </div>
<?php endif; ?>

<?php include 'app/views/shares/footer.php'; ?>
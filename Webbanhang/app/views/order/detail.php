<?php include 'app/views/shares/header.php'; ?>

<div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">
            <i class="fas fa-info-circle"></i> Chi tiết đơn hàng #<?= $order->id ?>
        </h5>
    </div>
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-md-6">
                <h6>Thông tin người nhận</h6>
                <p>
                    <strong>Họ tên:</strong> <?= htmlspecialchars($order->fullname) ?><br>
                    <strong>Số điện thoại:</strong> <?= htmlspecialchars($order->phone) ?><br>
                    <strong>Địa chỉ:</strong> <?= htmlspecialchars($order->address) ?><br>
                    <strong>Ghi chú:</strong> <?= htmlspecialchars($order->note ?: 'Không có') ?>
                </p>
            </div>
            <div class="col-md-6">
                <h6>Thông tin đơn hàng</h6>
                <p>
                    <strong>Ngày đặt:</strong> <?= date('d/m/Y H:i', strtotime($order->created_at)) ?><br>
                    <strong>Trạng thái:</strong> 
                    <?php
                    $status_text = [
                        'pending' => 'Chờ xử lý',
                        'processing' => 'Đang xử lý',
                        'completed' => 'Hoàn thành',
                        'cancelled' => 'Đã hủy'
                    ];
                    ?>
                    <span class="badge badge-info"><?= $status_text[$order->status] ?? $order->status ?></span>
                </p>
            </div>
        </div>
        
        <h6>Danh sách sản phẩm</h6>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="thead-light">
                    <tr class="text-center">
                        <th>Sản phẩm</th>
                        <th>Đơn giá</th>
                        <th>Số lượng</th>
                        <th>Thành tiền</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($details as $item): ?>
                        <tr>
                            <td><?= htmlspecialchars($item->product_name) ?></td>
                            <td class="text-center"><?= number_format($item->price, 0, ',', '.') ?>đ</td>
                            <td class="text-center"><?= $item->quantity ?></td>
                            <td class="text-center price"><?= number_format($item->price * $item->quantity, 0, ',', '.') ?>đ</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr class="table-active">
                        <td colspan="3" class="text-right"><strong>Tổng cộng:</strong></td>
                        <td class="text-center price-large"><?= number_format($order->total, 0, ',', '.') ?>đ</td>
                    </tr>
                </tfoot>
            </table>
        </div>
        
        <div class="text-center mt-3">
            <a href="/Order/history" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Quay lại lịch sử
            </a>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>
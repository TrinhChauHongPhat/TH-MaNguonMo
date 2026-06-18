<?php include 'app/views/shares/header.php'; ?>

<div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">
            <i class="fas fa-info-circle"></i> Chi tiết sản phẩm
        </h5>
    </div>
    <div class="card-body">
        <?php if ($product): ?>
            <div class="row">
                <div class="col-md-5">
                    <?php if (!empty($product->image)): ?>
                        <img src="/public/images/<?= htmlspecialchars($product->image) ?>" 
                             class="img-fluid rounded" alt="<?= htmlspecialchars($product->name) ?>">
                    <?php else: ?>
                        <div class="bg-secondary text-white text-center p-5 rounded">
                            <i class="fas fa-image fa-5x"></i>
                            <p>Chưa có hình ảnh</p>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="col-md-7">
                    <h2><?= htmlspecialchars($product->name) ?></h2>
                    <p class="text-muted"><?= htmlspecialchars($product->description) ?></p>
                    <h3 class="price text-danger">
                        <?= number_format($product->price, 0, ',', '.') ?>đ
                    </h3>
                    <p><strong>Danh mục:</strong> 
                        <span class="badge badge-info"><?= htmlspecialchars($product->category_name ?? 'Chưa phân loại') ?></span>
                    </p>
                    
                    <hr>
                    
                    <form method="POST" action="/Cart/add">
                        <input type="hidden" name="product_id" value="<?= $product->id ?>">
                        <input type="hidden" name="name" value="<?= htmlspecialchars($product->name) ?>">
                        <input type="hidden" name="price" value="<?= $product->price ?>">
                        
                        <div class="form-group row">
                            <label for="quantity" class="col-sm-3 col-form-label">Số lượng:</label>
                            <div class="col-sm-3">
                                <input type="number" name="quantity" id="quantity" 
                                       class="form-control" value="1" min="1" required>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-success btn-lg">
                            <i class="fas fa-cart-plus"></i> Thêm vào giỏ hàng
                        </button>
                        <a href="/Products" class="btn btn-secondary btn-lg">
                            <i class="fas fa-arrow-left"></i> Quay lại
                        </a>
                    </form>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-danger text-center">
                <i class="fas fa-exclamation-triangle fa-2x mb-3"></i>
                <h4>Không tìm thấy sản phẩm!</h4>
                <a href="/Products" class="btn btn-primary">Quay lại danh sách</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>
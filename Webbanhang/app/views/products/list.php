<?php include 'app/views/shares/header.php'; ?>

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="mb-0">
                <i class="fas fa-boxes"></i> Danh sách sản phẩm
            </h2>
            <a href="/Products/add" class="btn btn-success">
                <i class="fas fa-plus-circle"></i> Thêm sản phẩm mới
            </a>
        </div>
    </div>
</div>

<?php if (!empty($products)): ?>
    <div class="row">
        <?php foreach ($products as $product): ?>
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="card h-100 shadow-sm border-0 rounded-3">
                    <!-- Hình ảnh sản phẩm -->
                    <div class="text-center p-3 bg-light rounded-top">
                        <?php if (!empty($product->image) && file_exists('public/images/' . $product->image)): ?>
                            <img src="/public/images/<?= $product->image ?>" 
                                 class="img-fluid" 
                                 style="height: 180px; object-fit: contain;"
                                 alt="<?= htmlspecialchars($product->name) ?>">
                        <?php else: ?>
                            <div class="bg-secondary text-white d-flex align-items-center justify-content-center rounded" style="height: 180px;">
                                <i class="fas fa-image fa-3x"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="card-body">
                        <!-- Tên sản phẩm -->
                        <h6 class="card-title fw-bold">
                            <a href="/Products/show/<?= $product->id ?>" class="text-dark text-decoration-none">
                                <?= htmlspecialchars($product->name) ?>
                            </a>
                        </h6>
                        
                        <!-- Mô tả ngắn -->
                        <p class="card-text text-muted small">
                            <?php 
                            $description = htmlspecialchars($product->description ?? '', ENT_QUOTES, 'UTF-8');
                            echo strlen($description) > 60 ? substr($description, 0, 60) . '...' : $description;
                            ?>
                        </p>
                        
                        <!-- Giá -->
                        <div class="mt-2">
                            <span class="text-danger fw-bold fs-5">
                                <?= number_format($product->price, 0, ',', '.') ?>đ
                            </span>
                        </div>
                        
                        <!-- Danh mục -->
                        <div class="mt-2">
                            <span class="badge bg-secondary">
                                <i class="fas fa-tag"></i>
                                <?= htmlspecialchars($product->category_name ?? 'Chưa phân loại') ?>
                            </span>
                        </div>
                    </div>
                    
                    <div class="card-footer bg-white border-0 pb-3">
                        <div class="d-flex gap-2">
                            <a href="/Products/show/<?= $product->id ?>" 
                               class="btn btn-info btn-sm flex-grow-1" 
                               title="Xem chi tiết">
                                <i class="fas fa-eye"></i> Xem
                            </a>
                            <a href="/Products/edit/<?= $product->id ?>" 
                               class="btn btn-warning btn-sm flex-grow-1" 
                               title="Sửa sản phẩm">
                                <i class="fas fa-edit"></i> Sửa
                            </a>
                            <a href="/Products/delete/<?= $product->id ?>" 
                               class="btn btn-danger btn-sm flex-grow-1" 
                               onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?')"
                               title="Xóa sản phẩm">
                                <i class="fas fa-trash"></i> Xóa
                            </a>
                        </div>
                        <div class="mt-2">
                            <form method="POST" action="/Cart/add">
                                <input type="hidden" name="product_id" value="<?= $product->id ?>">
                                <input type="hidden" name="name" value="<?= htmlspecialchars($product->name) ?>">
                                <input type="hidden" name="price" value="<?= $product->price ?>">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="btn btn-primary btn-sm w-100">
                                    <i class="fas fa-cart-plus"></i> Thêm vào giỏ
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="alert alert-info text-center py-5">
        <i class="fas fa-info-circle fa-3x mb-3"></i>
        <h4 class="alert-heading">Chưa có sản phẩm nào!</h4>
        <p>Hãy <a href="/Products/add" class="alert-link">thêm sản phẩm đầu tiên</a> để bắt đầu.</p>
    </div>
<?php endif; ?>

<style>
    .card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.15) !important;
    }
    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
    }
    .btn-primary:hover {
        background: linear-gradient(135deg, #5a67d8 0%, #6b3fa0 100%);
    }
    .gap-2 {
        gap: 8px;
    }
    .flex-grow-1 {
        flex-grow: 1;
    }
    .d-flex {
        display: flex;
    }
</style>

<?php include 'app/views/shares/footer.php'; ?>
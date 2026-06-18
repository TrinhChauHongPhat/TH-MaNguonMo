<?php include 'app/views/shares/header.php'; ?>

<div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">
            <i class="fas fa-plus-circle"></i> Thêm sản phẩm mới
        </h5>
    </div>
    <div class="card-body">
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <h5><i class="fas fa-exclamation-triangle"></i> Lỗi!</h5>
                <ul class="mb-0">
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="/Products/save" enctype="multipart/form-data">
            <div class="form-group">
                <label for="name">
                    <i class="fas fa-tag"></i> Tên sản phẩm <span class="text-danger">*</span>
                </label>
                <input type="text" id="name" name="name" class="form-control" 
                       placeholder="Nhập tên sản phẩm..." required>
            </div>
            
            <div class="form-group">
                <label for="description">
                    <i class="fas fa-align-left"></i> Mô tả <span class="text-danger">*</span>
                </label>
                <textarea id="description" name="description" class="form-control" 
                          rows="4" placeholder="Nhập mô tả sản phẩm..." required></textarea>
            </div>
            
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="price">
                        <i class="fas fa-dollar-sign"></i> Giá <span class="text-danger">*</span>
                    </label>
                    <input type="number" id="price" name="price" class="form-control" 
                           placeholder="Nhập giá sản phẩm" step="1000" required>
                </div>
                
                <div class="form-group col-md-6">
                    <label for="category_id">
                        <i class="fas fa-folder"></i> Danh mục <span class="text-danger">*</span>
                    </label>
                    <select id="category_id" name="category_id" class="form-control" required>
                        <option value="">-- Chọn danh mục --</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?php echo $category->id; ?>">
                                <?php echo htmlspecialchars($category->name, ENT_QUOTES, 'UTF-8'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label for="image">
                    <i class="fas fa-image"></i> Hình ảnh sản phẩm
                </label>
                <input type="file" id="image" name="image" class="form-control-file" accept="image/*">
                <small class="form-text text-muted">Hỗ trợ định dạng: JPG, PNG, GIF (Tối đa 2MB)</small>
            </div>
            
            <div class="text-center mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Thêm sản phẩm
                </button>
                <a href="/Products" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Quay lại danh sách
                </a>
            </div>
        </form>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>
<?php include 'app/views/shares/header.php'; ?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-user-circle"></i> Hồ sơ cá nhân</h5>
            </div>
            <div class="card-body">
                <?php if (isset($_SESSION['success'])): ?>
                    <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
                <?php endif; ?>
                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
                <?php endif; ?>
                <form method="POST" action="/Auth/updateProfile" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-3 text-center">
                            <?php if ($user->avatar): ?>
                                <img src="/public/uploads/avatars/<?= $user->avatar ?>" class="rounded-circle img-fluid" style="width: 120px; height: 120px; object-fit: cover;">
                            <?php else: ?>
                                <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 120px; height: 120px; margin:0 auto;">
                                    <i class="fas fa-user fa-3x"></i>
                                </div>
                            <?php endif; ?>
                            <div class="mt-2">
                                <label class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-upload"></i> Chọn ảnh
                                    <input type="file" name="avatar" accept="image/*" style="display:none;" onchange="this.form.submit()">
                                </label>
                            </div>
                        </div>
                        <div class="col-md-9">
                            <div class="form-group">
                                <label>Tên đăng nhập</label>
                                <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($user->username) ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user->email) ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Vai trò</label>
                                <input type="text" class="form-control" value="<?= $user->role == 'admin' ? 'Quản trị viên' : 'Người dùng' ?>" disabled>
                            </div>
                            <button type="submit" class="btn btn-primary">Cập nhật thông tin</button>
                            <a href="/Auth/changePassword" class="btn btn-warning">Đổi mật khẩu</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include 'app/views/shares/footer.php'; ?>
<?php include 'app/views/shares/header.php'; ?>
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-key"></i> Quên mật khẩu</h5>
            </div>
            <div class="card-body">
                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
                <?php endif; ?>
                <?php if (isset($_SESSION['success'])): ?>
                    <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
                <?php endif; ?>
                <form method="POST" action="/Auth/doForgotPassword">
                    <div class="form-group">
                        <label>Email đã đăng ký</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Gửi link đặt lại mật khẩu</button>
                </form>
                <hr>
                <p class="text-center"><a href="/Auth/login">Quay lại đăng nhập</a></p>
            </div>
        </div>
    </div>
</div>
<?php include 'app/views/shares/footer.php'; ?>
<?php include 'app/views/shares/header.php'; ?>

<div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="fas fa-users"></i> Quản lý người dùng</h5>
    </div>
    <div class="card-body">
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="thead-light">
                    <tr class="text-center">
                        <th>ID</th>
                        <th>Tên đăng nhập</th>
                        <th>Email</th>
                        <th>Vai trò</th>
                        <th>Trạng thái</th>
                        <th>Xác thực email</th>
                        <th>Ngày tạo</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                    <tr class="text-center">
                        <td><?= $u->id ?></td>
                        <td><?= htmlspecialchars($u->username) ?></td>
                        <td><?= htmlspecialchars($u->email) ?></td>
                        <td>
                            <?php if ($u->role == 'admin'): ?>
                                <span class="badge badge-danger">Admin</span>
                            <?php else: ?>
                                <span class="badge badge-secondary">User</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($u->is_active): ?>
                                <span class="badge badge-success">Hoạt động</span>
                            <?php else: ?>
                                <span class="badge badge-danger">Bị khóa</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($u->email_verified_at): ?>
                                <span class="badge badge-info">Đã xác thực</span>
                            <?php else: ?>
                                <span class="badge badge-warning">Chưa xác thực</span>
                            <?php endif; ?>
                        </td>
                        <td><?= date('d/m/Y', strtotime($u->created_at)) ?></td>
                        <td>
                            <a href="/Admin/toggleStatus/<?= $u->id ?>" class="btn btn-sm btn-warning" onclick="return confirm('Xác nhận thay đổi trạng thái?')">
                                <?= $u->is_active ? 'Khóa' : 'Mở khóa' ?>
                            </a>
                            <?php if ($u->id != $_SESSION['user_id']): ?>
                                <a href="/Admin/delete/<?= $u->id ?>" class="btn btn-sm btn-danger" onclick="return confirm('Xóa người dùng này?')">Xóa</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>
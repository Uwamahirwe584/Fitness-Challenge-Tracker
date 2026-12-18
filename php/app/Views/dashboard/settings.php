<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Settings - Fitness Challenge Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body{background:#f8f9fa}.sidebar{background:#1e3c72;min-height:100vh;color:#fff;padding:20px}.sidebar .nav-link{color:#fff}.main-content{padding:30px}.card{border:0;border-radius:15px}
    </style>
</head>
<body>
<div class="container-fluid"><div class="row">
    <aside class="col-md-2 sidebar d-none d-md-block">
        <h3 class="text-center">💪 Fitness</h3>
        <?php require __DIR__ . '/sidebar.php'; ?>
    </aside>
    <main class="col-md-10 main-content">
        <h2 class="mb-4">Settings</h2>
        <?php if (!empty($message)): ?>
            <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div class="card p-4 mb-4" style="max-width:700px">
            <h4>Change Username</h4>
            <p class="text-muted">Changing your username does not change your password.</p>
            <form method="post" action="index.php?route=settings">
                <input type="hidden" name="action" value="changeUsername">
                <label class="form-label">Username</label>
                <input class="form-control mb-3" name="username" value="<?= htmlspecialchars($user['username']) ?>" required>
                <button class="btn btn-primary">Change Username</button>
            </form>
        </div>

        <div class="card p-4" style="max-width:700px">
            <h4>Change Password</h4>
            <p class="text-muted">Changing your password does not change your username.</p>
            <form method="post" action="index.php?route=settings">
                <input type="hidden" name="action" value="changePassword">
                <div class="mb-3">
                    <label class="form-label">Current Password</label>
                    <input type="password" class="form-control" name="currentPassword" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">New Password</label>
                    <input type="password" class="form-control" name="newPassword" minlength="8" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Confirm New Password</label>
                    <input type="password" class="form-control" name="confirmPassword" minlength="8" required>
                </div>
                <button class="btn btn-primary">Change Password</button>
            </form>
        </div>
    </main>
</div></div>
</body>
</html>

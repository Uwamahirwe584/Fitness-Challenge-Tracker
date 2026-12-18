<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Fitness Challenge Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body{min-height:100vh;display:flex;align-items:center;justify-content:center;color:#fff;font-family:Segoe UI;
        background:linear-gradient(rgba(30,60,114,.7),rgba(30,60,114,.7)),url('https://images.unsplash.com/photo-1534438327276-14e5300c3a48?auto=format&fit=crop&w=1950&q=80') center/cover fixed}
        .card-auth{max-width:400px;width:100%;padding:40px;border-radius:20px;background:rgba(255,255,255,.12);backdrop-filter:blur(15px);border:1px solid rgba(255,255,255,.2)}
        .form-control{background:rgba(255,255,255,.1);border-color:rgba(255,255,255,.2);color:#fff}.form-control:focus{background:rgba(255,255,255,.18);color:#fff}
        a{color:#00d2ff}
    </style>
</head>
<body>
<div class="card-auth">
    <h2 class="text-center mb-4">FITNESS</h2>
    <?php if (!empty($error)): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="post" action="index.php?route=login">
        <div class="mb-3"><label class="form-label">Username</label><input class="form-control" name="username" required></div>
        <div class="mb-3"><label class="form-label">Password</label><input type="password" class="form-control" name="password" required></div>
        <button class="btn btn-info w-100 fw-bold">LOGIN</button>
    </form>
    <p class="text-center mt-4 mb-0">Don't have an account? <a href="index.php?route=register">Register here</a></p>
</div>
</body>
</html>

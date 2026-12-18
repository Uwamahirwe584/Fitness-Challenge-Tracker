<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register - Fitness Challenge Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body{min-height:100vh;display:flex;align-items:center;justify-content:center;color:#fff;padding:20px;font-family:Segoe UI;
        background:linear-gradient(rgba(30,60,114,.7),rgba(30,60,114,.7)),url('https://images.unsplash.com/photo-1540497077202-7c8a3999166f?auto=format&fit=crop&w=1950&q=80') center/cover fixed}
        .card-auth{max-width:500px;width:100%;padding:35px;border-radius:20px;background:rgba(255,255,255,.12);backdrop-filter:blur(15px)}
        .form-control{background:rgba(255,255,255,.1);border-color:rgba(255,255,255,.2);color:#fff}.form-control:focus{background:rgba(255,255,255,.18);color:#fff}
        a{color:#00d2ff}
    </style>
</head>
<body>
<div class="card-auth">
    <h2 class="text-center mb-4">JOIN US</h2>
    <?php if (!empty($error)): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <?php if (!empty($message)): ?><div class="alert alert-success"><?= htmlspecialchars($message) ?></div><?php endif; ?>
    <form method="post" action="index.php?route=register">
        <div class="mb-2"><label>Full Name</label><input class="form-control" name="fullName" required></div>
        <div class="mb-2"><label>Email</label><input type="email" class="form-control" name="email" required></div>
        <div class="row mb-2">
            <div class="col"><label>Age</label><input type="number" class="form-control" name="age" required></div>
            <div class="col"><label>Weight (kg)</label><input type="number" step=".1" class="form-control" name="weight" required></div>
            <div class="col"><label>Height (cm)</label><input type="number" step=".1" class="form-control" name="height" required></div>
        </div>
        <div class="mb-2"><label>Username</label><input class="form-control" name="username" required></div>
        <div class="mb-2"><label>Password</label><input type="password" class="form-control" name="password" required></div>
        <div class="mb-3"><label>Confirm Password</label><input type="password" class="form-control" name="confirmPassword" required></div>
        <button class="btn btn-info w-100 fw-bold">REGISTER NOW</button>
    </form>
    <p class="text-center mt-3 mb-0">Already have an account? <a href="index.php?route=login">Login here</a></p>
</div>
</body>
</html>

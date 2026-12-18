<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Fitness Challenge Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: Segoe UI, sans-serif; }
        .hero { min-height: 100vh; color:#fff; display:flex; align-items:center; text-align:center;
            background:linear-gradient(rgba(30,60,114,.8),rgba(42,82,152,.8)),
            url('https://images.unsplash.com/photo-1517836357463-d25dfeac3438?auto=format&fit=crop&w=1350&q=80') center/cover; }
        .hero h1 { font-size:4rem; font-weight:800; text-transform:uppercase; }
        .feature { background:#fff; border-radius:20px; box-shadow:0 10px 30px rgba(0,0,0,.08); padding:40px; height:100%; }
    </style>
</head>
<body>
<nav class="navbar position-absolute w-100 py-3" style="z-index:10">
    <div class="container d-flex justify-content-between">
        <a class="navbar-brand fw-bold text-white" href="#">FITNESS TRACKER</a>
        <a class="btn btn-outline-light rounded-pill px-4" href="index.php?route=login">LOGIN</a>
    </div>
</nav>
<header class="hero">
    <div class="container">
        <h1>Level Up Your Fitness</h1>
        <p class="lead mb-4">Track workouts, manage nutrition, and crush your health goals.</p>
        <a class="btn btn-info btn-lg rounded-pill px-4 me-2" href="index.php?route=register">START MY JOURNEY</a>
        <a class="btn btn-outline-light btn-lg rounded-pill px-4" href="index.php?route=login">CONTINUE TRACKING</a>
    </div>
</header>
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5"><h2>Why Choose Us?</h2></div>
        <div class="row g-4">
            <div class="col-md-4"><div class="feature text-center"><h3>Set Goals</h3><p>Define targets and watch real-time progress.</p></div></div>
            <div class="col-md-4"><div class="feature text-center"><h3>Log Workouts</h3><p>Record activities, duration, and calories.</p></div></div>
            <div class="col-md-4"><div class="feature text-center"><h3>Detailed Reports</h3><p>Review performance trends and summaries.</p></div></div>
        </div>
    </div>
</section>
</body>
</html>

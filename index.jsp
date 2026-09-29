<%@ page language="java" contentType="text/html; charset=UTF-8" pageEncoding="UTF-8" %>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Fitness Challenge Tracker - Your Ultimate Health Partner</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
        <style>
            :root {
                --primary-blue: #1e3c72;
                --secondary-blue: #2a5298;
                --accent-cyan: #00d2ff;
            }

            body {
                font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
                overflow-x: hidden;
            }

            .hero-section {
                background: linear-gradient(rgba(30, 60, 114, 0.8), rgba(42, 82, 152, 0.8)),
                    url('https://images.unsplash.com/photo-1517836357463-d25dfeac3438?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
                background-size: cover;
                background-position: center;
                height: 100vh;
                color: white;
                display: flex;
                align-items: center;
                text-align: center;
            }

            .hero-content {
                max-width: 800px;
                margin: 0 auto;
            }

            .hero-title {
                font-size: 4rem;
                font-weight: 800;
                margin-bottom: 1.5rem;
                text-transform: uppercase;
                letter-spacing: 2px;
            }

            .hero-subtitle {
                font-size: 1.5rem;
                margin-bottom: 2.5rem;
                font-weight: 300;
                color: rgba(255, 255, 255, 0.9);
            }

            .btn-custom-start {
                background-color: var(--accent-cyan);
                color: #1e3c72;
                padding: 15px 40px;
                font-size: 1.25rem;
                font-weight: 600;
                border-radius: 50px;
                border: none;
                transition: all 0.3s ease;
                text-decoration: none;
                display: inline-block;
                margin: 0 10px;
            }

            .btn-custom-start:hover {
                transform: scale(1.05);
                background-color: #fff;
                color: var(--primary-blue);
            }

            .btn-custom-outline {
                border: 2px solid #fff;
                color: #fff;
                padding: 13px 40px;
                font-size: 1.25rem;
                font-weight: 600;
                border-radius: 50px;
                transition: all 0.3s ease;
                text-decoration: none;
                display: inline-block;
                margin: 0 10px;
            }

            .btn-custom-outline:hover {
                background-color: #fff;
                color: var(--primary-blue);
            }

            .features-section {
                padding: 100px 0;
                background-color: #f8f9fa;
            }

            .feature-card {
                border: none;
                border-radius: 20px;
                padding: 40px;
                background: white;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
                height: 100%;
                transition: transform 0.3s ease;
            }

            .feature-card:hover {
                transform: translateY(-10px);
            }

            .feature-icon {
                font-size: 3rem;
                color: var(--primary-blue);
                margin-bottom: 20px;
            }

            .navbar {
                background: transparent;
                position: absolute;
                width: 100%;
                z-index: 1000;
                padding: 20px 0;
            }

            .navbar-brand {
                font-weight: 800;
                font-size: 1.5rem;
                color: white !important;
            }
        </style>
    </head>

    <body>

        <nav class="navbar navbar-expand-lg">
            <div class="container">
                <a class="navbar-brand" href="#"><i class="bi bi-lightning-charge-fill me-2"></i>FITNESS TRACKER</a>
                <div class="d-flex">
                    <a href="login" class="btn btn-outline-light btn-sm px-4 rounded-pill">LOGIN</a>
                </div>
            </div>
        </nav>

        <header class="hero-section">
            <div class="container hero-content">
                <h1 class="hero-title">Level Up Your Fitness</h1>
                <p class="hero-subtitle">The all-in-one platform to track your workouts, manage your nutrition, and
                    crush your health goals.</p>
                <div class="mt-4">
                    <a href="register" class="btn-custom-start">START MY JOURNEY</a>
                    <a href="login" class="btn-custom-outline">CONTINUE TRACKING</a>
                </div>
            </div>
        </header>

        <section class="features-section">
            <div class="container">
                <div class="text-center mb-5">
                    <h2 class="display-5 fw-bold text-dark">Why Choose Us?</h2>
                    <p class="lead text-muted">Empowering you with data to live a healthier local life.</p>
                </div>
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="feature-card text-center">
                            <div class="feature-icon"><i class="bi bi-clipboard2-check"></i></div>
                            <h3>Set Goals</h3>
                            <p class="text-muted">Define your fitness targets, whether it's weight loss, muscle gain, or
                                endurance, and watch your progress in real-time.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="feature-card text-center">
                            <div class="feature-icon"><i class="bi bi-activity"></i></div>
                            <h3>Log Workouts</h3>
                            <p class="text-muted">Quickly record every activity from running to yoga. Track duration and
                                calories burned with ease.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="feature-card text-center">
                            <div class="feature-icon"><i class="bi bi-graph-up-arrow"></i></div>
                            <h3>Detailed Reports</h3>
                            <p class="text-muted">Get insights into your health trends with beautifully generated
                                summaries and performance charts.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <footer class="bg-dark text-white py-4 mt-auto">
            <div class="container text-center">
                <p class="mb-0">&copy; 2026 Fitness Challenge Tracker Project. All Rights Reserved.</p>
            </div>
        </footer>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>

    </html>
<%@ page language="java" contentType="text/html; charset=UTF-8" pageEncoding="UTF-8" %>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login - Fitness Challenge Tracker</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
            body {
                background: linear-gradient(rgba(30, 60, 114, 0.7), rgba(30, 60, 114, 0.7)),
                    url('https://images.unsplash.com/photo-1534438327276-14e5300c3a48?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80');
                background-size: cover;
                background-position: center;
                background-attachment: fixed;
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            }

            .login-card {
                background: rgba(255, 255, 255, 0.1);
                backdrop-filter: blur(15px);
                -webkit-backdrop-filter: blur(15px);
                border-radius: 20px;
                border: 1px solid rgba(255, 255, 255, 0.2);
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
                padding: 40px;
                width: 100%;
                max-width: 400px;
                color: white;
                transition: all 0.3s ease;
            }

            .login-card:hover {
                transform: translateY(-5px);
                background: rgba(255, 255, 255, 0.15);
            }

            .btn-primary {
                background: #00d2ff;
                color: #1e3c72;
                border: none;
                padding: 12px;
                border-radius: 10px;
                font-weight: 700;
                width: 100%;
                text-transform: uppercase;
                letter-spacing: 1px;
            }

            .btn-primary:hover {
                background: white;
                color: #1e3c72;
            }

            .form-control {
                background: rgba(255, 255, 255, 0.1);
                border: 1px solid rgba(255, 255, 255, 0.2);
                border-radius: 10px;
                padding: 12px;
                color: white;
            }

            .form-control:focus {
                background: rgba(255, 255, 255, 0.2);
                border-color: #00d2ff;
                color: white;
                box-shadow: none;
            }

            .form-control::placeholder {
                color: rgba(255, 255, 255, 0.6);
            }

            .logo-icon {
                font-size: 3.5rem;
                margin-bottom: 20px;
            }

            .text-muted {
                color: rgba(255, 255, 255, 0.7) !important;
            }

            a {
                color: #00d2ff;
                text-decoration: none;
            }

            a:hover {
                color: white;
            }
        </style>
    </head>

    <body>
        <div class="login-card">
            <div class="text-center">
                <div class="logo-icon">🚀</div>
                <h2 class="mb-4 fw-bold">FITNESS</h2>
            </div>

            <% if(request.getAttribute("error") !=null) { %>
                <div class="alert alert-danger" role="alert">
                    <%= request.getAttribute("error") %>
                </div>
                <% } %>

                    <form action="login" method="POST">
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control" id="username" name="username" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <button type="submit" class="btn btn-primary mt-3">Login</button>
                    </form>

                    <div class="text-center mt-4">
                        <p class="text-muted small">Don't have an account? <a href="register">Register here</a></p>
                    </div>
        </div>
    </body>

    </html>
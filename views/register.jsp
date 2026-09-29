<%@ page language="java" contentType="text/html; charset=UTF-8" pageEncoding="UTF-8" %>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Register - Fitness Challenge Tracker</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <style>
            body {
                background: linear-gradient(rgba(30, 60, 114, 0.7), rgba(30, 60, 114, 0.7)),
                    url('https://images.unsplash.com/photo-1540497077202-7c8a3999166f?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80');
                background-size: cover;
                background-position: center;
                background-attachment: fixed;
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                padding: 20px;
            }

            .register-card {
                background: rgba(255, 255, 255, 0.1);
                backdrop-filter: blur(15px);
                -webkit-backdrop-filter: blur(15px);
                border-radius: 20px;
                border: 1px solid rgba(255, 255, 255, 0.2);
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
                padding: 40px;
                width: 100%;
                max-width: 500px;
                color: white;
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
                padding: 10px;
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
                font-size: 3rem;
                margin-bottom: 10px;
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
        <div class="register-card">
            <div class="text-center">
                <div class="logo-icon">✨</div>
                <h2 class="mb-4 fw-bold">JOIN US</h2>
            </div>

            <% if(request.getAttribute("error") !=null) { %>
                <div class="alert alert-danger" role="alert">
                    <%= request.getAttribute("error") %>
                </div>
                <% } %>
                    <% if(request.getAttribute("message") !=null) { %>
                        <div class="alert alert-success" role="alert">
                            <%= request.getAttribute("message") %>
                        </div>
                        <% } %>

                            <form action="register" method="POST">
                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <label for="fullName" class="form-label">Full Name</label>
                                        <input type="text" class="form-control" id="fullName" name="fullName" required>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email Address</label>
                                    <input type="email" class="form-control" id="email" name="email" required>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label for="age" class="form-label">Age</label>
                                        <input type="number" class="form-control" id="age" name="age" required>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="weight" class="form-label">Weight (kg)</label>
                                        <input type="number" step="0.1" class="form-control" id="weight" name="weight" required>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="height" class="form-label">Height (cm)</label>
                                        <input type="number" step="0.1" class="form-control" id="height" name="height" required>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="username" class="form-label">Username</label>
                                    <input type="text" class="form-control" id="username" name="username" required>
                                </div>
                                <div class="mb-3">
                                    <label for="password" class="form-label">Password</label>
                                    <input type="password" class="form-control" id="password" name="password" required>
                                </div>
                                <div class="mb-3">
                                    <label for="confirmPassword" class="form-label">Confirm Password</label>
                                    <input type="password" class="form-control" id="confirmPassword"
                                        name="confirmPassword" required>
                                </div>
                                <button type="submit" class="btn btn-primary mt-2">Register Now</button>
                            </form>

                            <div class="text-center mt-4">
                                <p class="text-muted small">Already have an account? <a href="login">Login here</a></p>
                            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <% if(request.getAttribute("message") !=null) { %>
            <script>
                alert("<%= request.getAttribute("message") %>");
                window.location.href = "login";
            </script>
            <% } %>
    </body>

    </html>
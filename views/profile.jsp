<%@ page language="java" contentType="text/html; charset=UTF-8" pageEncoding="UTF-8" import="com.fitness.model.User" %>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>My Profile - Fitness Challenge Tracker</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
        <style>
            :root {
                --primary-dark: #1e3c72;
                --accent: #00d2ff;
            }

            body {
                background-color: #f8f9fa;
                font-family: 'Inter', sans-serif;
            }

            .sidebar {
                background: var(--primary-dark);
                min-height: 100vh;
                color: white;
                padding-top: 20px;
            }

            .sidebar .nav-link {
                color: rgba(255, 255, 255, 0.7);
                border-radius: 8px;
                margin: 5px 15px;
            }

            .sidebar .nav-link.active {
                background: rgba(255, 255, 255, 0.1);
                color: white;
                border-left: 4px solid var(--accent);
            }

            .main-content {
                padding: 30px;
            }

            .card {
                border: none;
                border-radius: 15px;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            }
        </style>
    </head>

    <body>
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-2 sidebar d-none d-md-block">
                    <div class="text-center mb-4">
                        <h3>💪 Fitness</h3>
                    </div>
                    <%@ include file="sidebar.jspf" %>
                </div>
                <div class="col-md-10 main-content">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2 class="mb-0">My Profile</h2>
                        <a href="dashboard" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-arrow-left me-2"></i>Back to Dashboard
                        </a>
                    </div>

                    <% if (request.getAttribute("message") != null) { %>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <%= request.getAttribute("message") %>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <% } %>
                    <% if (request.getAttribute("error") != null) { %>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <%= request.getAttribute("error") %>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <% } %>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="card p-4">
                                <div class="text-center mb-4">
                                    <div class="bg-light rounded-circle d-inline-block p-4 mb-3">
                                        <i class="bi bi-person-fill display-1 text-secondary"></i>
                                    </div>
                                    <h4>${user.fullName}</h4>
                                    <span class="badge bg-primary mb-3">${user.role}</span>
                                    <div>
                                        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                                            <i class="bi bi-pencil me-2"></i>Edit Profile
                                        </button>
                                    </div>
                                </div>
                                <hr>
                                <div class="row mb-3">
                                    <div class="col-6 fw-bold">Username:</div>
                                    <div class="col-6">${user.username}</div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-6 fw-bold">Email:</div>
                                    <div class="col-6">${user.email}</div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-6 fw-bold">Age:</div>
                                    <div class="col-6">${user.age > 0 ? user.age : 'Not set'}</div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-6 fw-bold">Weight:</div>
                                    <div class="col-6">${user.weight > 0 ? user.weight : 'Not set'}${user.weight > 0 ? ' kg' : ''}</div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-6 fw-bold">Height:</div>
                                    <div class="col-6">${user.height > 0 ? user.height : 'Not set'}${user.height > 0 ? ' cm' : ''}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Profile Modal -->
        <div class="modal fade" id="editProfileModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Profile</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="profile" method="POST">
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Full Name</label>
                                <input type="text" name="fullName" class="form-control" value="${user.fullName}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" value="${user.email}" required>
                            </div>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Age</label>
                                    <input type="number" name="age" class="form-control" value="${user.age}">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Weight (kg)</label>
                                    <input type="number" step="0.1" name="weight" class="form-control" value="${user.weight}">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Height (cm)</label>
                                    <input type="number" step="0.1" name="height" class="form-control" value="${user.height}">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>

    </html>
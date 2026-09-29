content1 = """<%@ page language="java" contentType="text/html; charset=UTF-8" pageEncoding="UTF-8"
    import="java.util.List,java.util.Map,com.fitness.model.*" %>
    <% User managerUser=(User) session.getAttribute("user"); if (managerUser==null ||
        (!"MANAGER".equals(managerUser.getRole()) && !"ADMIN".equals(managerUser.getRole()))) {
        response.sendRedirect("login"); return; } String view=(String) request.getAttribute("view"); if (view==null)
        view=request.getParameter("view"); if (view !=null) view=view.trim(); if (view==null || view.isEmpty())
        view="dashboard" ; int totalUsers=(request.getAttribute("totalUsers") !=null) ? (Integer)
        request.getAttribute("totalUsers") : 0; int totalGoals=(request.getAttribute("totalGoals") !=null) ? (Integer)
        request.getAttribute("totalGoals") : 0; int totalActivities=(request.getAttribute("totalActivities") !=null) ?
        (Integer) request.getAttribute("totalActivities") : 0; int
        totalNutrition=(request.getAttribute("totalNutrition") !=null) ? (Integer)
        request.getAttribute("totalNutrition") : 0; @SuppressWarnings("unchecked") List<User> allUsers = (List<User>)
            request.getAttribute("allUsers");
            @SuppressWarnings("unchecked") List<Goal> allGoals = (List<Goal>) request.getAttribute("allGoals");
                    @SuppressWarnings("unchecked") List<Activity> allActivities = (List<Activity>)
                            request.getAttribute("allActivities");
                            @SuppressWarnings("unchecked") List<Nutrition> allNutrition = (List<Nutrition>)
                                    request.getAttribute("allNutrition");
                                    @SuppressWarnings("unchecked") Map<Integer,String> usernameMap = (Map
                                        <Integer,String>) request.getAttribute("usernameMap");
                                            %>
                                            <!DOCTYPE html>
                                            <html lang="en">

                                            <head>
                                                <meta charset="UTF-8">
                                                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                                                <title>Manager &mdash; Fitness Challenge Tracker</title>
                                                <link
                                                    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
                                                    rel="stylesheet">
                                                <link rel="stylesheet"
                                                    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
                                                <link
                                                    href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap"
                                                    rel="stylesheet">
                                                <style>
                                                    :root {
                                                        --primary: #065f46;
                                                        --secondary: #059669;
                                                        --accent: #34d399;
                                                        --bg: #f0fdf4;
                                                        --sidebar-w: 260px;
                                                    }

                                                    * {
                                                        box-sizing: border-box;
                                                        margin: 0;
                                                        padding: 0;
                                                    }

                                                    body {
                                                        font-family: 'Inter', sans-serif;
                                                        background: var(--bg);
                                                        display: flex;
                                                        min-height: 100vh;
                                                    }

                                                    .sidebar {
                                                        width: var(--sidebar-w);
                                                        background: linear-gradient(160deg, var(--primary) 0%, var(--secondary) 100%);
                                                        color: #fff;
                                                        display: flex;
                                                        flex-direction: column;
                                                        position: fixed;
                                                        top: 0;
                                                        left: 0;
                                                        bottom: 0;
                                                        z-index: 100;
                                                        box-shadow: 4px 0 20px rgba(0, 0, 0, .15);
                                                    }

                                                    .sidebar-brand {
                                                        padding: 28px 24px 20px;
                                                        border-bottom: 1px solid rgba(255, 255, 255, .15);
                                                    }

                                                    .sidebar-brand h2 {
                                                        font-size: 1.1rem;
                                                        font-weight: 700;
                                                    }

                                                    .sidebar-brand p {
                                                        font-size: .75rem;
                                                        opacity: .7;
                                                        margin-top: 2px;
                                                    }

                                                    .sidebar-icon {
                                                        font-size: 1.5rem;
                                                        margin-bottom: 6px;
                                                        color: var(--accent);
                                                    }

                                                    .sidebar-nav {
                                                        flex: 1;
                                                        padding: 16px 0;
                                                        overflow-y: auto;
                                                    }

                                                    .nav-label {
                                                        font-size: .65rem;
                                                        font-weight: 700;
                                                        text-transform: uppercase;
                                                        letter-spacing: 1.2px;
                                                        opacity: .5;
                                                        padding: 12px 24px 6px;
                                                    }

                                                    .nav-item a {
                                                        display: flex;
                                                        align-items: center;
                                                        gap: 12px;
                                                        padding: 11px 24px;
                                                        color: rgba(255, 255, 255, .8);
                                                        text-decoration: none;
                                                        font-size: .875rem;
                                                        font-weight: 500;
                                                        border-left: 3px solid transparent;
                                                        transition: all .2s;
                                                    }

                                                    .nav-item a:hover,
                                                    .nav-item a.active {
                                                        background: rgba(255, 255, 255, .12);
                                                        color: #fff;
                                                        border-left-color: var(--accent);
                                                    }

                                                    .nav-item a i {
                                                        font-size: 1.1rem;
                                                        width: 20px;
                                                        text-align: center;
                                                    }

                                                    .sidebar-footer {
                                                        border-top: 1px solid rgba(255, 255, 255, .15);
                                                        padding: 16px 24px;
                                                        font-size: .8rem;
                                                        opacity: .65;
                                                    }

                                                    .sidebar-footer a {
                                                        color: #fff;
                                                        text-decoration: none;
                                                    }

                                                    .main {
                                                        margin-left: var(--sidebar-w);
                                                        flex: 1;
                                                        display: flex;
                                                        flex-direction: column;
                                                        min-height: 100vh;
                                                    }

                                                    .topbar {
                                                        background: #fff;
                                                        padding: 16px 32px;
                                                        display: flex;
                                                        align-items: center;
                                                        justify-content: space-between;
                                                        border-bottom: 1px solid #e5e7eb;
                                                        box-shadow: 0 1px 8px rgba(0, 0, 0, .04);
                                                        position: sticky;
                                                        top: 0;
                                                        z-index: 50;
                                                    }

                                                    .topbar-title {
                                                        font-size: 1.15rem;
                                                        font-weight: 700;
                                                        color: var(--primary);
                                                    }

                                                    .topbar-user {
                                                        display: flex;
                                                        align-items: center;
                                                        gap: 10px;
                                                        font-size: .875rem;
                                                    }

                                                    .avatar {
                                                        width: 36px;
                                                        height: 36px;
                                                        border-radius: 50%;
                                                        background: linear-gradient(135deg, var(--primary), var(--accent));
                                                        color: #fff;
                                                        display: flex;
                                                        align-items: center;
                                                        justify-content: center;
                                                        font-weight: 700;
                                                        font-size: .85rem;
                                                    }

                                                    .content {
                                                        padding: 32px;
                                                        flex: 1;
                                                    }

                                                    .stats-grid {
                                                        display: grid;
                                                        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
                                                        gap: 20px;
                                                        margin-bottom: 32px;
                                                    }

                                                    .stat-card {
                                                        background: #fff;
                                                        border-radius: 14px;
                                                        padding: 24px 20px;
                                                        box-shadow: 0 2px 12px rgba(0, 0, 0, .06);
                                                        display: flex;
                                                        flex-direction: column;
                                                        gap: 8px;
                                                        border-top: 4px solid var(--accent);
                                                        transition: transform .2s, box-shadow .2s;
                                                    }

                                                    .stat-card:hover {
                                                        transform: translateY(-3px);
                                                        box-shadow: 0 6px 20px rgba(0, 0, 0, .1);
                                                    }

                                                    .stat-label {
                                                        font-size: .8rem;
                                                        color: #6b7280;
                                                        font-weight: 600;
                                                        text-transform: uppercase;
                                                        letter-spacing: .5px;
                                                    }

                                                    .stat-value {
                                                        font-size: 2rem;
                                                        font-weight: 800;
                                                        color: var(--primary);
                                                        line-height: 1;
                                                    }

                                                    .stat-icon {
                                                        font-size: 1.6rem;
                                                        color: var(--accent);
                                                        align-self: flex-end;
                                                        margin-top: -8px;
                                                    }

                                                    .welcome-card {
                                                        background: linear-gradient(135deg, var(--primary), var(--secondary));
                                                        color: #fff;
                                                        border-radius: 14px;
                                                        padding: 36px 32px;
                                                        margin-bottom: 28px;
                                                        position: relative;
                                                        overflow: hidden;
                                                    }

                                                    .welcome-card::after {
                                                        content: '';
                                                        position: absolute;
                                                        right: -40px;
                                                        top: -40px;
                                                        width: 220px;
                                                        height: 220px;
                                                        background: rgba(255, 255, 255, .07);
                                                        border-radius: 50%;
                                                    }

                                                    .welcome-card h1 {
                                                        font-size: 1.6rem;
                                                        font-weight: 800;
                                                        margin-bottom: 6px;
                                                    }

                                                    .welcome-card p {
                                                        font-size: .9rem;
                                                        opacity: .8;
                                                    }

                                                    .table-panel {
                                                        background: #fff;
                                                        border-radius: 14px;
                                                        box-shadow: 0 2px 12px rgba(0, 0, 0, .06);
                                                        overflow: hidden;
                                                    }

                                                    .table-toolbar {
                                                        display: flex;
                                                        align-items: center;
                                                        justify-content: space-between;
                                                        padding: 18px 24px;
                                                        border-bottom: 1px solid #f3f4f6;
                                                        flex-wrap: wrap;
                                                        gap: 12px;
                                                    }

                                                    .table-toolbar h5 {
                                                        font-size: 1rem;
                                                        font-weight: 700;
                                                        color: var(--primary);
                                                        margin: 0;
                                                    }

                                                    .toolbar-right {
                                                        display: flex;
                                                        gap: 10px;
                                                        align-items: center;
                                                        flex-wrap: wrap;
                                                    }

                                                    .search-box {
                                                        display: flex;
                                                        align-items: center;
                                                        gap: 8px;
                                                        background: #f9fafb;
                                                        border: 1px solid #e5e7eb;
                                                        border-radius: 8px;
                                                        padding: 6px 12px;
                                                    }

                                                    .search-box input {
                                                        border: none;
                                                        background: transparent;
                                                        outline: none;
                                                        font-size: .875rem;
                                                        width: 200px;
                                                    }

                                                    .search-box i {
                                                        color: #9ca3af;
                                                    }

                                                    .btn-add {
                                                        display: inline-flex;
                                                        align-items: center;
                                                        gap: 6px;
                                                        background: linear-gradient(135deg, var(--primary), var(--secondary));
                                                        color: #fff;
                                                        border: none;
                                                        border-radius: 8px;
                                                        padding: 8px 16px;
                                                        font-size: .875rem;
                                                        font-weight: 600;
                                                        cursor: pointer;
                                                        text-decoration: none;
                                                        transition: opacity .2s;
                                                    }

                                                    .btn-add:hover {
                                                        opacity: .88;
                                                        color: #fff;
                                                    }

                                                    .data-table {
                                                        width: 100%;
                                                        border-collapse: collapse;
                                                    }

                                                    .data-table thead tr {
                                                        background: #f9fafb;
                                                    }

                                                    .data-table th {
                                                        padding: 12px 16px;
                                                        font-size: .75rem;
                                                        font-weight: 700;
                                                        color: #6b7280;
                                                        text-transform: uppercase;
                                                        letter-spacing: .5px;
                                                        border-bottom: 1px solid #f3f4f6;
                                                        white-space: nowrap;
                                                    }

                                                    .data-table td {
                                                        padding: 13px 16px;
                                                        font-size: .875rem;
                                                        color: #374151;
                                                        border-bottom: 1px solid #f9fafb;
                                                        vertical-align: middle;
                                                    }

                                                    .data-table tbody tr:hover {
                                                        background: #f0fdf4;
                                                    }

                                                    .data-table tbody tr:last-child td {
                                                        border-bottom: none;
                                                    }

                                                    .badge-role {
                                                        display: inline-block;
                                                        padding: 3px 11px;
                                                        border-radius: 20px;
                                                        font-size: .72rem;
                                                        font-weight: 700;
                                                        text-transform: uppercase;
                                                    }

                                                    .badge-admin {
                                                        background: #fce7f3;
                                                        color: #be185d;
                                                    }

                                                    .badge-manager {
                                                        background: #d1fae5;
                                                        color: #065f46;
                                                    }

                                                    .badge-user {
                                                        background: #e0f2fe;
                                                        color: #0369a1;
                                                    }

                                                    .badge-status {
                                                        display: inline-block;
                                                        padding: 3px 11px;
                                                        border-radius: 20px;
                                                        font-size: .72rem;
                                                        font-weight: 700;
                                                        text-transform: uppercase;
                                                    }

                                                    .badge-pending {
                                                        background: #fef3c7;
                                                        color: #92400e;
                                                    }

                                                    .badge-inprogress {
                                                        background: #dbeafe;
                                                        color: #1e40af;
                                                    }

                                                    .badge-completed {
                                                        background: #d1fae5;
                                                        color: #065f46;
                                                    }

                                                    .action-btns {
                                                        display: flex;
                                                        gap: 6px;
                                                    }

                                                    .btn-edit {
                                                        display: inline-flex;
                                                        align-items: center;
                                                        gap: 4px;
                                                        background: #ecfdf5;
                                                        color: var(--primary);
                                                        border: 1px solid #a7f3d0;
                                                        border-radius: 6px;
                                                        padding: 5px 11px;
                                                        font-size: .78rem;
                                                        font-weight: 600;
                                                        cursor: pointer;
                                                        transition: all .15s;
                                                    }

                                                    .btn-edit:hover {
                                                        background: var(--secondary);
                                                        color: #fff;
                                                        border-color: var(--secondary);
                                                    }

                                                    .btn-delete {
                                                        display: inline-flex;
                                                        align-items: center;
                                                        gap: 4px;
                                                        background: #fef2f2;
                                                        color: #dc2626;
                                                        border: 1px solid #fecaca;
                                                        border-radius: 6px;
                                                        padding: 5px 11px;
                                                        font-size: .78rem;
                                                        font-weight: 600;
                                                        cursor: pointer;
                                                        transition: all .15s;
                                                    }

                                                    .btn-delete:hover {
                                                        background: #dc2626;
                                                        color: #fff;
                                                        border-color: #dc2626;
                                                    }

                                                    .empty-state {
                                                        text-align: center;
                                                        padding: 60px 24px;
                                                        color: #9ca3af;
                                                    }

                                                    .empty-state i {
                                                        font-size: 3rem;
                                                        display: block;
                                                        margin-bottom: 12px;
                                                    }

                                                    .modal-overlay {
                                                        display: none;
                                                        position: fixed;
                                                        inset: 0;
                                                        background: rgba(0, 0, 0, .45);
                                                        z-index: 999;
                                                        align-items: center;
                                                        justify-content: center;
                                                    }

                                                    .modal-overlay.open {
                                                        display: flex;
                                                    }

                                                    .modal-box {
                                                        background: #fff;
                                                        border-radius: 16px;
                                                        width: 480px;
                                                        max-width: 95vw;
                                                        max-height: 90vh;
                                                        overflow-y: auto;
                                                        box-shadow: 0 20px 60px rgba(0, 0, 0, .2);
                                                        animation: slideUp .25s ease;
                                                    }

                                                    @keyframes slideUp {
                                                        from {
                                                            transform: translateY(30px);
                                                            opacity: 0
                                                        }

                                                        to {
                                                            transform: translateY(0);
                                                            opacity: 1
                                                        }
                                                    }

                                                    .modal-header {
                                                        display: flex;
                                                        align-items: center;
                                                        justify-content: space-between;
                                                        padding: 20px 24px;
                                                        border-bottom: 1px solid #f3f4f6;
                                                    }

                                                    .modal-header h5 {
                                                        font-size: 1rem;
                                                        font-weight: 700;
                                                        color: var(--primary);
                                                        margin: 0;
                                                    }

                                                    .modal-close {
                                                        background: none;
                                                        border: none;
                                                        font-size: 1.4rem;
                                                        cursor: pointer;
                                                        color: #9ca3af;
                                                        line-height: 1;
                                                    }

                                                    .modal-close:hover {
                                                        color: #374151;
                                                    }

                                                    .modal-body {
                                                        padding: 24px;
                                                    }

                                                    .modal-footer {
                                                        padding: 16px 24px;
                                                        border-top: 1px solid #f3f4f6;
                                                        display: flex;
                                                        justify-content: flex-end;
                                                        gap: 10px;
                                                    }

                                                    .form-group {
                                                        margin-bottom: 16px;
                                                    }

                                                    .form-group label {
                                                        display: block;
                                                        font-size: .8rem;
                                                        font-weight: 600;
                                                        color: #374151;
                                                        margin-bottom: 5px;
                                                    }

                                                    .form-group input,
                                                    .form-group select,
                                                    .form-group textarea {
                                                        width: 100%;
                                                        padding: 9px 12px;
                                                        border: 1px solid #d1d5db;
                                                        border-radius: 8px;
                                                        font-size: .875rem;
                                                        outline: none;
                                                        transition: border-color .2s;
                                                        font-family: inherit;
                                                    }

                                                    .form-group input:focus,
                                                    .form-group select:focus,
                                                    .form-group textarea:focus {
                                                        border-color: var(--secondary);
                                                        box-shadow: 0 0 0 3px rgba(5, 150, 105, .1);
                                                    }

                                                    .btn-save {
                                                        background: linear-gradient(135deg, var(--primary), var(--secondary));
                                                        color: #fff;
                                                        border: none;
                                                        border-radius: 8px;
                                                        padding: 9px 20px;
                                                        font-size: .875rem;
                                                        font-weight: 600;
                                                        cursor: pointer;
                                                    }

                                                    .btn-cancel {
                                                        background: #f3f4f6;
                                                        color: #374151;
                                                        border: none;
                                                        border-radius: 8px;
                                                        padding: 9px 20px;
                                                        font-size: .875rem;
                                                        font-weight: 600;
                                                        cursor: pointer;
                                                    }

                                                    .btn-save:hover {
                                                        opacity: .88;
                                                    }

                                                    .btn-cancel:hover {
                                                        background: #e5e7eb;
                                                    }
                                                </style>
                                            </head>

                                            <body>

                                                <!-- SIDEBAR -->
                                                <aside class="sidebar">
                                                    <div class="sidebar-brand">
                                                        <div class="sidebar-icon"><i class="bi bi-activity"></i></div>
                                                        <h2>Fitness Tracker</h2>
                                                        <p>Manager Portal</p>
                                                    </div>
                                                    <nav class="sidebar-nav">
                                                        <div class="nav-label">Overview</div>
                                                        <div class="nav-item">
                                                            <a href="managerDashboard"
                                                                class='<%= "dashboard".equals(view) ? "active" : "" %>'>
                                                                <i class="bi bi-grid"></i> Dashboard
                                                            </a>
                                                        </div>
                                                        <div class="nav-label">Data Tables</div>
                                                        <div class="nav-item">
                                                            <a href="managerDashboard?view=users"
                                                                class='<%= "users".equals(view) ? "active" : "" %>'>
                                                                <i class="bi bi-people"></i> Users
                                                                <span
                                                                    style="margin-left:auto;background:rgba(255,255,255,.2);border-radius:12px;padding:1px 8px;font-size:.72rem;">
                                                                    <%= totalUsers %>
                                                                </span>
                                                            </a>
                                                        </div>
                                                        <div class="nav-item">
                                                            <a href="managerDashboard?view=goals"
                                                                class='<%= "goals".equals(view) ? "active" : "" %>'>
                                                                <i class="bi bi-trophy"></i> Goals
                                                                <span
                                                                    style="margin-left:auto;background:rgba(255,255,255,.2);border-radius:12px;padding:1px 8px;font-size:.72rem;">
                                                                    <%= totalGoals %>
                                                                </span>
                                                            </a>
                                                        </div>
                                                        <div class="nav-item">
                                                            <a href="managerDashboard?view=activities"
                                                                class='<%= "activities".equals(view) ? "active" : "" %>'>
                                                                <i class="bi bi-lightning"></i> Activities
                                                                <span
                                                                    style="margin-left:auto;background:rgba(255,255,255,.2);border-radius:12px;padding:1px 8px;font-size:.72rem;">
                                                                    <%= totalActivities %>
                                                                </span>
                                                            </a>
                                                        </div>
                                                        <div class="nav-item">
                                                            <a href="managerDashboard?view=nutrition"
                                                                class='<%= "nutrition".equals(view) ? "active" : "" %>'>
                                                                <i class="bi bi-egg-fried"></i> Nutrition
                                                                <span
                                                                    style="margin-left:auto;background:rgba(255,255,255,.2);border-radius:12px;padding:1px 8px;font-size:.72rem;">
                                                                    <%= totalNutrition %>
                                                                </span>
                                                            </a>
                                                        </div>
                                                    </nav>
                                                    <div class="sidebar-footer">
                                                        <i class="bi bi-person-circle"></i>
                                                        <%= managerUser.getFullName() !=null ? managerUser.getFullName()
                                                            : managerUser.getUsername() %><br>
                                                            <small>Role: <%= managerUser.getRole() %></small><br>
                                                            <a href="logout"
                                                                style="margin-top:8px;display:inline-block;"><i
                                                                    class="bi bi-box-arrow-left"></i> Logout</a>
                                                    </div>
                                                </aside>

                                                <!-- MAIN -->
                                                <main class="main">
                                                    <div class="topbar">
                                                        <span class="topbar-title">
                                                            <% if ("users".equals(view)) { %>
                                                                <i class="bi bi-people"></i> Users Management
                                                                <% } else if ("goals".equals(view)) { %>
                                                                    <i class="bi bi-trophy"></i> Goals Management
                                                                    <% } else if ("activities".equals(view)) { %>
                                                                        <i class="bi bi-lightning"></i> Activities
                                                                        Management
                                                                        <% } else if ("nutrition".equals(view)) { %>
                                                                            <i class="bi bi-egg-fried"></i> Nutrition
                                                                            Management
                                                                            <% } else { %>
                                                                                <i class="bi bi-grid"></i> Dashboard
                                                                                Overview
                                                                                <% } %>
                                                        </span>
                                                        <div class="topbar-user">
                                                            <div class="avatar">
                                                                <%= managerUser.getUsername().substring(0,1).toUpperCase()
                                                                    %>
                                                            </div>
                                                            <span>
                                                                <%= managerUser.getUsername() %>
                                                            </span>
                                                        </div>
                                                    </div>

                                                    <div class="content">

                                                        <!-- ===== DASHBOARD HOME ===== -->
                                                        <% if ("dashboard".equals(view)) { %>
                                                            <div class="welcome-card">
                                                                <h1>Welcome, <%= managerUser.getFullName() !=null ?
                                                                        managerUser.getFullName() :
                                                                        managerUser.getUsername() %>!</h1>
                                                                <p>Manage users, goals, activities, and nutrition from
                                                                    this panel. Use the sidebar links to navigate.</p>
                                                            </div>
                                                            <div class="stats-grid">
                                                                <a href="managerDashboard?view=users"
                                                                    style="text-decoration:none;">
                                                                    <div class="stat-card">
                                                                        <div class="stat-label">Total Users</div>
                                                                        <div class="stat-value">
                                                                            <%= totalUsers %>
                                                                        </div>
                                                                        <div class="stat-icon"><i
                                                                                class="bi bi-people-fill"></i></div>
                                                                    </div>
                                                                </a>
                                                                <a href="managerDashboard?view=goals"
                                                                    style="text-decoration:none;">
                                                                    <div class="stat-card">
                                                                        <div class="stat-label">Total Goals</div>
                                                                        <div class="stat-value">
                                                                            <%= totalGoals %>
                                                                        </div>
                                                                        <div class="stat-icon"><i
                                                                                class="bi bi-trophy-fill"></i></div>
                                                                    </div>
                                                                </a>
                                                                <a href="managerDashboard?view=activities"
                                                                    style="text-decoration:none;">
                                                                    <div class="stat-card">
                                                                        <div class="stat-label">Activities</div>
                                                                        <div class="stat-value">
                                                                            <%= totalActivities %>
                                                                        </div>
                                                                        <div class="stat-icon"><i
                                                                                class="bi bi-lightning-fill"></i></div>
                                                                    </div>
                                                                </a>
                                                                <a href="managerDashboard?view=nutrition"
                                                                    style="text-decoration:none;">
                                                                    <div class="stat-card">
                                                                        <div class="stat-label">Nutrition Logs</div>
                                                                        <div class="stat-value">
                                                                            <%= totalNutrition %>
                                                                        </div>
                                                                        <div class="stat-icon"><i
                                                                                class="bi bi-egg-fried"></i></div>
                                                                    </div>
                                                                </a>
                                                            </div>
                                                            <div
                                                                style="background:#fff;border-radius:14px;padding:24px 28px;box-shadow:0 2px 12px rgba(0,0,0,.06);">
                                                                <h5
                                                                    style="color:var(--primary);font-weight:700;margin-bottom:14px;">
                                                                    Quick Navigation</h5>
                                                                <div style="display:flex;gap:12px;flex-wrap:wrap;">
                                                                    <a href="managerDashboard?view=users"
                                                                        class="btn-add"><i class="bi bi-people"></i>
"""
with open(r"c:\Program Files\Apache Software Foundation\Tomcat 10.1_Tomcat11\webapps\Fitness Challenge Tracker\views\managerDashboard.jsp", "w") as jsp:
    jsp.write(content1)

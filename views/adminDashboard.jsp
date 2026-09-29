<%@ page language="java" contentType="text/html; charset=UTF-8" pageEncoding="UTF-8"
    import="java.util.List,java.util.Map,com.fitness.model.*" %>
    <% User adminUser=(User) session.getAttribute("user"); if (adminUser==null || !"ADMIN".equals(adminUser.getRole()))
        { response.sendRedirect("login"); return; } String view=(String) request.getAttribute("view"); if (view==null)
        view=request.getParameter("view"); if (view !=null) view=view.trim(); if (view==null || view.isEmpty())
        view="dashboard" ; int totalUsers=(request.getAttribute("totalUsers") !=null) ? (Integer)
        request.getAttribute("totalUsers") : 0; int adminCount=(request.getAttribute("adminCount") !=null) ? (Integer)
        request.getAttribute("adminCount") : 0; int regularUsers=(request.getAttribute("regularUsers") !=null) ?
        (Integer) request.getAttribute("regularUsers") : 0; int totalGoals=(request.getAttribute("totalGoals") !=null) ?
        (Integer) request.getAttribute("totalGoals") : 0; int totalActivities=(request.getAttribute("totalActivities")
        !=null) ? (Integer) request.getAttribute("totalActivities") : 0; int
        totalNutrition=(request.getAttribute("totalNutrition") !=null) ? (Integer)
        request.getAttribute("totalNutrition") : 0; @SuppressWarnings("unchecked") List<User> allUsers =
        (List<User>)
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
                                                <title>Admin &mdash; Fitness Challenge Tracker</title>
                                                <link
                                                    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
                                                    rel="stylesheet">
                                                <link rel="stylesheet"
                                                    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
                                                <style>
                                                    :root {
                                                        --primary: #1e3c72;
                                                        --secondary: #2a5298;
                                                        --accent: #00d2ff;
                                                    }

                                                    * {
                                                        box-sizing: border-box;
                                                    }

                                                    body {
                                                        background: #f0f2f5;
                                                        font-family: 'Segoe UI', sans-serif;
                                                        margin: 0;
                                                    }

                                                    /* ── Sidebar ── */
                                                    .sidebar {
                                                        width: 220px;
                                                        min-height: 100vh;
                                                        position: fixed;
                                                        top: 0;
                                                        left: 0;
                                                        background: linear-gradient(180deg, var(--primary) 0%, var(--secondary) 100%);
                                                        display: flex;
                                                        flex-direction: column;
                                                        padding-top: 0;
                                                        z-index: 100;
                                                    }

                                                    .sb-brand {
                                                        padding: 20px 18px 14px;
                                                        border-bottom: 1px solid rgba(255, 255, 255, .12);
                                                    }

                                                    .sb-brand h5 {
                                                        color: #fff;
                                                        font-weight: 700;
                                                        margin: 0;
                                                        letter-spacing: .5px;
                                                    }

                                                    .sb-brand small {
                                                        color: rgba(255, 255, 255, .5);
                                                        font-size: .72rem;
                                                    }

                                                    .sb-section {
                                                        font-size: .68rem;
                                                        font-weight: 700;
                                                        text-transform: uppercase;
                                                        letter-spacing: .1em;
                                                        color: rgba(255, 255, 255, .35);
                                                        padding: 14px 18px 4px;
                                                    }

                                                    .sb-link {
                                                        display: flex;
                                                        align-items: center;
                                                        color: rgba(255, 255, 255, .72);
                                                        padding: 10px 18px;
                                                        font-size: .88rem;
                                                        text-decoration: none;
                                                        transition: .15s;
                                                        cursor: pointer;
                                                        border-left: 3px solid transparent;
                                                    }

                                                    .sb-link i {
                                                        margin-right: 9px;
                                                        font-size: 1rem;
                                                        width: 18px;
                                                        text-align: center;
                                                    }

                                                    .sb-link:hover {
                                                        background: rgba(255, 255, 255, .1);
                                                        color: #fff;
                                                    }

                                                    .sb-link.active {
                                                        background: rgba(255, 255, 255, .13);
                                                        color: #fff;
                                                        border-left: 3px solid var(--accent);
                                                        font-weight: 600;
                                                    }

                                                    .sb-link .badge-count {
                                                        margin-left: auto;
                                                        background: rgba(255, 255, 255, .2);
                                                        color: #fff;
                                                        padding: 2px 7px;
                                                        border-radius: 10px;
                                                        font-size: .7rem;
                                                    }

                                                    .sb-bottom {
                                                        margin-top: auto;
                                                        padding-bottom: 12px;
                                                    }

                                                    .sb-link.danger {
                                                        color: #ff8a80 !important;
                                                    }

                                                    .sb-link.danger:hover {
                                                        background: rgba(255, 80, 80, .12);
                                                    }

                                                    /* ── Main ── */
                                                    .main {
                                                        margin-left: 220px;
                                                        min-height: 100vh;
                                                    }

                                                    .topbar {
                                                        background: #fff;
                                                        border-bottom: 1px solid #edf0f7;
                                                        padding: 14px 28px;
                                                        display: flex;
                                                        align-items: center;
                                                        justify-content: space-between;
                                                        position: sticky;
                                                        top: 0;
                                                        z-index: 50;
                                                    }

                                                    .topbar h5 {
                                                        margin: 0;
                                                        font-weight: 700;
                                                        color: #1a2340;
                                                        font-size: 1rem;
                                                    }

                                                    .topbar .breadcrumb {
                                                        margin: 0;
                                                        font-size: .8rem;
                                                    }

                                                    .content {
                                                        padding: 28px;
                                                    }

                                                    /* ── Dashboard cards ── */
                                                    .stat-grid {
                                                        display: grid;
                                                        grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
                                                        gap: 18px;
                                                    }

                                                    .stat-card {
                                                        background: #fff;
                                                        border-radius: 14px;
                                                        padding: 20px;
                                                        box-shadow: 0 2px 12px rgba(0, 0, 0, .06);
                                                        display: flex;
                                                        justify-content: space-between;
                                                        align-items: center;
                                                        transition: transform .2s;
                                                    }

                                                    .stat-card:hover {
                                                        transform: translateY(-3px);
                                                    }

                                                    .stat-card.dark {
                                                        background: linear-gradient(135deg, var(--primary), var(--secondary));
                                                        color: #fff;
                                                    }

                                                    .stat-card h6 {
                                                        font-size: .72rem;
                                                        font-weight: 700;
                                                        opacity: .7;
                                                        margin: 0 0 6px;
                                                        text-transform: uppercase;
                                                    }

                                                    .stat-card .num {
                                                        font-size: 2rem;
                                                        font-weight: 700;
                                                        line-height: 1;
                                                    }

                                                    .stat-card .ico {
                                                        font-size: 1.7rem;
                                                        opacity: .18;
                                                    }

                                                    /* ── Table page ── */
                                                    .page-toolbar {
                                                        display: flex;
                                                        align-items: center;
                                                        gap: 12px;
                                                        margin-bottom: 20px;
                                                        flex-wrap: wrap;
                                                    }

                                                    .page-toolbar h4 {
                                                        margin: 0;
                                                        font-weight: 700;
                                                        color: #1a2340;
                                                        flex: 1;
                                                    }

                                                    .search-box {
                                                        position: relative;
                                                    }

                                                    .search-box input {
                                                        border: 1px solid #dde2ee;
                                                        border-radius: 10px;
                                                        padding: 8px 14px 8px 36px;
                                                        font-size: .86rem;
                                                        width: 220px;
                                                        outline: none;
                                                        transition: .2s;
                                                    }

                                                    .search-box input:focus {
                                                        border-color: var(--secondary);
                                                        box-shadow: 0 0 0 3px rgba(42, 82, 152, .1);
                                                    }

                                                    .search-box i {
                                                        position: absolute;
                                                        left: 14px;
                                                        top: 50%;
                                                        transform: translateY(-50%);
                                                        color: #94a3b8;
                                                    }

                                                    .btn-add {
                                                        background: #1e293b;
                                                        color: #fff;
                                                        border: none;
                                                        padding: 10px 20px;
                                                        border-radius: 10px;
                                                        font-size: .88rem;
                                                        font-weight: 600;
                                                        cursor: pointer;
                                                        display: flex;
                                                        align-items: center;
                                                        gap: 8px;
                                                        transition: all .2s;
                                                        white-space: nowrap;
                                                        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
                                                    }

                                                    .btn-add:hover {
                                                        background: #0f172a;
                                                        transform: translateY(-1px);
                                                        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
                                                    }

                                                    /* ── Data table ── */
                                                    .tbl-card {
                                                        background: #fff;
                                                        border-radius: 14px;
                                                        box-shadow: 0 2px 12px rgba(0, 0, 0, .06);
                                                        overflow: hidden;
                                                    }

                                                    .data-tbl {
                                                        width: 100%;
                                                        border-collapse: collapse;
                                                    }

                                                    .data-tbl thead th {
                                                        background: #f8fafc;
                                                        color: #64748b;
                                                        font-size: .75rem;
                                                        font-weight: 700;
                                                        text-transform: uppercase;
                                                        letter-spacing: .06em;
                                                        padding: 16px 20px;
                                                        border-bottom: 1px solid #e2e8f0;
                                                        white-space: nowrap;
                                                    }

                                                    .data-tbl tbody td {
                                                        padding: 16px 20px;
                                                        border-bottom: 1px solid #f1f5f9;
                                                        color: #334155;
                                                        font-size: .88rem;
                                                        vertical-align: middle;
                                                    }

                                                    .data-tbl tbody tr:last-child td {
                                                        border-bottom: none;
                                                    }

                                                    .data-tbl tbody tr:hover {
                                                        background: #fafbff;
                                                    }

                                                    .no-data {
                                                        text-align: center;
                                                        padding: 50px 20px;
                                                        color: #bbb;
                                                    }

                                                    .no-data i {
                                                        font-size: 2.5rem;
                                                        display: block;
                                                        margin-bottom: 10px;
                                                    }

                                                    /* ── Inline elements ── */
                                                    .avatar {
                                                        width: 34px;
                                                        height: 34px;
                                                        border-radius: 50%;
                                                        display: inline-flex;
                                                        align-items: center;
                                                        justify-content: center;
                                                        font-weight: 700;
                                                        font-size: .8rem;
                                                        color: #fff;
                                                        background: linear-gradient(135deg, var(--primary), var(--secondary));
                                                        flex-shrink: 0;
                                                    }

                                                    .user-cell {
                                                        display: flex;
                                                        align-items: center;
                                                        gap: 10px;
                                                    }

                                                    .user-info strong {
                                                        display: block;
                                                    }

                                                    .user-info small {
                                                        color: #9ba5b7;
                                                    }

                                                    .badge-admin {
                                                        background: #ffe4e8;
                                                        color: #c0392b;
                                                        padding: 3px 10px;
                                                        border-radius: 20px;
                                                        font-size: .72rem;
                                                        font-weight: 700;
                                                    }

                                                    .badge-user {
                                                        background: #e8f0fe;
                                                        color: #2a5298;
                                                        padding: 3px 10px;
                                                        border-radius: 20px;
                                                        font-size: .72rem;
                                                        font-weight: 700;
                                                    }

                                                    .badge-manager {
                                                        background: #f3e5f5;
                                                        color: #6a1b9a;
                                                        padding: 3px 10px;
                                                        border-radius: 20px;
                                                        font-size: .72rem;
                                                        font-weight: 700;
                                                    }

                                                    .badge-pending {
                                                        background: #fff8e1;
                                                        color: #856404;
                                                        padding: 3px 10px;
                                                        border-radius: 20px;
                                                        font-size: .72rem;
                                                        font-weight: 700;
                                                    }

                                                    .badge-progress {
                                                        background: #e8f4fd;
                                                        color: #0a6e86;
                                                        padding: 3px 10px;
                                                        border-radius: 20px;
                                                        font-size: .72rem;
                                                        font-weight: 700;
                                                    }

                                                    .badge-completed {
                                                        background: #e8f8f0;
                                                        color: #0f5132;
                                                        padding: 3px 10px;
                                                        border-radius: 20px;
                                                        font-size: .72rem;
                                                        font-weight: 700;
                                                    }

                                                    .action-btns {
                                                        display: flex;
                                                        gap: 6px;
                                                    }

                                                    .btn-edit {
                                                        background: #e8f0fe;
                                                        border: none;
                                                        color: #2a5298;
                                                        border-radius: 7px;
                                                        padding: 5px 10px;
                                                        cursor: pointer;
                                                        transition: .15s;
                                                        font-size: .82rem;
                                                    }

                                                    .btn-edit:hover {
                                                        background: #d0e2ff;
                                                    }

                                                    .btn-del {
                                                        background: #fff0f0;
                                                        border: none;
                                                        color: #dc3545;
                                                        border-radius: 7px;
                                                        padding: 5px 10px;
                                                        cursor: pointer;
                                                        transition: .15s;
                                                        font-size: .82rem;
                                                    }

                                                    .btn-del:hover {
                                                        background: #ffe0e0;
                                                    }

                                                    /* ── Modal ── */
                                                    .modal-overlay {
                                                        display: none;
                                                        position: fixed;
                                                        inset: 0;
                                                        background: rgba(0, 0, 0, .4);
                                                        z-index: 1000;
                                                        align-items: center;
                                                        justify-content: center;
                                                    }

                                                    .modal-overlay.open {
                                                        display: flex;
                                                    }

                                                    .modal-box {
                                                        background: #fff;
                                                        border-radius: 16px;
                                                        padding: 28px;
                                                        width: 100%;
                                                        max-width: 500px;
                                                        max-height: 90vh;
                                                        overflow-y: auto;
                                                        box-shadow: 0 20px 60px rgba(0, 0, 0, .2);
                                                    }

                                                    .modal-box h5 {
                                                        font-weight: 700;
                                                        color: #1a2340;
                                                        margin: 0 0 20px;
                                                    }

                                                    .form-label {
                                                        font-size: .8rem;
                                                        font-weight: 600;
                                                        color: #555;
                                                    }

                                                    .form-control,
                                                    .form-select {
                                                        border-radius: 8px;
                                                        border: 1px solid #dde2ee;
                                                        font-size: .86rem;
                                                        padding: 8px 12px;
                                                        width: 100%;
                                                        outline: none;
                                                        transition: .2s;
                                                    }

                                                    .form-control:focus,
                                                    .form-select:focus {
                                                        border-color: var(--secondary);
                                                        box-shadow: 0 0 0 3px rgba(42, 82, 152, .1);
                                                    }

                                                    .form-group {
                                                        margin-bottom: 14px;
                                                    }

                                                    .modal-footer {
                                                        display: flex;
                                                        justify-content: flex-end;
                                                        gap: 10px;
                                                        margin-top: 20px;
                                                    }

                                                    .btn-cancel {
                                                        background: #f0f2f5;
                                                        border: none;
                                                        color: #555;
                                                        padding: 8px 18px;
                                                        border-radius: 8px;
                                                        cursor: pointer;
                                                        font-weight: 600;
                                                    }

                                                    .btn-save {
                                                        background: var(--primary);
                                                        border: none;
                                                        color: #fff;
                                                        padding: 8px 22px;
                                                        border-radius: 8px;
                                                        cursor: pointer;
                                                        font-weight: 600;
                                                    }

                                                    .btn-save:hover {
                                                        background: var(--secondary);
                                                    }

                                                    .row-count {
                                                        color: #aaa;
                                                        font-size: .8rem;
                                                        font-weight: 400;
                                                        margin-left: 6px;
                                                    }
                                                </style>
                                            </head>

                                            <body>

                                                <!-- ══════════ SIDEBAR ══════════ -->
                                                <div class="sidebar">
                                                    <div class="sb-brand">
                                                        <h5>🛡️ Admin Panel</h5>
                                                        <small>Fitness Challenge Tracker</small>
                                                    </div>
                                                    <div class="sb-section">Overview</div>
                                                    <a class='sb-link <%= "dashboard".equals(view) ? "active" : "" %>'
                                                        href="adminDashboard">
                                                        <i class="bi bi-speedometer2"></i> Dashboard
                                                    </a>
                                                    <div class="sb-section">Database Tables</div>
                                                    <a class='sb-link <%= "users".equals(view) ? "active" : "" %>'
                                                        href="adminDashboard?view=users">
                                                        <i class="bi bi-people"></i> Users <span class="badge-count">
                                                            <%= totalUsers %>
                                                        </span>
                                                    </a>
                                                    <a class='sb-link <%= "goals".equals(view) ? "active" : "" %>'
                                                        href="adminDashboard?view=goals">
                                                        <i class="bi bi-bullseye"></i> Goals <span class="badge-count">
                                                            <%= totalGoals %>
                                                        </span>
                                                    </a>
                                                    <a class='sb-link <%= "activities".equals(view) ? "active" : "" %>'
                                                        href="adminDashboard?view=activities">
                                                        <i class="bi bi-activity"></i> Activities <span
                                                            class="badge-count">
                                                            <%= totalActivities %>
                                                        </span>
                                                    </a>
                                                    <a class='sb-link <%= "nutrition".equals(view) ? "active" : "" %>'
                                                        href="adminDashboard?view=nutrition">
                                                        <i class="bi bi-egg-fried"></i> Nutrition <span
                                                            class="badge-count">
                                                            <%= totalNutrition %>
                                                        </span>
                                                    </a>
                                                    <div class="sb-section">System</div>
                                                    <a class='sb-link <%= "settings".equals(view) ? "active" : "" %>'
                                                        href="adminDashboard?view=settings">
                                                        <i class="bi bi-gear"></i> Settings
                                                    </a>
                                                    <div class="sb-bottom">
                                                        <a class="sb-link danger" href="logout"><i
                                                                class="bi bi-box-arrow-right"></i> Logout</a>
                                                    </div>
                                                </div>

                                                <!-- ══════════ MAIN ══════════ -->
                                                <div class="main">

                                                    <!-- Topbar -->
                                                    <div class="topbar">
                                                        <div>
                                                            <h5>
                                                                <% if ("users".equals(view)) { %>
                                                                    <i class="bi bi-people me-2"></i>Users
                                                                    <% } else if ("goals".equals(view)) { %>
                                                                        <i class="bi bi-bullseye me-2"></i>Goals
                                                                        <% } else if ("activities".equals(view)) { %>
                                                                            <i
                                                                                class="bi bi-activity me-2"></i>Activities
                                                                            <% } else if ("nutrition".equals(view)) { %>
                                                                                <i
                                                                                    class="bi bi-egg-fried me-2"></i>Nutrition
                                                                                <% } else if ("settings".equals(view)) {
                                                                                    %>
                                                                                    <i
                                                                                        class="bi bi-gear me-2"></i>Settings
                                                                                    <% } else { %>
                                                                                        <i
                                                                                            class="bi bi-speedometer2 me-2"></i>Dashboard
                                                                                        <% } %>
                                                            </h5>
                                                        </div>
                                                        <div style="display:flex;align-items:center;gap:12px;">
                                                            <span style="font-size:.85rem;color:#666;">👋 <%=
                                                                    adminUser.getFullName() %></span>
                                                        </div>
                                                    </div>

                                                    <div class="content">

                                                        <!-- ══════════════════════════════════════
         DASHBOARD HOME
    ══════════════════════════════════════ -->
                                                        <% if ("dashboard".equals(view)) { %>
                                                            <div class="mb-4">
                                                                <h2 class="fw-bold text-dark">Welcome back, <%=
                                                                        adminUser.getFullName() %>!</h2>
                                                                <p class="text-muted">Manage your fitness community and
                                                                    track database activity from here.</p>
                                                            </div>

                                                            <div class="stat-grid mb-4">
                                                                <div class="stat-card dark"
                                                                    onclick="location.href='adminDashboard?view=users'"
                                                                    style="cursor:pointer">
                                                                    <div>
                                                                        <h6>Total Users</h6>
                                                                        <div class="num">
                                                                            <%= totalUsers %>
                                                                        </div>
                                                                    </div>
                                                                    <i class="bi bi-people-fill ico"></i>
                                                                </div>
                                                                <div class="stat-card"
                                                                    onclick="location.href='adminDashboard?view=users'"
                                                                    style="cursor:pointer">
                                                                    <div>
                                                                        <h6 class="text-muted">Regular Users</h6>
                                                                        <div class="num" style="color:var(--secondary)">
                                                                            <%= regularUsers %>
                                                                        </div>
                                                                    </div>
                                                                    <i class="bi bi-person-fill ico"
                                                                        style="color:var(--secondary)"></i>
                                                                </div>
                                                                <div class="stat-card"
                                                                    onclick="location.href='adminDashboard?view=users'"
                                                                    style="cursor:pointer">
                                                                    <div>
                                                                        <h6 class="text-muted">Admins</h6>
                                                                        <div class="num text-danger">
                                                                            <%= adminCount %>
                                                                        </div>
                                                                    </div>
                                                                    <i
                                                                        class="bi bi-shield-fill-check ico text-danger"></i>
                                                                </div>
                                                                <div class="stat-card"
                                                                    onclick="location.href='adminDashboard?view=goals'"
                                                                    style="cursor:pointer">
                                                                    <div>
                                                                        <h6 class="text-muted">Goals</h6>
                                                                        <div class="num text-success">
                                                                            <%= totalGoals %>
                                                                        </div>
                                                                    </div>
                                                                    <i class="bi bi-bullseye ico text-success"></i>
                                                                </div>
                                                                <div class="stat-card"
                                                                    onclick="location.href='adminDashboard?view=activities'"
                                                                    style="cursor:pointer">
                                                                    <div>
                                                                        <h6 class="text-muted">Activities</h6>
                                                                        <div class="num" style="color:#f59e0b">
                                                                            <%= totalActivities %>
                                                                        </div>
                                                                    </div>
                                                                    <i class="bi bi-activity ico"
                                                                        style="color:#f59e0b"></i>
                                                                </div>
                                                                <div class="stat-card"
                                                                    onclick="location.href='adminDashboard?view=nutrition'"
                                                                    style="cursor:pointer">
                                                                    <div>
                                                                        <h6 class="text-muted">Nutrition Logs</h6>
                                                                        <div class="num text-info">
                                                                            <%= totalNutrition %>
                                                                        </div>
                                                                    </div>
                                                                    <i class="bi bi-egg-fried ico text-info"></i>
                                                                </div>
                                                            </div>
                                                            <div
                                                                style="background:#fff;border-radius:14px;padding:24px;box-shadow:0 2px 12px rgba(0,0,0,.06);">
                                                                <p style="color:#7a8499;margin:0;">Select a table from
                                                                    the sidebar to view, search, add, edit or delete
                                                                    records.</p>
                                                            </div>

                                                            <!-- ══════════════════════════════════════
         USERS TABLE
    ══════════════════════════════════════ -->
                                                            <% } else if ("users".equals(view)) { %>
                                                                <div class="page-toolbar">
                                                                    <h4>Users <span class="row-count">
                                                                            <%= allUsers !=null ? allUsers.size() : 0 %>
                                                                                records
                                                                        </span></h4>
                                                                    <div style="display:flex;gap:12px;">
                                                                        <div class="search-box">
                                                                            <i class="bi bi-search"></i>
                                                                            <input type="text" id="usrSrch"
                                                                                placeholder="Search users..."
                                                                                oninput="filterTbl('usrSrch','userTbl')">
                                                                        </div>
                                                                        <button class="btn-add"
                                                                            onclick="openModal('addUserModal')">
                                                                            <i class="bi bi-person-plus"></i> Add User
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                                <div class="tbl-card">
                                                                    <table class="data-tbl" id="userTbl">
                                                                        <thead>
                                                                            <tr>
                                                                                <th>#</th>
                                                                                <th>User</th>
                                                                                <th>Email</th>
                                                                                <th>Age</th>
                                                                                <th>Weight</th>
                                                                                <th>Height</th>
                                                                                <th>Role</th>
                                                                                <th>Actions</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <% if (allUsers !=null &&
                                                                                !allUsers.isEmpty()) { for (User u :
                                                                                allUsers) { String
                                                                                init=(u.getFullName()!=null &&
                                                                                !u.getFullName().isEmpty()) ?
                                                                                String.valueOf(u.getFullName().charAt(0)).toUpperCase()
                                                                                :
                                                                                String.valueOf(u.getUsername().charAt(0)).toUpperCase();
                                                                                String fn=u.getFullName() !=null ?
                                                                                u.getFullName() : u.getUsername(); %>
                                                                                <tr>
                                                                                    <td class="text-muted">
                                                                                        <%= u.getUserId() %>
                                                                                    </td>
                                                                                    <td>
                                                                                        <div class="user-cell">
                                                                                            <div class="avatar">
                                                                                                <%= init %>
                                                                                            </div>
                                                                                            <div class="user-info">
                                                                                                <strong>
                                                                                                    <%= fn %>
                                                                                                </strong><small>@<%=
                                                                                                        u.getUsername()
                                                                                                        %></small>
                                                                                            </div>
                                                                                        </div>
                                                                                    </td>
                                                                                    <td class="text-muted">
                                                                                        <%= u.getEmail() %>
                                                                                    </td>
                                                                                    <td class="text-muted"><%= u.getAge() %></td>
                                                                                    <td class="text-muted"><%= u.getWeight() %> kg</td>
                                                                                    <td class="text-muted"><%= u.getHeight() %> cm</td>
                                                                                    <td>
                                                                                        <% if
                                                                                            ("ADMIN".equals(u.getRole()))
                                                                                            { %>
                                                                                            <span
                                                                                                class="badge-admin">ADMIN</span>
                                                                                            <% } else if
                                                                                                ("MANAGER".equals(u.getRole()))
                                                                                                { %>
                                                                                                <span
                                                                                                    class="badge-manager">MANAGER</span>
                                                                                                <% } else { %>
                                                                                                    <span
                                                                                                        class="badge-user">USER</span>
                                                                                                    <% } %>
                                                                                    </td>
                                                                                    <td>
                                                                                        <div class="action-btns">
                                                                                            <% String
                                                                                                _ufn=u.getFullName()==null
                                                                                                ? "" :
                                                                                                u.getFullName().replace("'", "\\'"
                                                                                                ).replace("\"", "&quot;"
                                                                                                ); String
                                                                                                _uun=u.getUsername()==null
                                                                                                ? "" :
                                                                                                u.getUsername().replace("'", "\\'"
                                                                                                ).replace("\"", "&quot;"
                                                                                                ); String
                                                                                                _uem=u.getEmail()==null
                                                                                                ? "" :
                                                                                                u.getEmail().replace("'", "\\'"
                                                                                                ).replace("\"", "&quot;"
                                                                                                ); String
                                                                                                _uOC="openEditUser(" +
                                                                                                u.getUserId() + ", '" +
                                                                                                _ufn + "', '" + _uun
                                                                                                + "', '" + _uem + "', '"
                                                                                                + u.getRole() + "', " + u.getAge() + ", " + u.getWeight() + ", " + u.getHeight() + ")" ;
                                                                                                String
                                                                                                _uDel="return confirm('Delete user @"
                                                                                                + _uun + "?')" ; %>
                                                                                                <button class="btn-edit"
                                                                                                    title="Edit"
                                                                                                    onclick="<%= _uOC %>">
                                                                                                    <i
                                                                                                        class="bi bi-pencil"></i>
                                                                                                    Edit
                                                                                                </button>
                                                                                                <form
                                                                                                    action="adminDashboard"
                                                                                                    method="POST"
                                                                                                    style="display:inline"
                                                                                                    onsubmit="<%= _uDel %>">
                                                                                                    <input type="hidden"
                                                                                                        name="action"
                                                                                                        value="deleteUser">
                                                                                                    <input type="hidden"
                                                                                                        name="redirectView"
                                                                                                        value="users">
                                                                                                    <input type="hidden"
                                                                                                        name="id"
                                                                                                        value="<%= u.getUserId() %>">
                                                                                                    <button
                                                                                                        class="btn-del"
                                                                                                        type="submit">
                                                                                                        <i
                                                                                                            class="bi bi-trash3"></i>
                                                                                                        Delete
                                                                                                    </button>
                                                                                                </form>
                                                                                        </div>
                                                                                    </td>
                                                                                </tr>
                                                                                <% } } else { %>
                                                                                    <tr>
                                                                                        <td colspan="8">
                                                                                            <div class="no-data"><i
                                                                                                    class="bi bi-inbox"></i>No
                                                                                                users found.</div>
                                                                                        </td>
                                                                                    </tr>
                                                                                    <% } %>
                                                                        </tbody>
                                                                    </table>
                                                                </div>

                                                                <!-- Add User Modal -->
                                                                <div class="modal-overlay" id="addUserModal">
                                                                    <div class="modal-box">
                                                                        <h5><i class="bi bi-person-plus me-2"></i>Add
                                                                            New User</h5>
                                                                        <form action="adminDashboard" method="POST">
                                                                            <input type="hidden" name="action"
                                                                                value="addUser">
                                                                            <input type="hidden" name="redirectView"
                                                                                value="users">
                                                                            <div class="form-group"><label
                                                                                    class="form-label">Full Name</label>
                                                                                <input type="text" name="fullName"
                                                                                    class="form-control" required>
                                                                            </div>
                                                                            <div class="form-group"><label
                                                                                    class="form-label">Username</label>
                                                                                <input type="text" name="username"
                                                                                    class="form-control" required>
                                                                            </div>
                                                                            <div class="form-group"><label
                                                                                    class="form-label">Email</label>
                                                                                <input type="email" name="email"
                                                                                    class="form-control" required>
                                                                            </div>
                                                                            <div class="form-group"><label
                                                                                    class="form-label">Password</label>
                                                                                <input type="password" name="password"
                                                                                    class="form-control" required>
                                                                            </div>
                                                                            <div class="row">
                                                                                <div class="col-md-4 mb-3">
                                                                                    <label class="form-label">Age</label>
                                                                                    <input type="number" name="age" class="form-control" required>
                                                                                </div>
                                                                                <div class="col-md-4 mb-3">
                                                                                    <label class="form-label">Weight (kg)</label>
                                                                                    <input type="number" step="0.1" name="weight" class="form-control" required>
                                                                                </div>
                                                                                <div class="col-md-4 mb-3">
                                                                                    <label class="form-label">Height (cm)</label>
                                                                                    <input type="number" step="0.1" name="height" class="form-control" required>
                                                                                </div>
                                                                            </div>
                                                                            <div class="form-group"><label
                                                                                    class="form-label">Role</label>
                                                                                <select name="role" class="form-select">
                                                                                    <option value="USER">USER</option>
                                                                                    <option value="MANAGER">MANAGER
                                                                                    </option>
                                                                                    <option value="ADMIN">ADMIN</option>
                                                                                </select>
                                                                            </div>
                                                                            <div class="modal-footer">
                                                                                <button type="button" class="btn-cancel"
                                                                                    onclick="closeModal('addUserModal')">Cancel</button>
                                                                                <button type="submit"
                                                                                    class="btn-save">Save User</button>
                                                                            </div>
                                                                        </form>
                                                                    </div>
                                                                </div>

                                                                <!-- Edit User Modal -->
                                                                <div class="modal-overlay" id="editUserModal">
                                                                    <div class="modal-box">
                                                                        <h5><i class="bi bi-pencil me-2"></i>Edit User
                                                                        </h5>
                                                                        <form action="adminDashboard" method="POST">
                                                                            <input type="hidden" name="action"
                                                                                value="editUser">
                                                                            <input type="hidden" name="redirectView"
                                                                                value="users">
                                                                            <input type="hidden" name="userId"
                                                                                id="eu_id">
                                                                            <div class="form-group"><label
                                                                                    class="form-label">Full Name</label>
                                                                                <input type="text" name="fullName"
                                                                                    id="eu_fn" class="form-control"
                                                                                    required>
                                                                            </div>
                                                                            <div class="form-group"><label
                                                                                    class="form-label">Username</label>
                                                                                <input type="text" name="username"
                                                                                    id="eu_un" class="form-control"
                                                                                    required>
                                                                            </div>
                                                                            <div class="form-group"><label
                                                                                    class="form-label">Email</label>
                                                                                <input type="email" name="email"
                                                                                    id="eu_em" class="form-control"
                                                                                    required>
                                                                            </div>
                                                                            <div class="form-group"><label
                                                                                    class="form-label">Role</label>
                                                                                <select name="role" id="eu_role"
                                                                                    class="form-select">
                                                                                    <option value="USER">USER</option>
                                                                                    <option value="MANAGER">MANAGER
                                                                                    </option>
                                                                                    <option value="ADMIN">ADMIN</option>
                                                                                </select>
                                                                            </div>
                                                                            <div class="row">
                                                                                <div class="col-md-4 mb-3">
                                                                                    <label class="form-label">Age</label>
                                                                                    <input type="number" name="age" id="eu_age" class="form-control" required>
                                                                                </div>
                                                                                <div class="col-md-4 mb-3">
                                                                                    <label class="form-label">Weight (kg)</label>
                                                                                    <input type="number" step="0.1" name="weight" id="eu_weight" class="form-control" required>
                                                                                </div>
                                                                                <div class="col-md-4 mb-3">
                                                                                    <label class="form-label">Height (cm)</label>
                                                                                    <input type="number" step="0.1" name="height" id="eu_height" class="form-control" required>
                                                                                </div>
                                                                            </div>
                                                                            <div class="modal-footer">
                                                                                <button type="button" class="btn-cancel"
                                                                                    onclick="closeModal('editUserModal')">Cancel</button>
                                                                                <button type="submit"
                                                                                    class="btn-save">Update
                                                                                    User</button>
                                                                            </div>
                                                                        </form>
                                                                    </div>
                                                                </div>

                                                                <!-- ══════════════════════════════════════
         GOALS TABLE
    ══════════════════════════════════════ -->
                                                                <% } else if ("goals".equals(view)) { %>
                                                                    <div class="page-toolbar">
                                                                        <h4>Goals <span class="row-count">
                                                                                <%= allGoals !=null ? allGoals.size() :
                                                                                    0 %> records
                                                                            </span></h4>
                                                                        <div style="display:flex;gap:12px;">
                                                                            <div class="search-box">
                                                                                <i class="bi bi-search"></i>
                                                                                <input type="text" id="goalSrch"
                                                                                    placeholder="Search goals..."
                                                                                    oninput="filterTbl('goalSrch','goalTbl')">
                                                                            </div>
                                                                            <button class="btn-add"
                                                                                onclick="openModal('addGoalModal')">
                                                                                <i class="bi bi-plus-lg"></i> Add Goal
                                                                            </button>
                                                                        </div>
                                                                    </div>
                                                                    <div class="tbl-card">
                                                                        <table class="data-tbl" id="goalTbl">
                                                                            <thead>
                                                                                <tr>
                                                                                    <th>#</th>
                                                                                    <th>User</th>
                                                                                    <th>Title</th>
                                                                                    <th>Target</th>
                                                                                    <th>Progress</th>
                                                                                    <th>Start Date</th>
                                                                                    <th>Deadline</th>
                                                                                    <th>Status</th>
                                                                                    <th>Actions</th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                <% if (allGoals !=null &&
                                                                                    !allGoals.isEmpty()) {
                                                                                        java.sql.Date today = new java.sql.Date(System.currentTimeMillis());
                                                                                        for (Goal g : allGoals) {
                                                                                            String uname=usernameMap !=null ? usernameMap.getOrDefault(g.getUserId(),"-") : "-" ;
                                                                                            boolean hasStarted = false;
                                                                                            if (allActivities != null) {
                                                                                                for (Activity act : allActivities) {
                                                                                                    if (act.getUserId() == g.getUserId()) {
                                                                                                        hasStarted = true;
                                                                                                        break;
                                                                                                    }
                                                                                                }
                                                                                            }
                                                                                            String calcStatus = "IN_PROGRESS";
                                                                                            if (g.getDeadline() != null && g.getDeadline().before(today)) {
                                                                                                calcStatus = "COMPLETED";
                                                                                            } else if (hasStarted) {
                                                                                                calcStatus = "PENDING";
                                                                                            }
                                                                                            double pct=g.getTargetValue()> 0 ? Math.min(100, g.getCurrentValue()/g.getTargetValue()*100) : 0; %>
                                                                                    <tr>
                                                                                        <td class="text-muted">
                                                                                            <%= g.getGoalId() %>
                                                                                        </td>
                                                                                        <td><span class="badge-user">@
                                                                                                <%= uname %>
                                                                                            </span></td>
                                                                                        <td><strong>
                                                                                                <%= g.getTitle() %>
                                                                                            </strong>
                                                                                            <% if(g.getDescription()!=null
                                                                                                &&
                                                                                                !g.getDescription().isEmpty())
                                                                                                { %>
                                                                                                <br><small
                                                                                                    class="text-muted">
                                                                                                    <%= g.getDescription()
                                                                                                        %>
                                                                                                </small>
                                                                                                <% } %>
                                                                                        </td>
                                                                                        <td>
                                                                                            <%= g.getTargetValue() %>
                                                                                        </td>
                                                                                        <td>
                                                                                            <div
                                                                                                style="width:90px;background:#eef0f7;border-radius:6px;height:7px;">
                                                                                                <div
                                                                                                    style="width:<%= (int)pct %>%;height:7px;border-radius:6px;background:var(--secondary);">
                                                                                                </div>
                                                                                            </div>
                                                                                            <small class="text-muted">
                                                                                                <%= String.format("%.0f",pct)
                                                                                                    %>%
                                                                                            </small>
                                                                                        </td>
                                                                                        <td class="text-muted">
                                                                                            <%= g.getStartDate() %>
                                                                                        </td>
                                                                                        <td class="text-muted">
                                                                                            <%= g.getDeadline() %>
                                                                                        </td>
                                                                                        <td>
                                                                                            <%
                                                                                                 if ("COMPLETED".equals(calcStatus)) { %>
                                                                                                     <span class="badge-completed">Completed</span>
                                                                                                 <% } else if ("IN_PROGRESS".equals(calcStatus)) { %>
                                                                                                     <span class="badge-progress">In Progress</span>
                                                                                                 <% } else { %>
                                                                                                     <span class="badge-pending">Pending</span>
                                                                                                 <% } %>
                                                                                        </td>
                                                                                        <td>
                                                                                            <div class="action-btns">
                                                                                                <% String
                                                                                                    _gtitle=g.getTitle()==null
                                                                                                    ? "" :
                                                                                                    g.getTitle().replace("'", "\\'"
                                                                                                    ).replace("\"", "&quot;"
                                                                                                    ); String
                                                                                                    _gdesc=g.getDescription()==null
                                                                                                    ? "" :
                                                                                                    g.getDescription().replace("'", "\\'"
                                                                                                    ).replace("\"", "&quot;"
                                                                                                    ); String
                                                                                                    _gOC="openEditGoal("
                                                                                                    + g.getGoalId()
                                                                                                    + ", '" + _gtitle
                                                                                                    + "', '" + _gdesc
                                                                                                    + "', " +
                                                                                                    g.getTargetValue()
                                                                                                    + ", '" +
                                                                                                    g.getStartDate()
                                                                                                    + "', '" +
                                                                                                    g.getDeadline()
                                                                                                    + "', '" +
                                                                                                    g.getStatus() + "')"
                                                                                                    ; String
                                                                                                    _gDel="return confirm('Delete goal #"
                                                                                                    + g.getGoalId()
                                                                                                    + "?')" ; %>
                                                                                                    <button
                                                                                                        class="btn-edit"
                                                                                                        title="Edit"
                                                                                                        onclick="<%= _gOC %>">
                                                                                                        <i
                                                                                                            class="bi bi-pencil"></i>
                                                                                                        Edit
                                                                                                    </button>
                                                                                                    <form
                                                                                                        action="adminDashboard"
                                                                                                        method="POST"
                                                                                                        style="display:inline"
                                                                                                        onsubmit="<%= _gDel %>">
                                                                                                        <input
                                                                                                            type="hidden"
                                                                                                            name="action"
                                                                                                            value="deleteGoal">
                                                                                                        <input
                                                                                                            type="hidden"
                                                                                                            name="redirectView"
                                                                                                            value="goals">
                                                                                                        <input
                                                                                                            type="hidden"
                                                                                                            name="id"
                                                                                                            value="<%= g.getGoalId() %>">
                                                                                                        <button
                                                                                                            class="btn-del"
                                                                                                            type="submit"><i
                                                                                                                class="bi bi-trash3"></i>
                                                                                                            Delete</button>
                                                                                                    </form>
                                                                                            </div>
                                                                                        </td>
                                                                                    </tr>
                                                                                    <% } } else { %>
                                                                                        <tr>
                                                                                            <td colspan="8">
                                                                                                <div class="no-data"><i
                                                                                                        class="bi bi-bullseye"></i>No
                                                                                                    goals found.</div>
                                                                                            </td>
                                                                                        </tr>
                                                                                        <% } %>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>

                                                                    <!-- Add Goal Modal -->
                                                                    <div class="modal-overlay" id="addGoalModal">
                                                                        <div class="modal-box">
                                                                            <h5><i class="bi bi-bullseye me-2"></i>Add
                                                                                New Goal</h5>
                                                                            <form action="adminDashboard" method="POST">
                                                                                <input type="hidden" name="action"
                                                                                    value="addGoal">
                                                                                <input type="hidden" name="redirectView"
                                                                                    value="goals">
                                                                                <div class="form-group"><label
                                                                                        class="form-label">User</label>
                                                                                    <select name="userId"
                                                                                        class="form-select" required>
                                                                                        <% if (allUsers!=null) for (User
                                                                                            u:allUsers) { %>
                                                                                            <option
                                                                                                value="<%= u.getUserId() %>">
                                                                                                <%= u.getUsername() %>
                                                                                            </option>
                                                                                            <% } %>
                                                                                    </select>
                                                                                </div>
                                                                                <div class="form-group"><label
                                                                                        class="form-label">Title</label>
                                                                                    <input type="text" name="title"
                                                                                        class="form-control" required>
                                                                                </div>
                                                                                <div class="form-group"><label
                                                                                        class="form-label">Description</label>
                                                                                    <input type="text"
                                                                                        name="description"
                                                                                        class="form-control">
                                                                                </div>
                                                                                <div class="form-group"><label
                                                                                        class="form-label">Target
                                                                                        Value</label>
                                                                                    <input type="number" step="0.01"
                                                                                        name="targetValue"
                                                                                        class="form-control" required>
                                                                                </div>
                                                                                <div class="form-group"><label
                                                                                        class="form-label">Start Date</label>
                                                                                    <input type="date" name="startDate"
                                                                                        class="form-control" required>
                                                                                </div>
                                                                                <div class="form-group"><label
                                                                                        class="form-label">Deadline</label>
                                                                                    <input type="date" name="deadline"
                                                                                        class="form-control" required>
                                                                                </div>
                                                                                <div class="modal-footer">
                                                                                    <button type="button"
                                                                                        class="btn-cancel"
                                                                                        onclick="closeModal('addGoalModal')">Cancel</button>
                                                                                    <button type="submit"
                                                                                        class="btn-save">Save
                                                                                        Goal</button>
                                                                                </div>
                                                                            </form>
                                                                        </div>
                                                                    </div>

                                                                    <!-- Edit Goal Modal -->
                                                                    <div class="modal-overlay" id="editGoalModal">
                                                                        <div class="modal-box">
                                                                            <h5><i class="bi bi-pencil me-2"></i>Edit
                                                                                Goal</h5>
                                                                            <form action="adminDashboard" method="POST">
                                                                                <input type="hidden" name="action"
                                                                                    value="editGoal">
                                                                                <input type="hidden" name="redirectView"
                                                                                    value="goals">
                                                                                <input type="hidden" name="goalId"
                                                                                    id="eg_id">
                                                                                <div class="form-group"><label
                                                                                        class="form-label">Title</label>
                                                                                    <input type="text" name="title"
                                                                                        id="eg_title"
                                                                                        class="form-control" required>
                                                                                </div>
                                                                                <div class="form-group"><label
                                                                                        class="form-label">Description</label>
                                                                                    <input type="text"
                                                                                        name="description" id="eg_desc"
                                                                                        class="form-control">
                                                                                </div>
                                                                                <div class="form-group"><label
                                                                                        class="form-label">Target
                                                                                        Value</label>
                                                                                    <input type="number" step="0.01"
                                                                                        name="targetValue"
                                                                                        id="eg_target"
                                                                                        class="form-control" required>
                                                                                </div>
                                                                                <div class="form-group"><label
                                                                                        class="form-label">Start Date</label>
                                                                                    <input type="date" name="startDate"
                                                                                        id="eg_startDate"
                                                                                        class="form-control" required>
                                                                                </div>
                                                                                <div class="form-group"><label
                                                                                        class="form-label">Deadline</label>
                                                                                    <input type="date" name="deadline"
                                                                                        id="eg_deadline"
                                                                                        class="form-control" required>
                                                                                </div>
                                                                                <div class="form-group"><label
                                                                                        class="form-label">Status</label>
                                                                                    <select name="status" id="eg_status"
                                                                                        class="form-select">
                                                                                        <option value="PENDING">Pending
                                                                                        </option>
                                                                                        <option value="IN_PROGRESS">In
                                                                                            Progress</option>
                                                                                        <option value="COMPLETED">
                                                                                            Completed</option>
                                                                                    </select>
                                                                                </div>
                                                                                <div class="modal-footer">
                                                                                    <button type="button"
                                                                                        class="btn-cancel"
                                                                                        onclick="closeModal('editGoalModal')">Cancel</button>
                                                                                    <button type="submit"
                                                                                        class="btn-save">Update
                                                                                        Goal</button>
                                                                                </div>
                                                                            </form>
                                                                        </div>
                                                                    </div>

                                                                    <!-- ══════════════════════════════════════
         ACTIVITIES TABLE
    ══════════════════════════════════════ -->
                                                                    <% } else if ("activities".equals(view)) { %>
                                                                        <div class="page-toolbar">
                                                                            <h4>Activities <span class="row-count">
                                                                                    <%= allActivities !=null ?
                                                                                        allActivities.size() : 0 %>
                                                                                        records
                                                                                </span></h4>
                                                                            <div style="display:flex;gap:12px;">
                                                                                <div class="search-box">
                                                                                    <i class="bi bi-search"></i>
                                                                                    <input type="text" id="actSrch"
                                                                                        placeholder="Search activities..."
                                                                                        oninput="filterTbl('actSrch','actTbl')">
                                                                                </div>
                                                                                <button class="btn-add"
                                                                                    onclick="openModal('addActModal')">
                                                                                    <i class="bi bi-activity"></i> Add
                                                                                    Activity
                                                                                </button>
                                                                            </div>
                                                                        </div>
                                                                        <div class="tbl-card">
                                                                            <table class="data-tbl" id="actTbl">
                                                                                <thead>
                                                                                    <tr>
                                                                                        <th>#</th>
                                                                                        <th>User</th>
                                                                                        <th>Activity Type</th>
                                                                                        <th>Duration</th>
                                                                                        <th>Calories Burned</th>
                                                                                        <th>Date</th>
                                                                                        <th>Actions</th>
                                                                                    </tr>
                                                                                </thead>
                                                                                <tbody>
                                                                                    <% if (allActivities !=null &&
                                                                                        !allActivities.isEmpty()) { for
                                                                                        (Activity a : allActivities) {
                                                                                        String uname=usernameMap !=null
                                                                                        ?
                                                                                        usernameMap.getOrDefault(a.getUserId(),"-")
                                                                                        : "-" ; %>
                                                                                        <tr>
                                                                                            <td class="text-muted">
                                                                                                <%= a.getActivityId() %>
                                                                                            </td>
                                                                                            <td><span
                                                                                                    class="badge-user">@
                                                                                                    <%= uname %>
                                                                                                </span>
                                                                                            </td>
                                                                                            <td><i
                                                                                                    class="bi bi-lightning-charge text-warning me-1"></i><strong>
                                                                                                    <%= a.getActivityType()
                                                                                                        %>
                                                                                                </strong></td>
                                                                                            <td>
                                                                                                <%= a.getDurationMinutes()
                                                                                                    %> min
                                                                                            </td>
                                                                                            <td><span
                                                                                                    style="color:#10b981;font-weight:600;">
                                                                                                    <%= a.getCaloriesBurned()
                                                                                                        %> kcal
                                                                                                </span></td>
                                                                                            <td class="text-muted">
                                                                                                <%= a.getActivityDate()
                                                                                                    %>
                                                                                            </td>
                                                                                            <td>
                                                                                                <div
                                                                                                    class="action-btns">
                                                                                                    <% String
                                                                                                        _atype=a.getActivityType()==null
                                                                                                        ? "" :
                                                                                                        a.getActivityType().replace("'", "\\'"
                                                                                                        ).replace("\"", "&quot;"
                                                                                                        ); String
                                                                                                        _aOC="openEditAct("
                                                                                                        +
                                                                                                        a.getActivityId()
                                                                                                        + ", '" + _atype
                                                                                                        + "', " +
                                                                                                        a.getDurationMinutes()
                                                                                                        + ", " +
                                                                                                        a.getCaloriesBurned()
                                                                                                        + ", '" +
                                                                                                        a.getActivityDate()
                                                                                                        + "')" ; %>
                                                                                                        <button
                                                                                                            class="btn-edit"
                                                                                                            title="Edit"
                                                                                                            onclick="<%= _aOC %>">
                                                                                                            <i
                                                                                                                class="bi bi-pencil"></i>
                                                                                                            Edit
                                                                                                        </button>
                                                                                                        <form
                                                                                                            action="adminDashboard"
                                                                                                            method="POST"
                                                                                                            style="display:inline"
                                                                                                            onsubmit="return confirm('Delete activity #<%= a.getActivityId() %>?')">
                                                                                                            <input
                                                                                                                type="hidden"
                                                                                                                name="action"
                                                                                                                value="deleteActivity">
                                                                                                            <input
                                                                                                                type="hidden"
                                                                                                                name="redirectView"
                                                                                                                value="activities">
                                                                                                            <input
                                                                                                                type="hidden"
                                                                                                                name="id"
                                                                                                                value="<%= a.getActivityId() %>">
                                                                                                            <button
                                                                                                                class="btn-del"
                                                                                                                type="submit">
                                                                                                                <i
                                                                                                                    class="bi bi-trash3"></i>
                                                                                                                Delete
                                                                                                            </button>
                                                                                                        </form>
                                                                                                </div>
                                                                                            </td>
                                                                                        </tr>
                                                                                        <% } } else { %>
                                                                                            <tr>
                                                                                                <td colspan="7">
                                                                                                    <div
                                                                                                        class="no-data">
                                                                                                        <i
                                                                                                            class="bi bi-activity"></i>No
                                                                                                        activities
                                                                                                        found.
                                                                                                    </div>
                                                                                                </td>
                                                                                            </tr>
                                                                                            <% } %>
                                                                                </tbody>
                                                                            </table>
                                                                        </div>

                                                                        <!-- Add Activity Modal -->
                                                                        <div class="modal-overlay" id="addActModal">
                                                                            <div class="modal-box">
                                                                                <h5><i
                                                                                        class="bi bi-activity me-2"></i>Add
                                                                                    New Activity</h5>
                                                                                <form action="adminDashboard"
                                                                                    method="POST">
                                                                                    <input type="hidden" name="action"
                                                                                        value="addActivity">
                                                                                    <input type="hidden"
                                                                                        name="redirectView"
                                                                                        value="activities">
                                                                                    <div class="form-group"><label
                                                                                            class="form-label">User</label>
                                                                                        <select name="userId"
                                                                                            class="form-select"
                                                                                            required>
                                                                                            <% if (allUsers!=null) for
                                                                                                (User u:allUsers) { %>
                                                                                                <option
                                                                                                    value="<%= u.getUserId() %>">
                                                                                                    <%= u.getUsername()
                                                                                                        %>
                                                                                                </option>
                                                                                                <% } %>
                                                                                        </select>
                                                                                    </div>
                                                                                    <div class="form-group"><label
                                                                                            class="form-label">Activity
                                                                                            Type</label>
                                                                                        <input type="text"
                                                                                            name="activityType"
                                                                                            class="form-control"
                                                                                            placeholder="e.g. Running"
                                                                                            required>
                                                                                    </div>
                                                                                    <div class="form-group"><label
                                                                                            class="form-label">Duration
                                                                                            (minutes)</label>
                                                                                        <input type="number"
                                                                                            name="durationMinutes"
                                                                                            class="form-control"
                                                                                            required>
                                                                                    </div>
                                                                                    <div class="form-group"><label
                                                                                            class="form-label">Calories
                                                                                            Burned</label>
                                                                                        <input type="number"
                                                                                            name="caloriesBurned"
                                                                                            class="form-control"
                                                                                            required>
                                                                                    </div>
                                                                                    <div class="form-group"><label
                                                                                            class="form-label">Date</label>
                                                                                        <input type="date"
                                                                                            name="activityDate"
                                                                                            class="form-control"
                                                                                            required>
                                                                                    </div>
                                                                                    <div class="modal-footer">
                                                                                        <button type="button"
                                                                                            class="btn-cancel"
                                                                                            onclick="closeModal('addActModal')">Cancel</button>
                                                                                        <button type="submit"
                                                                                            class="btn-save">Save
                                                                                            Activity</button>
                                                                                    </div>
                                                                                </form>
                                                                            </div>
                                                                        </div>

                                                                        <!-- Edit Activity Modal -->
                                                                        <div class="modal-overlay" id="editActModal">
                                                                            <div class="modal-box">
                                                                                <h5><i
                                                                                        class="bi bi-pencil me-2"></i>Edit
                                                                                    Activity</h5>
                                                                                <form action="adminDashboard"
                                                                                    method="POST">
                                                                                    <input type="hidden" name="action"
                                                                                        value="editActivity">
                                                                                    <input type="hidden"
                                                                                        name="redirectView"
                                                                                        value="activities">
                                                                                    <input type="hidden"
                                                                                        name="activityId" id="ea_id">
                                                                                    <div class="form-group"><label
                                                                                            class="form-label">Activity
                                                                                            Type</label>
                                                                                        <input type="text"
                                                                                            name="activityType"
                                                                                            id="ea_type"
                                                                                            class="form-control"
                                                                                            required>
                                                                                    </div>
                                                                                    <div class="form-group"><label
                                                                                            class="form-label">Duration
                                                                                            (minutes)</label>
                                                                                        <input type="number"
                                                                                            name="durationMinutes"
                                                                                            id="ea_dur"
                                                                                            class="form-control"
                                                                                            required>
                                                                                    </div>
                                                                                    <div class="form-group"><label
                                                                                            class="form-label">Calories
                                                                                            Burned</label>
                                                                                        <input type="number"
                                                                                            name="caloriesBurned"
                                                                                            id="ea_cal"
                                                                                            class="form-control"
                                                                                            required>
                                                                                    </div>
                                                                                    <div class="form-group"><label
                                                                                            class="form-label">Date</label>
                                                                                        <input type="date"
                                                                                            name="activityDate"
                                                                                            id="ea_date"
                                                                                            class="form-control"
                                                                                            required>
                                                                                    </div>
                                                                                    <div class="modal-footer">
                                                                                        <button type="button"
                                                                                            class="btn-cancel"
                                                                                            onclick="closeModal('editActModal')">Cancel</button>
                                                                                        <button type="submit"
                                                                                            class="btn-save">Update
                                                                                            Activity</button>
                                                                                    </div>
                                                                                </form>
                                                                            </div>
                                                                        </div>

                                                                        <!-- ══════════════════════════════════════
         NUTRITION TABLE
    ══════════════════════════════════════ -->
                                                                        <% } else if ("nutrition".equals(view)) { %>
                                                                            <div class="page-toolbar">
                                                                                <h4>Nutrition Logs <span
                                                                                        class="row-count">
                                                                                        <%= allNutrition !=null ?
                                                                                            allNutrition.size() : 0 %>
                                                                                            records
                                                                                    </span></h4>
                                                                                <div style="display:flex;gap:12px;">
                                                                                    <div class="search-box">
                                                                                        <i class="bi bi-search"></i>
                                                                                        <input type="text" id="nutSrch"
                                                                                            placeholder="Search logs..."
                                                                                            oninput="filterTbl('nutSrch','nutTbl')">
                                                                                    </div>
                                                                                    <button class="btn-add"
                                                                                        onclick="openModal('addNutModal')">
                                                                                        <i class="bi bi-egg-fried"></i>
                                                                                        Add Log
                                                                                    </button>
                                                                                </div>
                                                                            </div>
                                                                            <div class="tbl-card">
                                                                                <table class="data-tbl" id="nutTbl">
                                                                                    <thead>
                                                                                        <tr>
                                                                                            <th>#</th>
                                                                                            <th>User</th>
                                                                                            <th>Food Item</th>
                                                                                            <th>Calories Consumed</th>
                                                                                            <th>Date</th>
                                                                                            <th>Actions</th>
                                                                                        </tr>
                                                                                    </thead>
                                                                                    <tbody>
                                                                                        <% if (allNutrition !=null &&
                                                                                            !allNutrition.isEmpty()) {
                                                                                            for (Nutrition n :
                                                                                            allNutrition) { String
                                                                                            uname=usernameMap !=null ?
                                                                                            usernameMap.getOrDefault(n.getUserId(),"-")
                                                                                            : "-" ; %>
                                                                                            <tr>
                                                                                                <td class="text-muted">
                                                                                                    <%= n.getLogId() %>
                                                                                                </td>
                                                                                                <td><span
                                                                                                        class="badge-user">@
                                                                                                        <%= uname %>
                                                                                                    </span></td>
                                                                                                <td><i
                                                                                                        class="bi bi-egg-fried text-warning me-1"></i><strong>
                                                                                                        <%= n.getFoodItem()
                                                                                                            %>
                                                                                                    </strong></td>
                                                                                                <td><span
                                                                                                        style="color:#06b6d4;font-weight:600;">
                                                                                                        <%= n.getCaloriesConsumed()
                                                                                                            %> kcal
                                                                                                    </span></td>
                                                                                                <td class="text-muted">
                                                                                                    <%= n.getLogDate()
                                                                                                        %>
                                                                                                </td>
                                                                                                <td>
                                                                                                    <div
                                                                                                        class="action-btns">
                                                                                                        <% String
                                                                                                            _nfood=n.getFoodItem()==null
                                                                                                            ? "" :
                                                                                                            n.getFoodItem().replace("'", "\\'"
                                                                                                            ); String
                                                                                                            _nOC="openEditNut("
                                                                                                            +
                                                                                                            n.getLogId()
                                                                                                            + ", '" +
                                                                                                            _nfood
                                                                                                            + "', " +
                                                                                                            n.getCaloriesConsumed()
                                                                                                            + ", '" +
                                                                                                            n.getLogDate()
                                                                                                            + "')" ; %>
                                                                                                            <button
                                                                                                                class="btn-edit"
                                                                                                                title="Edit"
                                                                                                                onclick="<%= _nOC %>">
                                                                                                                <i
                                                                                                                    class="bi bi-pencil"></i>
                                                                                                                Edit
                                                                                                            </button>
                                                                                                            <form
                                                                                                                action="adminDashboard"
                                                                                                                method="POST"
                                                                                                                style="display:inline"
                                                                                                                onsubmit="return confirm('Delete log #<%= n.getLogId() %>?')">
                                                                                                                <input
                                                                                                                    type="hidden"
                                                                                                                    name="action"
                                                                                                                    value="deleteNutrition">
                                                                                                                <input
                                                                                                                    type="hidden"
                                                                                                                    name="redirectView"
                                                                                                                    value="nutrition">
                                                                                                                <input
                                                                                                                    type="hidden"
                                                                                                                    name="id"
                                                                                                                    value="<%= n.getLogId() %>">
                                                                                                                <button
                                                                                                                    class="btn-del"
                                                                                                                    type="submit"><i
                                                                                                                        class="bi bi-trash3"></i>
                                                                                                                    Delete</button>
                                                                                                            </form>
                                                                                                    </div>
                                                                                                </td>
                                                                                            </tr>
                                                                                            <% } } else { %>
                                                                                                <tr>
                                                                                                    <td colspan="6">
                                                                                                        <div
                                                                                                            class="no-data">
                                                                                                            <i
                                                                                                                class="bi bi-egg-fried"></i>No
                                                                                                            nutrition
                                                                                                            logs found.
                                                                                                        </div>
                                                                                                    </td>
                                                                                                </tr>
                                                                                                <% } %>
                                                                                    </tbody>
                                                                                </table>
                                                                            </div>

                                                                            <!-- Add Nutrition Modal -->
                                                                            <div class="modal-overlay" id="addNutModal">
                                                                                <div class="modal-box">
                                                                                    <h5><i
                                                                                            class="bi bi-egg-fried me-2"></i>Add
                                                                                        Nutrition Log</h5>
                                                                                    <form action="adminDashboard"
                                                                                        method="POST">
                                                                                        <input type="hidden"
                                                                                            name="action"
                                                                                            value="addNutrition">
                                                                                        <input type="hidden"
                                                                                            name="redirectView"
                                                                                            value="nutrition">
                                                                                        <div class="form-group"><label
                                                                                                class="form-label">User</label>
                                                                                            <select name="userId"
                                                                                                class="form-select"
                                                                                                required>
                                                                                                <% if (allUsers!=null)
                                                                                                    for (User
                                                                                                    u:allUsers) { %>
                                                                                                    <option
                                                                                                        value="<%= u.getUserId() %>">
                                                                                                        <%= u.getUsername()
                                                                                                            %>
                                                                                                    </option>
                                                                                                    <% } %>
                                                                                            </select>
                                                                                        </div>
                                                                                        <div class="form-group"><label
                                                                                                class="form-label">Food
                                                                                                Item</label>
                                                                                            <input type="text"
                                                                                                name="foodItem"
                                                                                                class="form-control"
                                                                                                placeholder="e.g. Grilled Chicken"
                                                                                                required>
                                                                                        </div>
                                                                                        <div class="form-group"><label
                                                                                                class="form-label">Calories
                                                                                                Consumed</label>
                                                                                            <input type="number"
                                                                                                name="caloriesConsumed"
                                                                                                class="form-control"
                                                                                                required>
                                                                                        </div>
                                                                                        <div class="form-group"><label
                                                                                                class="form-label">Date</label>
                                                                                            <input type="date"
                                                                                                name="logDate"
                                                                                                class="form-control"
                                                                                                required>
                                                                                        </div>
                                                                                        <div class="modal-footer">
                                                                                            <button type="button"
                                                                                                class="btn-cancel"
                                                                                                onclick="closeModal('addNutModal')">Cancel</button>
                                                                                            <button type="submit"
                                                                                                class="btn-save">Save
                                                                                                Log</button>
                                                                                        </div>
                                                                                    </form>
                                                                                </div>
                                                                            </div>

                                                                            <!-- Edit Nutrition Modal -->
                                                                            <div class="modal-overlay"
                                                                                id="editNutModal">
                                                                                <div class="modal-box">
                                                                                    <h5><i
                                                                                            class="bi bi-pencil me-2"></i>Edit
                                                                                        Nutrition Log</h5>
                                                                                    <form action="adminDashboard"
                                                                                        method="POST">
                                                                                        <input type="hidden"
                                                                                            name="action"
                                                                                            value="editNutrition">
                                                                                        <input type="hidden"
                                                                                            name="redirectView"
                                                                                            value="nutrition">
                                                                                        <input type="hidden"
                                                                                            name="logId" id="en_id">
                                                                                        <div class="form-group"><label
                                                                                                class="form-label">Food
                                                                                                Item</label>
                                                                                            <input type="text"
                                                                                                name="foodItem"
                                                                                                id="en_food"
                                                                                                class="form-control"
                                                                                                required>
                                                                                        </div>
                                                                                        <div class="form-group"><label
                                                                                                class="form-label">Calories
                                                                                                Consumed</label>
                                                                                            <input type="number"
                                                                                                name="caloriesConsumed"
                                                                                                id="en_cal"
                                                                                                class="form-control"
                                                                                                required>
                                                                                        </div>
                                                                                        <div class="form-group"><label
                                                                                                class="form-label">Date</label>
                                                                                            <input type="date"
                                                                                                name="logDate"
                                                                                                id="en_date"
                                                                                                class="form-control"
                                                                                                required>
                                                                                        </div>
                                                                                        <div class="modal-footer">
                                                                                            <button type="button"
                                                                                                class="btn-cancel"
                                                                                                onclick="closeModal('editNutModal')">Cancel</button>
                                                                                            <button type="submit"
                                                                                                class="btn-save">Update
                                                                                                Log</button>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </form>
                                                                            <% } else if ("settings".equals(view)) { %>
                                                                                <div class="row">
                                                                                    <div class="col-md-4">
                                                                                        <div class="card shadow-sm border-0 mb-4"
                                                                                            style="border-radius:15px;">
                                                                                            <div
                                                                                                class="card-body text-center p-4">
                                                                                                <div class="avatar mb-3"
                                                                                                    style="width:80px;height:80px;font-size:2rem;margin:0 auto;">
                                                                                                    <%= (adminUser.getFullName()
                                                                                                        !=null &&
                                                                                                        !adminUser.getFullName().isEmpty())
                                                                                                        ?
                                                                                                        adminUser.getFullName().substring(0,1).toUpperCase()
                                                                                                        :
                                                                                                        adminUser.getUsername().substring(0,1).toUpperCase()
                                                                                                        %>
                                                                                                </div>
                                                                                                <h5
                                                                                                    class="fw-bold mb-1">
                                                                                                    <%= adminUser.getFullName()
                                                                                                        %>
                                                                                                </h5>
                                                                                                <p
                                                                                                    class="text-muted small mb-3">
                                                                                                    @<%= adminUser.getUsername()
                                                                                                        %> &bull; System
                                                                                                        Admin</p>
                                                                                                <div class="d-grid">
                                                                                                    <button
                                                                                                        class="btn btn-outline-primary btn-sm"
                                                                                                        style="border-radius:10px;">Update
                                                                                                        Avatar</button>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>

                                                                                        <div class="list-group shadow-sm border-0"
                                                                                            style="border-radius:15px;overflow:hidden;">
                                                                                            <a href="#account"
                                                                                                class="list-group-item list-group-item-action active border-0 py-3"
                                                                                                data-bs-toggle="list">
                                                                                                <i
                                                                                                    class="bi bi-person-circle me-2"></i>
                                                                                                Account Settings
                                                                                            </a>
                                                                                            <a href="#system"
                                                                                                class="list-group-item list-group-item-action border-0 py-3"
                                                                                                data-bs-toggle="list">
                                                                                                <i
                                                                                                    class="bi bi-cpu me-2"></i>
                                                                                                System Info
                                                                                            </a>
                                                                                            <a href="#appearance"
                                                                                                class="list-group-item list-group-item-action border-0 py-3"
                                                                                                data-bs-toggle="list">
                                                                                                <i
                                                                                                    class="bi bi-palette me-2"></i>
                                                                                                Appearance
                                                                                            </a>
                                                                                            <a href="#security"
                                                                                                class="list-group-item list-group-item-action border-0 py-3"
                                                                                                data-bs-toggle="list">
                                                                                                <i
                                                                                                    class="bi bi-shield-lock me-2"></i>
                                                                                                Security
                                                                                            </a>
                                                                                        </div>
                                                                                    </div>

                                                                                    <div class="col-md-8">
                                                                                        <div class="tab-content"
                                                                                            id="nav-tabContent">
                                                                                            <!-- Account Settings -->
                                                                                            <div class="tab-pane fade show active"
                                                                                                id="account"
                                                                                                role="tabpanel">
                                                                                                <div class="card shadow-sm border-0 px-3 py-2"
                                                                                                    style="border-radius:15px;">
                                                                                                    <div
                                                                                                        class="card-body">
                                                                                                        <h5
                                                                                                            class="fw-bold mb-4">
                                                                                                            Account
                                                                                                            Details</h5>
                                                                                                        <form
                                                                                                            action="adminDashboard"
                                                                                                            method="POST">
                                                                                                            <input
                                                                                                                type="hidden"
                                                                                                                name="action"
                                                                                                                value="updateProfile">
                                                                                                            <input
                                                                                                                type="hidden"
                                                                                                                name="redirectView"
                                                                                                                value="settings">
                                                                                                            <div
                                                                                                                class="row mb-3">
                                                                                                                <div
                                                                                                                    class="col-md-6">
                                                                                                                    <label
                                                                                                                        class="form-group mb-2"><span
                                                                                                                            class="form-label">Full
                                                                                                                            Name</span></label>
                                                                                                                    <input
                                                                                                                        type="text"
                                                                                                                        name="fullName"
                                                                                                                        class="form-control"
                                                                                                                        value="<%= adminUser.getFullName() %>"
                                                                                                                        required
                                                                                                                        style="border-radius:10px;">
                                                                                                                </div>
                                                                                                                <div
                                                                                                                    class="col-md-6">
                                                                                                                    <label
                                                                                                                        class="form-group mb-2"><span
                                                                                                                            class="form-label">Username</span></label>
                                                                                                                    <input
                                                                                                                        type="text"
                                                                                                                        name="username"
                                                                                                                        class="form-control"
                                                                                                                        value="<%= adminUser.getUsername() %>"
                                                                                                                        readonly
                                                                                                                        style="background:#f8fafc;border-radius:10px;">
                                                                                                                </div>
                                                                                                            </div>
                                                                                                            <div
                                                                                                                class="mb-3">
                                                                                                                <label
                                                                                                                    class="form-group mb-2"><span
                                                                                                                        class="form-label">Email
                                                                                                                        Address</span></label>
                                                                                                                <input
                                                                                                                    type="email"
                                                                                                                    name="email"
                                                                                                                    class="form-control"
                                                                                                                    value="<%= adminUser.getEmail() %>"
                                                                                                                    required
                                                                                                                    style="border-radius:10px;">
                                                                                                            </div>
                                                                                                            <hr
                                                                                                                class="my-4">
                                                                                                            <div
                                                                                                                class="d-flex justify-content-end gap-2">
                                                                                                                <button
                                                                                                                    type="reset"
                                                                                                                    class="btn btn-light"
                                                                                                                    style="border-radius:10px;">Reset</button>
                                                                                                                <button
                                                                                                                    type="submit"
                                                                                                                    class="btn btn-primary"
                                                                                                                    style="border-radius:10px;padding:8px 25px;">Save
                                                                                                                    Changes</button>
                                                                                                            </div>
                                                                                                        </form>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>

                                                                                            <!-- System Info -->
                                                                                            <div class="tab-pane fade"
                                                                                                id="system"
                                                                                                role="tabpanel">
                                                                                                <div class="card shadow-sm border-0 px-3 py-2"
                                                                                                    style="border-radius:15px;">
                                                                                                    <div
                                                                                                        class="card-body">
                                                                                                        <h5
                                                                                                            class="fw-bold mb-4">
                                                                                                            System
                                                                                                            Information
                                                                                                        </h5>
                                                                                                        <div
                                                                                                            class="table-responsive">
                                                                                                            <table
                                                                                                                class="table border-0">
                                                                                                                <tbody>
                                                                                                                    <tr>
                                                                                                                        <td
                                                                                                                            class="text-muted border-0 py-3">
                                                                                                                            Application
                                                                                                                            Version
                                                                                                                        </td>
                                                                                                                        <td
                                                                                                                            class="fw-bold border-0 py-3 text-end">
                                                                                                                            v1.2.5-beta
                                                                                                                        </td>
                                                                                                                    </tr>
                                                                                                                    <tr>
                                                                                                                        <td
                                                                                                                            class="text-muted border-0 py-3">
                                                                                                                            Server
                                                                                                                            Info
                                                                                                                        </td>
                                                                                                                        <td
                                                                                                                            class="border-0 text-muted py-3 text-end small">
                                                                                                                            <%= config.getServletContext().getServerInfo()
                                                                                                                                %>
                                                                                                                        </td>
                                                                                                                    </tr>
                                                                                                                    <tr>
                                                                                                                        <td
                                                                                                                            class="text-muted border-0 py-3">
                                                                                                                            DB
                                                                                                                            Engine
                                                                                                                        </td>
                                                                                                                        <td
                                                                                                                            class="border-0 py-3 text-end">
                                                                                                                            <span
                                                                                                                                class="badge bg-primary-subtle text-primary border border-primary-subtle"
                                                                                                                                style="border-radius:10px;padding:5px 12px;">MariaDB
                                                                                                                                10.4</span>
                                                                                                                        </td>
                                                                                                                    </tr>
                                                                                                                    <tr>
                                                                                                                        <td
                                                                                                                            class="text-muted border-0 py-3">
                                                                                                                            System
                                                                                                                            Health
                                                                                                                        </td>
                                                                                                                        <td
                                                                                                                            class="border-0 py-3 text-end text-success fw-bold">
                                                                                                                            <i
                                                                                                                                class="bi bi-check-circle-fill me-1"></i>
                                                                                                                            All
                                                                                                                            systems
                                                                                                                            operational
                                                                                                                        </td>
                                                                                                                    </tr>
                                                                                                                </tbody>
                                                                                                            </table>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>

                                                                                            <!-- Appearance -->
                                                                                            <div class="tab-pane fade"
                                                                                                id="appearance"
                                                                                                role="tabpanel">
                                                                                                <div class="card shadow-sm border-0 px-3 py-2"
                                                                                                    style="border-radius:15px;">
                                                                                                    <div
                                                                                                        class="card-body">
                                                                                                        <h5
                                                                                                            class="fw-bold mb-4">
                                                                                                            Appearance
                                                                                                            Settings
                                                                                                        </h5>
                                                                                                        <div
                                                                                                            class="mb-4">
                                                                                                            <label
                                                                                                                class="form-label d-block mb-3">Theme
                                                                                                                Mode</label>
                                                                                                            <div
                                                                                                                class="row g-3">
                                                                                                                <div
                                                                                                                    class="col-4">
                                                                                                                    <div class="p-3 text-center border rounded-3 position-relative"
                                                                                                                        style="cursor:pointer;background:#fff;">
                                                                                                                        <i
                                                                                                                            class="bi bi-sun fs-2 d-block mb-2 text-warning"></i>
                                                                                                                        <span
                                                                                                                            class="small fw-semibold">Light</span>
                                                                                                                        <div
                                                                                                                            class="position-absolute top-0 end-0 p-2">
                                                                                                                            <i
                                                                                                                                class="bi bi-check-circle-fill text-primary"></i>
                                                                                                                        </div>
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                                <div
                                                                                                                    class="col-4">
                                                                                                                    <div class="p-3 text-center border rounded-3"
                                                                                                                        style="cursor:pointer;background:#1e293b;color:#fff;">
                                                                                                                        <i
                                                                                                                            class="bi bi-moon-stars fs-2 d-block mb-2"></i>
                                                                                                                        <span
                                                                                                                            class="small fw-semibold">Dark</span>
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                                <div
                                                                                                                    class="col-4">
                                                                                                                    <div class="p-3 text-center border rounded-3"
                                                                                                                        style="cursor:pointer;background:linear-gradient(90deg, #fff 50%, #1e293b 50%);">
                                                                                                                        <i
                                                                                                                            class="bi bi-circle-half fs-2 d-block mb-2"></i>
                                                                                                                        <span
                                                                                                                            class="small fw-semibold">Auto</span>
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                        <div>
                                                                                                            <label
                                                                                                                class="form-label d-block mb-3">Accent
                                                                                                                Color</label>
                                                                                                            <div
                                                                                                                class="d-flex gap-3">
                                                                                                                <div
                                                                                                                    style="width:36px;height:36px;background:#1e3c72;border-radius:10px;cursor:pointer;border:3px solid #fff;box-shadow:0 0 0 2px #1e3c72;">
                                                                                                                </div>
                                                                                                                <div
                                                                                                                    style="width:36px;height:36px;background:#6366f1;border-radius:10px;cursor:pointer;">
                                                                                                                </div>
                                                                                                                <div
                                                                                                                    style="width:36px;height:36px;background:#10b981;border-radius:10px;cursor:pointer;">
                                                                                                                </div>
                                                                                                                <div
                                                                                                                    style="width:36px;height:36px;background:#f59e0b;border-radius:10px;cursor:pointer;">
                                                                                                                </div>
                                                                                                                <div
                                                                                                                    style="width:36px;height:36px;background:#ef4444;border-radius:10px;cursor:pointer;">
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>

                                                                                            <!-- Security -->
                                                                                            <div class="tab-pane fade"
                                                                                                id="security"
                                                                                                role="tabpanel">
                                                                                                <div class="card shadow-sm border-0 px-3 py-2"
                                                                                                    style="border-radius:15px;">
                                                                                                    <div
                                                                                                        class="card-body">
                                                                                                        <h5
                                                                                                            class="fw-bold mb-4">
                                                                                                            Security
                                                                                                            Settings
                                                                                                        </h5>
                                                                                                        <form
                                                                                                            action="adminDashboard"
                                                                                                            method="POST">
                                                                                                            <input
                                                                                                                type="hidden"
                                                                                                                name="action"
                                                                                                                value="changePassword">
                                                                                                            <input
                                                                                                                type="hidden"
                                                                                                                name="redirectView"
                                                                                                                value="settings">
                                                                                                            <div
                                                                                                                class="mb-3">
                                                                                                                <label
                                                                                                                    class="form-group mb-2"><span
                                                                                                                        class="form-label">Current
                                                                                                                        Password</span></label>
                                                                                                                <input
                                                                                                                    type="password"
                                                                                                                    name="currentPassword"
                                                                                                                    class="form-control"
                                                                                                                    required
                                                                                                                    style="border-radius:10px;">
                                                                                                            </div>
                                                                                                            <div
                                                                                                                class="mb-3">
                                                                                                                <label
                                                                                                                    class="form-group mb-2"><span
                                                                                                                        class="form-label">New
                                                                                                                        Password</span></label>
                                                                                                                <input
                                                                                                                    type="password"
                                                                                                                    name="newPassword"
                                                                                                                    class="form-control"
                                                                                                                    required
                                                                                                                    style="border-radius:10px;">
                                                                                                            </div>
                                                                                                            <div
                                                                                                                class="mb-3">
                                                                                                                <label
                                                                                                                    class="form-group mb-2"><span
                                                                                                                        class="form-label">Confirm
                                                                                                                        New
                                                                                                                        Password</span></label>
                                                                                                                <input
                                                                                                                    type="password"
                                                                                                                    name="confirmPassword"
                                                                                                                    class="form-control"
                                                                                                                    required
                                                                                                                    style="border-radius:10px;">
                                                                                                            </div>
                                                                                                            <div
                                                                                                                class="d-grid mt-4">
                                                                                                                <button
                                                                                                                    type="submit"
                                                                                                                    class="btn btn-danger"
                                                                                                                    style="border-radius:10px;padding:12px;font-weight:600;">Update
                                                                                                                    Password</button>
                                                                                                            </div>
                                                                                                        </form>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <% } %>

                                                    </div><!-- content -->
                                                </div><!-- main -->

                                                <script>
                                                    /* ── Modal helpers ── */
                                                    function openModal(id) { document.getElementById(id).classList.add('open'); }
                                                    function closeModal(id) { document.getElementById(id).classList.remove('open'); }
                                                    // close on backdrop click
                                                    document.querySelectorAll('.modal-overlay').forEach(o => {
                                                        o.addEventListener('click', e => { if (e.target === o) o.classList.remove('open'); });
                                                    });

                                                    /* ── Search filter ── */
                                                    function filterTbl(inputId, tableId) {
                                                        const q = document.getElementById(inputId).value.toLowerCase();
                                                        document.querySelectorAll('#' + tableId + ' tbody tr').forEach(tr => {
                                                            tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
                                                        });
                                                    }

                                                    /* ── Edit prefill: Users ── */
                                                    function openEditUser(id, fn, un, em, role, age, weight, height) {
                                                        document.getElementById('eu_id').value = id;
                                                        document.getElementById('eu_fn').value = fn;
                                                        document.getElementById('eu_un').value = un;
                                                        document.getElementById('eu_em').value = em;
                                                        document.getElementById('eu_role').value = role;
                                                        document.getElementById('eu_age').value = age;
                                                        document.getElementById('eu_weight').value = weight;
                                                        document.getElementById('eu_height').value = height;
                                                        openModal('editUserModal');
                                                    }

                                                    /* ── Edit prefill: Goals ── */
                                                    function openEditGoal(id, title, desc, target, startDate, deadline, status) {
                                                        document.getElementById('eg_id').value = id;
                                                        document.getElementById('eg_title').value = title;
                                                        document.getElementById('eg_desc').value = desc;
                                                        document.getElementById('eg_target').value = target;
                                                        document.getElementById('eg_startDate').value = startDate;
                                                        document.getElementById('eg_deadline').value = deadline;
                                                        document.getElementById('eg_status').value = status;
                                                        openModal('editGoalModal');
                                                    }

                                                    /* ── Edit prefill: Activities ── */
                                                    function openEditAct(id, type, dur, cal, date) {
                                                        document.getElementById('ea_id').value = id;
                                                        document.getElementById('ea_type').value = type;
                                                        document.getElementById('ea_dur').value = dur;
                                                        document.getElementById('ea_cal').value = cal;
                                                        document.getElementById('ea_date').value = date;
                                                        openModal('editActModal');
                                                    }

                                                    /* ── Edit prefill: Nutrition ── */
                                                    function openEditNut(id, food, cal, date) {
                                                        document.getElementById('en_id').value = id;
                                                        document.getElementById('en_food').value = food;
                                                        document.getElementById('en_cal').value = cal;
                                                        document.getElementById('en_date').value = date;
                                                        openModal('editNutModal');
                                                    }
                                                </script>
                                                <script
                                                    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
                                            </body>

                                            </html>
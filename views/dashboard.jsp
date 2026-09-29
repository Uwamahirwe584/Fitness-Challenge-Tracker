<%@ page language="java" contentType="text/html; charset=UTF-8" pageEncoding="UTF-8"
    import="java.util.List,com.fitness.model.*" %>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Dashboard - Fitness Challenge Tracker</title>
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
                transition: transform 0.2s;
            }

            .card:hover {
                transform: translateY(-3px);
            }

            .stat-card {
                background: linear-gradient(45deg, var(--primary-dark), #2a5298);
                color: white;
            }

            .btn-action {
                border-radius: 10px;
                padding: 8px 16px;
                font-weight: 500;
            }

            .table {
                background: white;
                border-radius: 15px;
                overflow: hidden;
            }

            .badge-pending {
                background-color: #ffc107;
                color: #000;
            }

            .badge-in_progress {
                background-color: #0dcaf0;
                color: #fff;
            }

            .badge-completed {
                background-color: #198754;
                color: #fff;
            }
        </style>
    </head>

    <body>
        <% List<Goal> goals = (List<Goal>)request.getAttribute("goals");
           List<Activity> activities = (List<Activity>)request.getAttribute("activities");
           List<Nutrition> nutritionList = (List<Nutrition>)request.getAttribute("nutritionList");
           int activitiesToday = 0;
           int totalCaloriesBurned = 0;
                        java.sql.Date today = new java.sql.Date(System.currentTimeMillis());
                        String todayStr = today.toString();

                        if (activities != null) {
                        for (Activity a : activities) {
                        totalCaloriesBurned += a.getCaloriesBurned();
                        if (a.getActivityDate() != null && a.getActivityDate().toString().equals(todayStr)) {
                        activitiesToday++;
                        }
                        }
                        }
                        %>
                        <div class="container-fluid">
                            <div class="row">
                                <!-- Sidebar -->
                                <div class="col-md-2 sidebar d-none d-md-block">
                                    <div class="text-center mb-4">
                                        <h3>💪 Fitness</h3>
                                    </div>
                                    <%@ include file="sidebar.jspf" %>
                                </div>

                                <!-- Main Content -->
                                <div class="col-md-10 main-content">
                                    <div class="d-flex justify-content-between align-items-center mb-4">
                                        <h2>Welcome, ${user.fullName}!</h2>
                                        <div class="btn-group">
                                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addGoalModal">
                                                <i class="bi bi-plus-circle me-1"></i> Add Goal
                                            </button>
                                            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addActivityModal">
                                                <i class="bi bi-activity me-1"></i> Log Activity
                                            </button>
                                            <button class="btn btn-warning text-dark" data-bs-toggle="modal" data-bs-target="#addNutritionModal">
                                                <i class="bi bi-egg-fried me-1"></i> Log Nutrition
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Stats Overview -->
                                    <div class="row mb-4" id="stats">
                                        <div class="col-md-4">
                                            <div class="card stat-card p-4">
                                                <h5>Active Goals</h5>
                                                <h2 class="display-6">
                                                    <%= (goals !=null) ? (int)goals.stream().filter(g ->
                                                        !"COMPLETED".equals(g.getStatus())).count() : 0 %>
                                                </h2>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="card p-4">
                                                <h5>Activities Today</h5>
                                                <h2 class="display-6 text-primary">
                                                    <%= activitiesToday %>
                                                </h2>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="card p-4">
                                                <h5>Calories Burned</h5>
                                                <h2 class="display-6 text-success">
                                                    <%= java.text.NumberFormat.getIntegerInstance().format(totalCaloriesBurned)
                                                        %>
                                                </h2>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Goals Section -->
                                    <div class="card p-4 mb-4" id="goals">
                                        <h5 class="mb-3">My Fitness Goals</h5>
                                        <table class="table table-hover mt-2">
                                                <thead>
                                                    <tr>
                                                        <th>Goal</th>
                                                        <th>Target</th>
                                                         <th>Progress</th>
                                                         <th>Start Date</th>
                                                         <th>Deadline</th>
                                                        <th>Status</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                            <tbody>
                                                <% if (goals !=null && !goals.isEmpty()) { for(Goal g : goals) { %>
                                                    <tr>
                                                        <td><strong>
                                                                <%= g.getTitle() %>
                                                            </strong></td>
                                                         <td>
                                                             <%= g.getTargetValue() %>
                                                         </td>
                                                         <td style="width: 200px;">
                                                             <% 
                                                                double pct = (g.getTargetValue() > 0) ? (g.getCurrentValue() / g.getTargetValue() * 100) : 0;
                                                                if (pct > 100) pct = 100;
                                                             %>
                                                             <div class="progress" style="height: 10px;">
                                                                 <div class="progress-bar bg-info" role="progressbar" 
                                                                      style="width: <%= pct %>%" aria-valuenow="<%= pct %>" 
                                                                      aria-valuemin="0" aria-valuemax="100"></div>
                                                             </div>
                                                             <small><%= String.format("%.0f", pct) %>% (<%= g.getCurrentValue() %>/<%= g.getTargetValue() %>)</small>
                                                         </td>
                                                          <td>
                                                              <%= g.getStartDate() %>
                                                          </td>
                                                          <td>
                                                              <%= g.getDeadline() %>
                                                          </td>
                                                        <td><span
                                                                class="badge badge-<%= g.getStatus().toLowerCase() %>">
                                                                <%= g.getStatus().replace("_", " " ) %>
                                                            </span></td>
                                                        <td>
                                                            <form action="goal" method="POST" style="display:inline;">
                                                                <input type="hidden" name="action" value="updateStatus">
                                                                <input type="hidden" name="goalId"
                                                                    value="<%= g.getGoalId() %>">
                                                                <select name="status"
                                                                    class="form-select form-select-sm d-inline-block w-auto"
                                                                    onchange="this.form.submit()">
                                                                    <option value="PENDING" <%="PENDING"
                                                                        .equals(g.getStatus()) ? "selected" : "" %>
                                                                        >Pending</option>
                                                                    <option value="IN_PROGRESS" <%="IN_PROGRESS"
                                                                        .equals(g.getStatus()) ? "selected" : "" %>>In
                                                                        Progress</option>
                                                                    <option value="COMPLETED" <%="COMPLETED"
                                                                        .equals(g.getStatus()) ? "selected" : "" %>
                                                                        >Completed</option>
                                                                </select>
                                                            </form>

                                                        </td>
                                                    </tr>
                                                    <% } } else { %>
                                                        <tr>
                                                            <td colspan="5" class="text-center text-muted">No goals
                                                                found. Start by
                                                                adding one!</td>
                                                        </tr>
                                                        <% } %>
                                            </tbody>
                                        </table>
                                    </div>                                    <div class="row" id="activities">
                                        <div class="col-md-6">
                                            <div class="card p-4">
                                                <h5 class="mb-3">Recent Activities</h5>
                                                <ul class="list-group list-group-flush">
                                                    <% if(activities !=null && !activities.isEmpty()) { for(Activity a :
                                                        activities) { %>
                                                        <li
                                                            class="list-group-item d-flex justify-content-between align-items-center py-3">
                                                            <div>
                                                                <span class="fw-bold">
                                                                    <%= a.getActivityType() %>
                                                                </span><br>
                                                                <small class="text-muted">
                                                                    <%= a.getActivityDate() %> | <%=
                                                                            a.getDurationMinutes() %> mins
                                                                </small>
                                                            </div>
                                                            <div class="text-end">
                                                                <span class="text-success fw-bold">-<%=
                                                                        a.getCaloriesBurned() %>
                                                                        kcal</span>
                                                            </div>
                                                        </li>
                                                        <% } } else { %>
                                                            <li class="list-group-item text-center py-4 text-muted">No activities logged yet.</li>
                                                        <% } %>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="card p-4">
                                                <h5 class="mb-3">Recent Nutrition</h5>
                                                <ul class="list-group list-group-flush">
                                                    <% if(nutritionList !=null && !nutritionList.isEmpty()) { for(Nutrition n :
                                                        nutritionList) { %>
                                                        <li
                                                            class="list-group-item d-flex justify-content-between align-items-center py-3">
                                                            <div>
                                                                <span class="fw-bold">
                                                                    <%= n.getFoodItem() %>
                                                                </span><br>
                                                                <small class="text-muted">
                                                                    <%= n.getLogDate() %>
                                                                </small>
                                                            </div>
                                                            <div class="text-end">
                                                                <span class="text-warning fw-bold">+<%=
                                                                        n.getCaloriesConsumed() %>
                                                                        kcal</span>
                                                            </div>
                                                        </li>
                                                        <% } } else { %>
                                                            <li class="list-group-item text-center py-4 text-muted">No nutrition logged yet.</li>
                                                        <% } %>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Modals -->
                        <!-- Add Goal Modal -->
                        <div class="modal fade" id="addGoalModal" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="goal" method="POST">
                                        <input type="hidden" name="action" value="add">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Set New Fitness Goal</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label">Goal Title</label>
                                                <input type="text" name="title" class="form-control"
                                                    placeholder="e.g. Lose 5kg" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Description</label>
                                                <textarea name="description" class="form-control"></textarea>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Target Value</label>
                                                <input type="number" step="0.1" name="target" class="form-control"
                                                    required>
                                            </div>
                                             <div class="mb-3">
                                                 <label class="form-label">Start Date</label>
                                                 <input type="date" name="startDate" class="form-control" 
                                                     value="<%= new java.sql.Date(System.currentTimeMillis()) %>" required>
                                             </div>
                                             <div class="mb-3">
                                                 <label class="form-label">Deadline</label>
                                                 <input type="date" name="deadline" class="form-control" required>
                                             </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-primary">Save Goal</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Add Activity Modal -->
                        <div class="modal fade" id="addActivityModal" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="activity" method="POST">
                                        <input type="hidden" name="action" value="add">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Log Activity</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label">Activity Type</label>
                                                <select name="type" class="form-select">
                                                    <option value="Running">Running</option>
                                                    <option value="Walking">Walking</option>
                                                    <option value="Cycling">Cycling</option>
                                                    <option value="Swimming">Swimming</option>
                                                    <option value="Gym/Weights">Gym/Weights</option>
                                                    <option value="Yoga">Yoga</option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Duration (Minutes)</label>
                                                <input type="number" name="duration" class="form-control" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Calories Burned</label>
                                                <input type="number" name="calories" class="form-control" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Date</label>
                                                <input type="date" name="date" class="form-control"
                                                    value="<%= new java.sql.Date(System.currentTimeMillis()) %>"
                                                    required>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-success">Log Activity</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Add Nutrition Modal -->
                        <div class="modal fade" id="addNutritionModal" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="nutrition" method="POST">
                                        <input type="hidden" name="action" value="add">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Log Nutrition</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label">Food/Meal Item</label>
                                                <input type="text" name="food" class="form-control" placeholder="e.g. Chicken Salad" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Calories Consumed</label>
                                                <input type="number" name="calories" class="form-control" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Date</label>
                                                <input type="date" name="date" class="form-control"
                                                    value="<%= new java.sql.Date(System.currentTimeMillis()) %>"
                                                    required>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-warning text-dark">Log Nutrition</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <script
                            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
                        <script>
                            window.onload = function() {
                                const urlParams = new URLSearchParams(window.location.search);
                                const action = urlParams.get('action');
                                if (action === 'addGoal') {
                                    const modal = new bootstrap.Modal(document.getElementById('addGoalModal'));
                                    modal.show();
                                } else if (action === 'logActivity') {
                                    const modal = new bootstrap.Modal(document.getElementById('addActivityModal'));
                                    modal.show();
                                } else if (action === 'logNutrition') {
                                    const modal = new bootstrap.Modal(document.getElementById('addNutritionModal'));
                                    modal.show();
                                }
                            };
                        </script>
    </body>

    </html>
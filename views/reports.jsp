<%@ page language="java" contentType="text/html; charset=UTF-8" pageEncoding="UTF-8"
    import="java.util.*,java.util.stream.*,com.fitness.model.*" %>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activity Reports - Fitness Challenge Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary-dark: #1e3c72;
            --secondary: #2a5298;
            --accent: #00d2ff;
        }
        body { background-color: #f0f2f5; font-family: 'Inter', sans-serif; overflow-x: hidden; }
        .sidebar { background: var(--primary-dark); min-height: 100vh; color: white; padding-top: 20px; position: fixed; width: 220px; }
        .sidebar .nav-link { color: rgba(255, 255, 255, 0.7); border-radius: 8px; margin: 5px 15px; }
        .sidebar .nav-link.active { background: rgba(255, 255, 255, 0.1); color: white; border-left: 4px solid var(--accent); }
        .main-content { margin-left: 220px; padding: 40px; }
        .report-header { background: white; border-radius: 15px; padding: 25px; margin-bottom: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .card { border: none; border-radius: 15px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); overflow: hidden; margin-bottom: 25px; }
        .card-header { background: white; border-bottom: 1px solid #eee; font-weight: bold; color: var(--primary-dark); padding: 15px 20px; }
        .stat-box { border-radius: 12px; padding: 20px; color: white; height: 100%; }
        .stat-blue { background: linear-gradient(135deg, #1e3c72, #2a5298); }
        .stat-green { background: linear-gradient(135deg, #11998e, #38ef7d); }
        .stat-orange { background: linear-gradient(135deg, #f09819, #edde5d); }
        .stat-purple { background: linear-gradient(135deg, #6a11cb, #2575fc); }
        .badge-status { padding: 5px 12px; border-radius: 20px; font-size: 0.75rem; }
        .table { margin-bottom: 0; }
        .progress { height: 8px; border-radius: 10px; }
        @media print { .sidebar, .btn-print { display: none !important; } .main-content { margin-left: 0; padding: 0; } }
    </style>
</head>
<body>
    <%
        User user = (User) session.getAttribute("user");
        List<Activity> activities = (List<Activity>) request.getAttribute("activities");
        List<Goal> goals = (List<Goal>) request.getAttribute("goals");
        if (activities == null) activities = new ArrayList<>();
        if (goals == null) goals = new ArrayList<>();

        List<Nutrition> nutritionList = (List<Nutrition>) request.getAttribute("nutritionList");
        if (nutritionList == null) nutritionList = new ArrayList<>();
        
        int totalConsumed = 0;
        for (Nutrition n : nutritionList) {
            totalConsumed += n.getCaloriesConsumed();
        }

        int totalCalories = 0;
        int totalDuration = 0;
        Map<String, Integer> activityTypeCount = new HashMap<>();
        for (Activity a : activities) {
            totalCalories += a.getCaloriesBurned();
            totalDuration += a.getDurationMinutes();
            if (a.getActivityType() != null) {
                activityTypeCount.put(a.getActivityType(), activityTypeCount.getOrDefault(a.getActivityType(), 0) + 1);
            }
        }

        double totalProgress = 0;
        for (Goal g : goals) {
            double pct = (g.getTargetValue() > 0) ? (g.getCurrentValue() / g.getTargetValue() * 100) : 0;
            if (pct > 100) pct = 100;
            totalProgress += pct;
        }
        double goalProgressPct = goals.isEmpty() ? 0 : totalProgress / goals.size();
    %>

    <div class="sidebar d-none d-md-block">
        <div class="text-center mb-4"><h3>💪 Fitness</h3></div>
        <%@ include file="sidebar.jspf" %>
    </div>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">Activity Reports</h2>
            <button onclick="window.print()" class="btn btn-dark btn-print">
                <i class="bi bi-printer me-2"></i> Print Report
            </button>
        </div>

        <!-- 1. User Information -->
        <div class="report-header d-flex align-items-center">
            <div class="rounded-circle bg-light p-3 me-4">
                <i class="bi bi-person h1 text-primary mb-0"></i>
            </div>
            <div>
                <h4 class="mb-1">${user.fullName}</h4>
                <p class="text-muted mb-0">
                    <i class="bi bi-envelope me-2"></i>${user.email} | 
                    <i class="bi bi-calendar-event me-2"></i>Joined: <%= user.getCreatedAt() != null ? new java.text.SimpleDateFormat("MMM yyyy").format(user.getCreatedAt()) : "N/A" %>
                </p>
                <div class="mt-2">
                    <span class="badge bg-light text-dark border me-2">Age: ${user.age > 0 ? user.age : 'N/A'}</span>
                    <span class="badge bg-light text-dark border me-2">Weight: ${user.weight > 0 ? user.weight : 'N/A'}${user.weight > 0 ? ' kg' : ''}</span>
                    <span class="badge bg-light text-dark border">Height: ${user.height > 0 ? user.height : 'N/A'}${user.height > 0 ? ' cm' : ''}</span>
                </div>
            </div>
        </div>

        <!-- Summary Stats -->
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="stat-box stat-blue shadow-sm">
                    <small class="opacity-75">Calories Burned</small>
                    <h2 class="mb-0 fw-bold"><%= totalCalories %> kcal</h2>
                    <i class="bi bi-fire h1 opacity-25 float-end"></i>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-box stat-orange shadow-sm">
                    <small class="opacity-75">Calories Consumed</small>
                    <h2 class="mb-0 fw-bold"><%= totalConsumed %> kcal</h2>
                    <i class="bi bi-egg-fried h1 opacity-25 float-end"></i>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-box stat-green shadow-sm">
                    <small class="opacity-75">Workouts</small>
                    <h2 class="mb-0 fw-bold"><%= activities.size() %> sessions</h2>
                    <i class="bi bi-activity h1 opacity-25 float-end"></i>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-box stat-purple shadow-sm">
                    <small class="opacity-75">Net Balance</small>
                    <h2 class="mb-0 fw-bold"><%= totalConsumed - totalCalories %> kcal</h2>
                    <i class="bi bi-calculator h1 opacity-25 float-end"></i>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- 2. Charts Section -->
            <div class="col-md-8">
                <div class="card p-4">
                    <div class="card-header bg-transparent border-0 px-0 pt-0">
                        <h5 class="mb-0">Calorie Tracker (Burned vs Consumed)</h5>
                    </div>
                    <div style="height: 350px;">
                        <canvas id="balanceChart"></canvas>
                    </div>
                </div>
                
                <!-- 3. Goal Progress -->
                <div class="card">
                    <div class="card-header">Goal Progress Details</div>
                    <div class="card-body p-0">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Goal</th>
                                    <th>Start Date</th>
                                    <th>Deadline</th>
                                    <th>Target</th>
                                    <th>Progress</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <% if(goals.isEmpty()) { %>
                                    <tr><td colspan="6" class="text-center py-4 text-muted">No goals found.</td></tr>
                                <% } else { for(Goal g : goals) { 
                                    double pct = (g.getTargetValue() > 0) ? (g.getCurrentValue() / g.getTargetValue() * 100) : 0;
                                    if(pct > 100) pct = 100;
                                %>
                                    <tr>
                                        <td><strong><%= g.getTitle() %></strong></td>
                                        <td class="text-muted"><%= g.getStartDate() %></td>
                                        <td class="text-muted"><%= g.getDeadline() %></td>
                                        <td><%= g.getTargetValue() %></td>
                                        <td style="width: 200px;">
                                            <div class="d-flex align-items-center">
                                                <div class="progress flex-grow-1 me-2">
                                                    <div class="progress-bar bg-success" style="width: <%= pct %>%"></div>
                                                </div>
                                                <small><%= (int)pct %>%</small>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge badge-status <%= "COMPLETED".equalsIgnoreCase(g.getStatus()) ? "bg-success" : "bg-warning text-dark" %>">
                                                <%= g.getStatus() %>
                                            </span>
                                        </td>
                                    </tr>
                                <% } } %>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <!-- 4. Activity Summary (Pie Chart) -->
                <div class="card p-4">
                    <h5 class="mb-3">Workout Distribution</h5>
                    <canvas id="typeChart"></canvas>
                </div>

                <!-- 5. Challenge Performance -->
                <div class="card">
                    <div class="card-header">Challenge Performance</div>
                    <div class="card-body text-center py-4">
                        <div class="display-4 fw-bold text-primary mb-2"><%= (int)goalProgressPct %>%</div>
                        <p class="text-muted px-3">You have completed <%= (int)goalProgressPct %>% of your overall fitness challenges and set goals. Keep pushing!</p>
                        <div class="progress mx-4">
                            <div class="progress-bar progress-bar-striped progress-bar-animated" style="width: <%= goalProgressPct %>%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <%
        // Group data by date for combined chart
        Map<String, Integer> burnedByDate = new TreeMap<>();
        Map<String, Integer> consumedByDate = new TreeMap<>();
        Set<String> allDates = new TreeSet<>();
        
        for(Activity a : activities) {
            if (a.getActivityDate() != null) {
                String d = a.getActivityDate().toString();
                burnedByDate.put(d, burnedByDate.getOrDefault(d, 0) + a.getCaloriesBurned());
                allDates.add(d);
            }
        }
        for(Nutrition n : nutritionList) {
            if (n.getLogDate() != null) {
                String d = n.getLogDate().toString();
                consumedByDate.put(d, consumedByDate.getOrDefault(d, 0) + n.getCaloriesConsumed());
                allDates.add(d);
            }
        }
        
        StringBuilder labels = new StringBuilder();
        StringBuilder burnedData = new StringBuilder();
        StringBuilder consumedData = new StringBuilder();
        
        for(String date : allDates) {
            labels.append("'").append(date).append("',");
            burnedData.append(burnedByDate.getOrDefault(date, 0)).append(",");
            consumedData.append(consumedByDate.getOrDefault(date, 0)).append(",");
        }

        StringBuilder typeLabels = new StringBuilder();
        StringBuilder typeValues = new StringBuilder();
        for(Map.Entry<String, Integer> entry : activityTypeCount.entrySet()) {
            typeLabels.append("'").append(entry.getKey()).append("',");
            typeValues.append(entry.getValue()).append(",");
        }
    %>

    <script>
        const ctxBalance = document.getElementById('balanceChart').getContext('2d');
        new Chart(ctxBalance, {
            type: 'bar',
            data: {
                labels: [<%= labels.toString() %>],
                datasets: [
                    {
                        label: 'Calories Burned',
                        data: [<%= burnedData.toString() %>],
                        backgroundColor: 'rgba(30, 60, 114, 0.7)',
                        borderRadius: 5
                    },
                    {
                        label: 'Calories Consumed',
                        data: [<%= consumedData.toString() %>],
                        backgroundColor: 'rgba(240, 152, 25, 0.7)',
                        borderRadius: 5
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: { 
                    y: { beginAtZero: true, grid: { color: '#f0f0f0' } },
                    x: { grid: { display: false } }
                }
            }
        });

        const ctxType = document.getElementById('typeChart').getContext('2d');
        new Chart(ctxType, {
            type: 'doughnut',
            data: {
                labels: [<%= typeLabels.toString() %>],
                datasets: [{
                    data: [<%= typeValues.toString() %>],
                    backgroundColor: ['#1e3c72', '#11998e', '#f09819', '#6a11cb', '#e74c3c', '#34495e']
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'bottom', labels: { boxWidth: 12, padding: 15 } }
                },
                cutout: '70%'
            }
        });
    </script>
</body>
</html>
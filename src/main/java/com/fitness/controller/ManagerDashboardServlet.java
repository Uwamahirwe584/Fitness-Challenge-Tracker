package com.fitness.controller;

import com.fitness.dao.ActivityDAO;
import com.fitness.dao.GoalDAO;
import com.fitness.dao.NutritionDAO;
import com.fitness.dao.UserDAO;
import com.fitness.model.Activity;
import com.fitness.model.Goal;
import com.fitness.model.Nutrition;
import com.fitness.model.User;
import com.fitness.service.ProgressService;
import jakarta.servlet.ServletException;
import jakarta.servlet.annotation.WebServlet;
import jakarta.servlet.http.HttpServlet;
import jakarta.servlet.http.HttpServletRequest;
import jakarta.servlet.http.HttpServletResponse;
import jakarta.servlet.http.HttpSession;

import java.io.IOException;
import java.sql.Date;
import java.util.List;
import java.util.Map;
import java.util.HashMap;

@WebServlet("/managerDashboard")
public class ManagerDashboardServlet extends HttpServlet {

    private final UserDAO      userDAO      = new UserDAO();
    private final GoalDAO      goalDAO      = new GoalDAO();
    private final ActivityDAO  activityDAO  = new ActivityDAO();
    private final NutritionDAO nutritionDAO = new NutritionDAO();
    private final ProgressService progressService = new ProgressService();

    /* ── Security helper ── */
    private User checkManager(HttpServletRequest req, HttpServletResponse res) throws IOException {
        HttpSession session = req.getSession(false);
        if (session == null || session.getAttribute("user") == null) {
            res.sendRedirect("login"); return null;
        }
        User u = (User) session.getAttribute("user");
        // Managers get full administrative privileges in this dashboard
        if (!"MANAGER".equalsIgnoreCase(u.getRole()) && !"ADMIN".equalsIgnoreCase(u.getRole())) { 
            res.sendRedirect("dashboard"); return null; 
        }
        return u;
    }

    @Override
    protected void doGet(HttpServletRequest request, HttpServletResponse response)
            throws ServletException, IOException {

        User manager = checkManager(request, response);
        if (manager == null) return;

        String view = request.getParameter("view");

        // Always load sidebar counts
        List<User> allUsers = userDAO.getAllUsers();
        int totalUsers      = allUsers.size();
        int adminCount      = (int) allUsers.stream().filter(u -> "ADMIN".equalsIgnoreCase(u.getRole())).count();
        int managerCount    = (int) allUsers.stream().filter(u -> "MANAGER".equalsIgnoreCase(u.getRole())).count();
        int totalGoals      = goalDAO.getTotalGoalCount();
        int totalActivities = activityDAO.getTotalActivityCount();
        int totalNutrition  = nutritionDAO.getTotalNutritionCount();

        request.setAttribute("view",           view == null ? "dashboard" : view);
        request.setAttribute("totalUsers",     totalUsers);
        request.setAttribute("adminCount",     adminCount);
        request.setAttribute("managerCount",   managerCount);
        request.setAttribute("regularUsers",   totalUsers - adminCount - managerCount);
        request.setAttribute("totalGoals",     totalGoals);
        request.setAttribute("totalActivities",totalActivities);
        request.setAttribute("totalNutrition", totalNutrition);

        // Load table-specific data
        if ("users".equals(view)) {
            request.setAttribute("allUsers", allUsers);
        } else if ("goals".equals(view)) {
            request.setAttribute("allGoals",      goalDAO.getAllGoals());
            request.setAttribute("allUsers",      allUsers);
            request.setAttribute("allActivities", activityDAO.getAllActivities());
        } else if ("activities".equals(view)) {
            List<Activity> allActivities = activityDAO.getAllActivities();
            request.setAttribute("allActivities", allActivities);
            request.setAttribute("allUsers",      allUsers);
        } else if ("nutrition".equals(view)) {
            List<Nutrition> allNutrition = nutritionDAO.getAllNutrition();
            request.setAttribute("allNutrition", allNutrition);
            request.setAttribute("allUsers",     allUsers);
        }

        // Build username lookup map
        Map<Integer, String> usernameMap = new HashMap<>();
        for (User u : allUsers) usernameMap.put(u.getUserId(), u.getUsername());
        request.setAttribute("usernameMap", usernameMap);

        request.getRequestDispatcher("/views/managerDashboard.jsp").forward(request, response);
    }

    @Override
    protected void doPost(HttpServletRequest request, HttpServletResponse response)
            throws ServletException, IOException {

        User manager = checkManager(request, response);
        if (manager == null) return;

        String action      = request.getParameter("action");
        String redirectView = request.getParameter("redirectView");
        if (redirectView == null) redirectView = "";

        try {
            boolean isManager = "MANAGER".equalsIgnoreCase(manager.getRole());
            switch (action == null ? "" : action) {

                // ── USERS ──────────────────────────────────────────
                case "addUser": {
                    String role = p(request, "role");
                    if (isManager && "ADMIN".equals(role)) role = "USER"; // Prevent elevation
                    userDAO.adminAddUser(
                        p(request, "username"), p(request, "password"),
                        p(request, "email"),    p(request, "fullName"),
                        role,
                        pi(request, "age"), pd(request, "weight"), pd(request, "height"));
                    break;
                }
                case "editUser": {
                    int targetUid = Integer.parseInt(p(request, "userId"));
                    User targetUser = userDAO.getUserById(targetUid);
                    if (targetUser != null) {
                        // Manager can only edit regular users
                        if (isManager && !"USER".equals(targetUser.getRole())) {
                            // Skip or error
                        } else {
                            String newRole = p(request, "role");
                            if (isManager && "ADMIN".equals(newRole)) newRole = targetUser.getRole();
                            userDAO.adminUpdateUser(
                                targetUid, p(request, "fullName"), p(request, "email"),
                                p(request, "username"), newRole,
                                pi(request, "age"), pd(request, "weight"), pd(request, "height"));
                        }
                    }
                    break;
                }
                case "deleteUser": {
                    int uid = Integer.parseInt(p(request, "id"));
                    User targetUser = userDAO.getUserById(uid);
                    if (targetUser != null && uid != manager.getUserId()) {
                        if (isManager && !"USER".equals(targetUser.getRole())) {
                            // Block
                        } else {
                            userDAO.deleteUser(uid);
                        }
                    }
                    break;
                }

                // ── GOALS ──────────────────────────────────────────
                case "addGoal":
                    int newGoalUserId = Integer.parseInt(p(request, "userId"));
                    if (goalDAO.adminAddGoal(
                        newGoalUserId,
                        p(request, "title"), p(request, "description"),
                        Double.parseDouble(p(request, "targetValue")),
                        Date.valueOf(p(request, "startDate")),
                        Date.valueOf(p(request, "deadline")))) {
                        progressService.recalculateAllGoals(newGoalUserId);
                    }
                    break;
                case "editGoal":
                    int editGoalId = Integer.parseInt(p(request, "goalId"));
                    List<Goal> allGoals = goalDAO.getAllGoals();
                    int targetUserId = 0;
                    for(Goal g : allGoals) if(g.getGoalId() == editGoalId) targetUserId = g.getUserId();

                    if (goalDAO.updateGoal(
                        editGoalId,
                        p(request, "title"), p(request, "description"),
                        Double.parseDouble(p(request, "targetValue")),
                        Date.valueOf(p(request, "startDate")),
                        Date.valueOf(p(request, "deadline")),
                        p(request, "status"))) {
                        if(targetUserId > 0) progressService.recalculateAllGoals(targetUserId);
                    }
                    break;
                case "deleteGoal":
                    goalDAO.deleteGoal(Integer.parseInt(p(request, "id")));
                    break;

                // ── ACTIVITIES ─────────────────────────────────────
                case "addActivity":
                    int actUserId = Integer.parseInt(p(request, "userId"));
                    if (activityDAO.adminAddActivity(
                        actUserId,
                        p(request, "activityType"),
                        Integer.parseInt(p(request, "durationMinutes")),
                        Integer.parseInt(p(request, "caloriesBurned")),
                        Date.valueOf(p(request, "activityDate")))) {
                        progressService.recalculateAllGoals(actUserId);
                    }
                    break;
                case "editActivity":
                    int editActId = Integer.parseInt(p(request, "activityId"));
                    List<Activity> acts = activityDAO.getAllActivities();
                    int originalUserId = 0;
                    for(Activity a : acts) if(a.getActivityId() == editActId) originalUserId = a.getUserId();

                    if (activityDAO.updateActivity(
                        editActId,
                        p(request, "activityType"),
                        Integer.parseInt(p(request, "durationMinutes")),
                        Integer.parseInt(p(request, "caloriesBurned")),
                        Date.valueOf(p(request, "activityDate")))) {
                        if(originalUserId > 0) progressService.recalculateAllGoals(originalUserId);
                    }
                    break;
                case "deleteActivity":
                    int delActId = Integer.parseInt(p(request, "id"));
                    List<Activity> allA = activityDAO.getAllActivities();
                    int delUId = 0;
                    for(Activity a : allA) if(a.getActivityId() == delActId) delUId = a.getUserId();

                    if (!isManager && activityDAO.deleteActivity(delActId)) {
                        if(delUId > 0) progressService.recalculateAllGoals(delUId);
                    }
                    break;

                // ── NUTRITION ──────────────────────────────────────
                case "addNutrition":
                    int nutUserId = Integer.parseInt(p(request, "userId"));
                    if (nutritionDAO.adminAddNutrition(
                        nutUserId,
                        p(request, "foodItem"),
                        Integer.parseInt(p(request, "caloriesConsumed")),
                        Date.valueOf(p(request, "logDate")))) {
                        progressService.recalculateAllGoals(nutUserId);
                    }
                    break;
                case "editNutrition":
                    int editNutId = Integer.parseInt(p(request, "logId"));
                    List<Nutrition> nuts = nutritionDAO.getAllNutrition();
                    int nutOrigUId = 0;
                    for(Nutrition n : nuts) if(n.getLogId() == editNutId) nutOrigUId = n.getUserId();

                    if (nutritionDAO.updateNutrition(
                        editNutId,
                        p(request, "foodItem"),
                        Integer.parseInt(p(request, "caloriesConsumed")),
                        Date.valueOf(p(request, "logDate")))) {
                        if(nutOrigUId > 0) progressService.recalculateAllGoals(nutOrigUId);
                    }
                    break;
                case "deleteNutrition":
                    int delNutId = Integer.parseInt(p(request, "id"));
                    List<Nutrition> allN = nutritionDAO.getAllNutrition();
                    int delNutUId = 0;
                    for(Nutrition n : allN) if(n.getLogId() == delNutId) delNutUId = n.getUserId();

                    if (!isManager && nutritionDAO.deleteNutrition(delNutId)) {
                        if(delNutUId > 0) progressService.recalculateAllGoals(delNutUId);
                    }
                    break;
                case "updateProfile": {
                    int userId = manager.getUserId();
                    User u = userDAO.getUserById(userId);
                    u.setFullName(p(request, "fullName"));
                    u.setEmail(p(request, "email"));
                    if (userDAO.updateUserProfile(u)) {
                        request.getSession().setAttribute("user", u);
                    }
                    break;
                }
                case "changePassword": {
                    String current = p(request, "currentPassword");
                    String newPass = p(request, "newPassword");
                    String confirm = p(request, "confirmPassword");
                    User u = userDAO.loginUser(manager.getUsername(), current);
                    if (u != null && newPass.equals(confirm) && !newPass.isEmpty()) {
                        userDAO.updatePassword(manager.getUserId(), newPass);
                    }
                    break;
                }
            }
        } catch (Exception e) {
            e.printStackTrace();
        }

        String loc = "managerDashboard";
        if (!redirectView.isEmpty()) loc += "?view=" + redirectView;
        response.sendRedirect(loc);
    }

    private String p(HttpServletRequest req, String name) {
        String v = req.getParameter(name);
        return v != null ? v.trim() : "";
    }

    private int pi(HttpServletRequest req, String name) {
        String v = p(req, name);
        try { return v.isEmpty() ? 0 : Integer.parseInt(v); } catch (Exception e) { return 0; }
    }

    private double pd(HttpServletRequest req, String name) {
        String v = p(req, name);
        try { return v.isEmpty() ? 0.0 : Double.parseDouble(v); } catch (Exception e) { return 0.0; }
    }
}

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

@WebServlet("/adminDashboard")
public class AdminDashboardServlet extends HttpServlet {

    private final UserDAO      userDAO      = new UserDAO();
    private final GoalDAO      goalDAO      = new GoalDAO();
    private final ActivityDAO  activityDAO  = new ActivityDAO();
    private final NutritionDAO nutritionDAO = new NutritionDAO();
    private final ProgressService progressService = new ProgressService();

    /* ── Security helper ── */
    private User checkAdmin(HttpServletRequest req, HttpServletResponse res) throws IOException {
        HttpSession session = req.getSession(false);
        if (session == null || session.getAttribute("user") == null) {
            res.sendRedirect("login"); return null;
        }
        User u = (User) session.getAttribute("user");
        if (!"ADMIN".equalsIgnoreCase(u.getRole())) { 
            res.sendRedirect("dashboard"); return null; 
        }
        return u;
    }

    @Override
    protected void doGet(HttpServletRequest request, HttpServletResponse response)
            throws ServletException, IOException {

        User admin = checkAdmin(request, response);
        if (admin == null) return;

        String view = request.getParameter("view");

        // Always load sidebar counts
        List<User> allUsers = userDAO.getAllUsers();
        int totalUsers      = allUsers.size();
        int adminCount      = (int) allUsers.stream().filter(u -> "ADMIN".equalsIgnoreCase(u.getRole())).count();
        int totalGoals      = goalDAO.getTotalGoalCount();
        int totalActivities = activityDAO.getTotalActivityCount();
        int totalNutrition  = nutritionDAO.getTotalNutritionCount();

        request.setAttribute("view",           view == null ? "dashboard" : view);
        request.setAttribute("totalUsers",     totalUsers);
        request.setAttribute("adminCount",     adminCount);
        request.setAttribute("regularUsers",   totalUsers - adminCount);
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
        } else {
            // dashboard home — just stats already set
        }

        // Build username lookup map
        Map<Integer, String> usernameMap = new HashMap<>();
        for (User u : allUsers) usernameMap.put(u.getUserId(), u.getUsername());
        request.setAttribute("usernameMap", usernameMap);

        request.getRequestDispatcher("/views/adminDashboard.jsp").forward(request, response);
    }

    @Override
    protected void doPost(HttpServletRequest request, HttpServletResponse response)
            throws ServletException, IOException {

        User admin = checkAdmin(request, response);
        if (admin == null) return;

        String action      = request.getParameter("action");
        String redirectView = request.getParameter("redirectView");
        if (redirectView == null) redirectView = "";

        try {
            switch (action == null ? "" : action) {

                // ── USERS ──────────────────────────────────────────
                case "addUser":
                    userDAO.adminAddUser(
                        p(request, "username"), p(request, "password"),
                        p(request, "email"),    p(request, "fullName"),
                        p(request, "role"),
                        pi(request, "age"), pd(request, "weight"), pd(request, "height"));
                    break;
                case "editUser":
                    userDAO.adminUpdateUser(
                        Integer.parseInt(p(request, "userId")),
                        p(request, "fullName"), p(request, "email"),
                        p(request, "username"), p(request, "role"),
                        pi(request, "age"), pd(request, "weight"), pd(request, "height"));
                    break;
                case "deleteUser":
                    int uid = Integer.parseInt(p(request, "id"));
                    if (uid != admin.getUserId()) userDAO.deleteUser(uid);
                    break;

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
                    int editGid = Integer.parseInt(p(request, "goalId"));
                    List<Goal> allG = goalDAO.getAllGoals();
                    int goalUserId = 0;
                    for(Goal g : allG) if(g.getGoalId() == editGid) goalUserId = g.getUserId();

                    if (goalDAO.updateGoal(
                        editGid,
                        p(request, "title"), p(request, "description"),
                        Double.parseDouble(p(request, "targetValue")),
                        Date.valueOf(p(request, "startDate")),
                        Date.valueOf(p(request, "deadline")),
                        p(request, "status"))) {
                        if(goalUserId > 0) progressService.recalculateAllGoals(goalUserId);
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
                    // Need to find original userId to update his goals
                    List<Activity> acts = activityDAO.getAllActivities(); // This is inefficient but okay for admin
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
                    
                    if (activityDAO.deleteActivity(delActId)) {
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

                    if (nutritionDAO.deleteNutrition(delNutId)) {
                        if(delNutUId > 0) progressService.recalculateAllGoals(delNutUId);
                    }
                    break;
                case "updateProfile": {
                    int userId = admin.getUserId();
                    String fullName = p(request, "fullName");
                    String email = p(request, "email");
                    User u = userDAO.getUserById(userId);
                    u.setFullName(fullName);
                    u.setEmail(email);
                    if (userDAO.updateUserProfile(u)) {
                        request.getSession().setAttribute("user", u);
                    }
                    break;
                }
                case "changePassword": {
                    String current = p(request, "currentPassword");
                    String newPass = p(request, "newPassword");
                    String confirm = p(request, "confirmPassword");
                    // Simple validation
                    User u = userDAO.loginUser(admin.getUsername(), current);
                    if (u != null && newPass.equals(confirm) && !newPass.isEmpty()) {
                        userDAO.updatePassword(admin.getUserId(), newPass);
                    }
                    break;
                }
            }
        } catch (Exception e) {
            e.printStackTrace();
        }

        String loc = "adminDashboard";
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

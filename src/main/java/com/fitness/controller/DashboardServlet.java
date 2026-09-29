package com.fitness.controller;

import com.fitness.dao.ActivityDAO;
import com.fitness.dao.GoalDAO;
import com.fitness.dao.NutritionDAO;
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
import java.util.List;

@WebServlet("/dashboard")
public class DashboardServlet extends HttpServlet {
    private GoalDAO goalDAO = new GoalDAO();
    private ActivityDAO activityDAO = new ActivityDAO();
    private NutritionDAO nutritionDAO = new NutritionDAO();
    private ProgressService progressService = new ProgressService();

    protected void doGet(HttpServletRequest request, HttpServletResponse response) throws ServletException, IOException {
        HttpSession session = request.getSession(false);
        if (session == null || session.getAttribute("user") == null) {
            response.sendRedirect("login");
            return;
        }

        User user = (User) session.getAttribute("user");

        // Redirect managers and admins to their own dashboards
        if ("MANAGER".equalsIgnoreCase(user.getRole())) {
            response.sendRedirect("managerDashboard");
            return;
        } else if ("ADMIN".equalsIgnoreCase(user.getRole())) {
            response.sendRedirect("adminDashboard");
            return;
        }

        progressService.recalculateAllGoals(user.getUserId());
        List<Goal> goals = goalDAO.getGoalsByUserId(user.getUserId());
        List<Activity> activities = activityDAO.getActivitiesByUserId(user.getUserId());
        List<Nutrition> nutritionList = nutritionDAO.getNutritionByUserId(user.getUserId());

        request.setAttribute("goals", goals);
        request.setAttribute("activities", activities);
        request.setAttribute("nutritionList", nutritionList);

        request.getRequestDispatcher("/views/dashboard.jsp").forward(request, response);
    }
}

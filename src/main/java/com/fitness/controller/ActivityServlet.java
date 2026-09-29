package com.fitness.controller;

import com.fitness.dao.ActivityDAO;
import com.fitness.dao.GoalDAO;
import com.fitness.model.Activity;
import com.fitness.model.Goal;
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

@WebServlet("/activity")
public class ActivityServlet extends HttpServlet {
    private ActivityDAO activityDAO = new ActivityDAO();
    private GoalDAO goalDAO = new GoalDAO();
    private ProgressService progressService = new ProgressService();

    protected void doPost(HttpServletRequest request, HttpServletResponse response) throws ServletException, IOException {
        HttpSession session = request.getSession(false);
        if (session == null || session.getAttribute("user") == null) {
            response.sendRedirect("login");
            return;
        }

        User user = (User) session.getAttribute("user");
        String action = request.getParameter("action");

        if ("add".equals(action)) {
            String type = request.getParameter("type");
            int duration = Integer.parseInt(request.getParameter("duration"));
            int calories = Integer.parseInt(request.getParameter("calories"));
            Date date = Date.valueOf(request.getParameter("date"));

            Activity activity = new Activity();
            activity.setUserId(user.getUserId());
            activity.setActivityType(type);
            activity.setDurationMinutes(duration);
            activity.setCaloriesBurned(calories);
            activity.setActivityDate(date);

            if (activityDAO.addActivity(activity)) {
                progressService.recalculateAllGoals(user.getUserId());
            }
        } else if ("delete".equals(action)) {
            int activityId = Integer.parseInt(request.getParameter("activityId"));
            if (activityDAO.deleteActivity(activityId)) {
                progressService.recalculateAllGoals(user.getUserId());
            }
        }

        response.sendRedirect("dashboard");
    }


}

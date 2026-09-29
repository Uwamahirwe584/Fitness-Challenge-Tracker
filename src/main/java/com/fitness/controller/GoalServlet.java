package com.fitness.controller;

import com.fitness.dao.GoalDAO;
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

@WebServlet("/goal")
public class GoalServlet extends HttpServlet {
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
            String title = request.getParameter("title");
            String description = request.getParameter("description");
            double target = Double.parseDouble(request.getParameter("target"));
            Date startDate = Date.valueOf(request.getParameter("startDate"));
            Date deadline = Date.valueOf(request.getParameter("deadline"));

            Goal goal = new Goal();
            goal.setUserId(user.getUserId());
            goal.setTitle(title);
            goal.setDescription(description);
            goal.setTargetValue(target);
            goal.setStartDate(startDate);
            goal.setDeadline(deadline);

            if (goalDAO.addGoal(goal)) {
                progressService.recalculateAllGoals(user.getUserId());
            }
        } else if ("updateStatus".equals(action)) {
            int goalId = Integer.parseInt(request.getParameter("goalId"));
            String status = request.getParameter("status");
            goalDAO.updateGoalStatus(goalId, status);
        } else if ("delete".equals(action)) {
            int goalId = Integer.parseInt(request.getParameter("goalId"));
            goalDAO.deleteGoal(goalId);
        }

        response.sendRedirect("dashboard");
    }
}

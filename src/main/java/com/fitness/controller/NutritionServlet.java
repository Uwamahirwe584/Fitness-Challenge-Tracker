package com.fitness.controller;

import com.fitness.dao.GoalDAO;
import com.fitness.dao.NutritionDAO;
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

@WebServlet("/nutrition")
public class NutritionServlet extends HttpServlet {
    private NutritionDAO nutritionDAO = new NutritionDAO();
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
            String food = request.getParameter("food");
            int calories = Integer.parseInt(request.getParameter("calories"));
            Date date = Date.valueOf(request.getParameter("date"));

            Nutrition nutrition = new Nutrition();
            nutrition.setUserId(user.getUserId());
            nutrition.setFoodItem(food);
            nutrition.setCaloriesConsumed(calories);
            nutrition.setLogDate(date);

            if (nutritionDAO.addNutrition(nutrition)) {
                progressService.recalculateAllGoals(user.getUserId());
            }
        } else if ("delete".equals(action)) {
            int logId = Integer.parseInt(request.getParameter("logId"));
            if (nutritionDAO.deleteNutrition(logId)) {
                progressService.recalculateAllGoals(user.getUserId());
            }
        }

        response.sendRedirect("dashboard");
    }


}

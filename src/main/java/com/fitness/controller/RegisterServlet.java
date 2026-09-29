package com.fitness.controller;

import com.fitness.dao.UserDAO;
import com.fitness.model.User;
import jakarta.servlet.ServletException;
import jakarta.servlet.annotation.WebServlet;
import jakarta.servlet.http.HttpServlet;
import jakarta.servlet.http.HttpServletRequest;
import jakarta.servlet.http.HttpServletResponse;

import java.io.IOException;

@WebServlet("/register")
public class RegisterServlet extends HttpServlet {
    private UserDAO userDAO = new UserDAO();

    protected void doGet(HttpServletRequest request, HttpServletResponse response) throws ServletException, IOException {
        request.getRequestDispatcher("/views/register.jsp").forward(request, response);
    }

    protected void doPost(HttpServletRequest request, HttpServletResponse response) throws ServletException, IOException {
        String fullName = request.getParameter("fullName");
        String email = request.getParameter("email");
        String username = request.getParameter("username");
        String password = request.getParameter("password");
        String confirmPassword = request.getParameter("confirmPassword");

        String ageStr = request.getParameter("age");
        String weightStr = request.getParameter("weight");
        String heightStr = request.getParameter("height");

        // Simple validation
        if (!password.equals(confirmPassword)) {
            request.setAttribute("error", "Passwords do not match!");
            request.getRequestDispatcher("/views/register.jsp").forward(request, response);
            return;
        }

        User user = new User();
        user.setFullName(fullName);
        user.setEmail(email);
        user.setUsername(username);
        user.setPassword(password); // In a real app, hash this!
        
        try {
            if (ageStr != null && !ageStr.isEmpty()) user.setAge(Integer.parseInt(ageStr));
            if (weightStr != null && !weightStr.isEmpty()) user.setWeight(Double.parseDouble(weightStr));
            if (heightStr != null && !heightStr.isEmpty()) user.setHeight(Double.parseDouble(heightStr));
        } catch (NumberFormatException e) {
            // Handle parsing error if necessary
        }

        boolean success = userDAO.registerUser(user);

        if (success) {
            request.setAttribute("message", "Registration successful! Click OK to go to login.");
            request.getRequestDispatcher("/views/register.jsp").forward(request, response);
        } else {
            request.setAttribute("error", "Registration failed. Username or email might already exist.");
            request.getRequestDispatcher("/views/register.jsp").forward(request, response);
        }
    }
}

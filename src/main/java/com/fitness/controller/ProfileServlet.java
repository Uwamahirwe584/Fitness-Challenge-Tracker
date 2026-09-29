package com.fitness.controller;

import com.fitness.dao.UserDAO;
import com.fitness.model.User;
import jakarta.servlet.ServletException;
import jakarta.servlet.annotation.WebServlet;
import jakarta.servlet.http.HttpServlet;
import jakarta.servlet.http.HttpServletRequest;
import jakarta.servlet.http.HttpServletResponse;
import jakarta.servlet.http.HttpSession;

import java.io.IOException;

@WebServlet("/profile")
public class ProfileServlet extends HttpServlet {
    private UserDAO userDAO = new UserDAO();

    protected void doGet(HttpServletRequest request, HttpServletResponse response) throws ServletException, IOException {
        HttpSession session = request.getSession(false);
        if (session == null || session.getAttribute("user") == null) {
            response.sendRedirect("login");
            return;
        }
        request.getRequestDispatcher("/views/profile.jsp").forward(request, response);
    }

    protected void doPost(HttpServletRequest request, HttpServletResponse response) throws ServletException, IOException {
        HttpSession session = request.getSession(false);
        if (session == null || session.getAttribute("user") == null) {
            response.sendRedirect("login");
            return;
        }
        User user = (User) session.getAttribute("user");
        
        String fullName = request.getParameter("fullName");
        String email = request.getParameter("email");
        String ageStr = request.getParameter("age");
        String weightStr = request.getParameter("weight");
        String heightStr = request.getParameter("height");

        user.setFullName(fullName);
        user.setEmail(email);
        try {
            if (ageStr != null && !ageStr.isEmpty()) user.setAge(Integer.parseInt(ageStr));
            if (weightStr != null && !weightStr.isEmpty()) user.setWeight(Double.parseDouble(weightStr));
            if (heightStr != null && !heightStr.isEmpty()) user.setHeight(Double.parseDouble(heightStr));
        } catch (NumberFormatException e) {
            // Log or handle error
        }

        if (userDAO.updateUserProfile(user)) {
            session.setAttribute("user", user);
            request.setAttribute("message", "Profile updated successfully!");
        } else {
            request.setAttribute("error", "Failed to update profile.");
        }
        
        request.getRequestDispatcher("/views/profile.jsp").forward(request, response);
    }
}

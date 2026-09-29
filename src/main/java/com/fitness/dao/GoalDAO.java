package com.fitness.dao;

import com.fitness.model.Goal;
import com.fitness.util.DBConnection;
import java.sql.*;
import java.util.ArrayList;
import java.util.List;

public class GoalDAO {

    public boolean adminAddGoal(int userId, String title, String description, double targetValue, java.sql.Date startDate, java.sql.Date deadline) {
        String query = "INSERT INTO goals (user_id, title, description, target_value, startdate, deadline, status) VALUES (?, ?, ?, ?, ?, ?, 'PENDING')";
        try (Connection conn = DBConnection.getConnection();
                PreparedStatement ps = conn.prepareStatement(query)) {
            ps.setInt(1, userId);
            ps.setString(2, title);
            ps.setString(3, description);
            ps.setDouble(4, targetValue);
            ps.setDate(5, startDate);
            ps.setDate(6, deadline);
            return ps.executeUpdate() > 0;
        } catch (SQLException e) { e.printStackTrace(); return false; }
    }

    public boolean updateGoal(int goalId, String title, String description, double targetValue, java.sql.Date startDate, java.sql.Date deadline, String status) {
        String query = "UPDATE goals SET title=?, description=?, target_value=?, startdate=?, deadline=?, status=? WHERE goal_id=?";
        try (Connection conn = DBConnection.getConnection();
                PreparedStatement ps = conn.prepareStatement(query)) {
            ps.setString(1, title);
            ps.setString(2, description);
            ps.setDouble(3, targetValue);
            ps.setDate(4, startDate);
            ps.setDate(5, deadline);
            ps.setString(6, status);
            ps.setInt(7, goalId);
            return ps.executeUpdate() > 0;
        } catch (SQLException e) { e.printStackTrace(); return false; }
    }

    public boolean addGoal(Goal goal) {
        String query = "INSERT INTO goals (user_id, title, description, target_value, startdate, deadline, status) VALUES (?, ?, ?, ?, ?, ?, 'PENDING')";
        try (Connection conn = DBConnection.getConnection();
                PreparedStatement ps = conn.prepareStatement(query)) {
            ps.setInt(1, goal.getUserId());
            ps.setString(2, goal.getTitle());
            ps.setString(3, goal.getDescription());
            ps.setDouble(4, goal.getTargetValue());
            ps.setDate(5, goal.getStartDate());
            ps.setDate(6, goal.getDeadline());
            return ps.executeUpdate() > 0;
        } catch (SQLException e) {
            e.printStackTrace();
            return false;
        }
    }

    public List<Goal> getGoalsByUserId(int userId) {
        List<Goal> goals = new ArrayList<>();
        String query = "SELECT * FROM goals WHERE user_id = ?";
        try (Connection conn = DBConnection.getConnection();
                PreparedStatement ps = conn.prepareStatement(query)) {
            ps.setInt(1, userId);
            try (ResultSet rs = ps.executeQuery()) {
                while (rs.next()) {
                    Goal goal = new Goal();
                    goal.setGoalId(rs.getInt("goal_id"));
                    goal.setUserId(rs.getInt("user_id"));
                    goal.setTitle(rs.getString("title"));
                    goal.setDescription(rs.getString("description"));
                    goal.setTargetValue(rs.getDouble("target_value"));
                    goal.setCurrentValue(rs.getDouble("current_value"));
                    goal.setStartDate(rs.getDate("startdate"));
                    goal.setDeadline(rs.getDate("deadline"));
                    goal.setStatus(rs.getString("status"));
                    goals.add(goal);
                }
            }
        } catch (SQLException e) {
            e.printStackTrace();
        }
        return goals;
    }

    public boolean updateGoalStatus(int goalId, String status) {
        String query = "UPDATE goals SET status = ? WHERE goal_id = ?";
        try (Connection conn = DBConnection.getConnection();
                PreparedStatement ps = conn.prepareStatement(query)) {
            ps.setString(1, status);
            ps.setInt(2, goalId);
            return ps.executeUpdate() > 0;
        } catch (SQLException e) {
            e.printStackTrace();
            return false;
        }
    }

    public boolean updateGoalProgress(int goalId, double progress) {
        String query = "UPDATE goals SET current_value = ? WHERE goal_id = ?";
        try (Connection conn = DBConnection.getConnection();
                PreparedStatement ps = conn.prepareStatement(query)) {
            ps.setDouble(1, progress);
            ps.setInt(2, goalId);
            return ps.executeUpdate() > 0;
        } catch (SQLException e) {
            e.printStackTrace();
            return false;
        }
    }

    public boolean deleteGoal(int goalId) {
        String query = "DELETE FROM goals WHERE goal_id = ?";
        try (Connection conn = DBConnection.getConnection();
                PreparedStatement ps = conn.prepareStatement(query)) {
            ps.setInt(1, goalId);
            return ps.executeUpdate() > 0;
        } catch (SQLException e) {
            e.printStackTrace();
            return false;
        }
    }

    public List<Goal> getAllGoals() {
        List<Goal> goals = new ArrayList<>();
        String query = "SELECT g.*, u.username FROM goals g JOIN users u ON g.user_id = u.user_id ORDER BY g.goal_id";
        try (Connection conn = DBConnection.getConnection();
                PreparedStatement ps = conn.prepareStatement(query);
                ResultSet rs = ps.executeQuery()) {
            while (rs.next()) {
                Goal goal = new Goal();
                goal.setGoalId(rs.getInt("goal_id"));
                goal.setUserId(rs.getInt("user_id"));
                goal.setTitle(rs.getString("title"));
                goal.setDescription(rs.getString("description"));
                goal.setTargetValue(rs.getDouble("target_value"));
                goal.setCurrentValue(rs.getDouble("current_value"));
                goal.setStartDate(rs.getDate("startdate"));
                goal.setDeadline(rs.getDate("deadline"));
                goal.setStatus(rs.getString("status"));
                goals.add(goal);
            }
        } catch (SQLException e) {
            e.printStackTrace();
        }
        return goals;
    }

    public int getTotalGoalCount() {
        String query = "SELECT COUNT(*) FROM goals";
        try (Connection conn = DBConnection.getConnection();
                PreparedStatement ps = conn.prepareStatement(query);
                ResultSet rs = ps.executeQuery()) {
            if (rs.next()) return rs.getInt(1);
        } catch (SQLException e) {
            e.printStackTrace();
        }
        return 0;
    }
}


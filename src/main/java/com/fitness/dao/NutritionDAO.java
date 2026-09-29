package com.fitness.dao;

import com.fitness.model.Nutrition;
import com.fitness.util.DBConnection;
import java.sql.*;
import java.util.ArrayList;
import java.util.List;

public class NutritionDAO {

    public boolean adminAddNutrition(int userId, String foodItem, int caloriesConsumed, java.sql.Date logDate) {
        String query = "INSERT INTO nutrition (user_id, food_item, calories_consumed, log_date) VALUES (?, ?, ?, ?)";
        try (Connection conn = DBConnection.getConnection();
                PreparedStatement ps = conn.prepareStatement(query)) {
            ps.setInt(1, userId); ps.setString(2, foodItem);
            ps.setInt(3, caloriesConsumed); ps.setDate(4, logDate);
            return ps.executeUpdate() > 0;
        } catch (SQLException e) { e.printStackTrace(); return false; }
    }

    public boolean updateNutrition(int logId, String foodItem, int caloriesConsumed, java.sql.Date logDate) {
        String query = "UPDATE nutrition SET food_item=?, calories_consumed=?, log_date=? WHERE log_id=?";
        try (Connection conn = DBConnection.getConnection();
                PreparedStatement ps = conn.prepareStatement(query)) {
            ps.setString(1, foodItem); ps.setInt(2, caloriesConsumed);
            ps.setDate(3, logDate); ps.setInt(4, logId);
            return ps.executeUpdate() > 0;
        } catch (SQLException e) { e.printStackTrace(); return false; }
    }


    public boolean addNutrition(Nutrition nutrition) {
        String query = "INSERT INTO nutrition (user_id, food_item, calories_consumed, log_date) VALUES (?, ?, ?, ?)";
        try (Connection conn = DBConnection.getConnection();
                PreparedStatement ps = conn.prepareStatement(query)) {
            ps.setInt(1, nutrition.getUserId());
            ps.setString(2, nutrition.getFoodItem());
            ps.setInt(3, nutrition.getCaloriesConsumed());
            ps.setDate(4, nutrition.getLogDate());
            return ps.executeUpdate() > 0;
        } catch (SQLException e) {
            e.printStackTrace();
            return false;
        }
    }

    public List<Nutrition> getNutritionByUserId(int userId) {
        List<Nutrition> nutritionList = new ArrayList<>();
        String query = "SELECT * FROM nutrition WHERE user_id = ? ORDER BY log_date DESC";
        try (Connection conn = DBConnection.getConnection();
                PreparedStatement ps = conn.prepareStatement(query)) {
            ps.setInt(1, userId);
            try (ResultSet rs = ps.executeQuery()) {
                while (rs.next()) {
                    Nutrition nutrition = new Nutrition();
                    nutrition.setLogId(rs.getInt("log_id"));
                    nutrition.setUserId(rs.getInt("user_id"));
                    nutrition.setFoodItem(rs.getString("food_item"));
                    nutrition.setCaloriesConsumed(rs.getInt("calories_consumed"));
                    nutrition.setLogDate(rs.getDate("log_date"));
                    nutritionList.add(nutrition);
                }
            }
        } catch (SQLException e) {
            e.printStackTrace();
        }
        return nutritionList;
    }

    public boolean deleteNutrition(int logId) {
        String query = "DELETE FROM nutrition WHERE log_id = ?";
        try (Connection conn = DBConnection.getConnection();
                PreparedStatement ps = conn.prepareStatement(query)) {
            ps.setInt(1, logId);
            return ps.executeUpdate() > 0;
        } catch (SQLException e) {
            e.printStackTrace();
            return false;
        }
    }

    public List<Nutrition> getAllNutrition() {
        List<Nutrition> nutritionList = new ArrayList<>();
        String query = "SELECT n.*, u.username FROM nutrition n JOIN users u ON n.user_id = u.user_id ORDER BY n.log_date DESC";
        try (Connection conn = DBConnection.getConnection();
                PreparedStatement ps = conn.prepareStatement(query);
                ResultSet rs = ps.executeQuery()) {
            while (rs.next()) {
                Nutrition nutrition = new Nutrition();
                nutrition.setLogId(rs.getInt("log_id"));
                nutrition.setUserId(rs.getInt("user_id"));
                nutrition.setFoodItem(rs.getString("food_item"));
                nutrition.setCaloriesConsumed(rs.getInt("calories_consumed"));
                nutrition.setLogDate(rs.getDate("log_date"));
                nutritionList.add(nutrition);
            }
        } catch (SQLException e) {
            e.printStackTrace();
        }
        return nutritionList;
    }

    public int getTotalNutritionCount() {
        String query = "SELECT COUNT(*) FROM nutrition";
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


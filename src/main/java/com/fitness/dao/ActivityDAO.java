package com.fitness.dao;

import com.fitness.model.Activity;
import com.fitness.util.DBConnection;
import java.sql.*;
import java.util.ArrayList;
import java.util.List;

public class ActivityDAO {

    public boolean adminAddActivity(int userId, String activityType, int durationMinutes, int caloriesBurned, java.sql.Date activityDate) {
        String query = "INSERT INTO activities (user_id, activity_type, duration_minutes, calories_burned, activity_date) VALUES (?, ?, ?, ?, ?)";
        try (Connection conn = DBConnection.getConnection();
                PreparedStatement ps = conn.prepareStatement(query)) {
            ps.setInt(1, userId); ps.setString(2, activityType);
            ps.setInt(3, durationMinutes); ps.setInt(4, caloriesBurned); ps.setDate(5, activityDate);
            return ps.executeUpdate() > 0;
        } catch (SQLException e) { e.printStackTrace(); return false; }
    }

    public boolean updateActivity(int activityId, String activityType, int durationMinutes, int caloriesBurned, java.sql.Date activityDate) {
        String query = "UPDATE activities SET activity_type=?, duration_minutes=?, calories_burned=?, activity_date=? WHERE activity_id=?";
        try (Connection conn = DBConnection.getConnection();
                PreparedStatement ps = conn.prepareStatement(query)) {
            ps.setString(1, activityType); ps.setInt(2, durationMinutes);
            ps.setInt(3, caloriesBurned); ps.setDate(4, activityDate); ps.setInt(5, activityId);
            return ps.executeUpdate() > 0;
        } catch (SQLException e) { e.printStackTrace(); return false; }
    }


    public boolean addActivity(Activity activity) {
        String query = "INSERT INTO activities (user_id, activity_type, duration_minutes, calories_burned, activity_date) VALUES (?, ?, ?, ?, ?)";
        try (Connection conn = DBConnection.getConnection();
                PreparedStatement ps = conn.prepareStatement(query)) {
            ps.setInt(1, activity.getUserId());
            ps.setString(2, activity.getActivityType());
            ps.setInt(3, activity.getDurationMinutes());
            ps.setInt(4, activity.getCaloriesBurned());
            ps.setDate(5, activity.getActivityDate());
            return ps.executeUpdate() > 0;
        } catch (SQLException e) {
            e.printStackTrace();
            return false;
        }
    }

    public List<Activity> getActivitiesByUserId(int userId) {
        List<Activity> activities = new ArrayList<>();
        String query = "SELECT * FROM activities WHERE user_id = ? ORDER BY activity_date DESC";
        try (Connection conn = DBConnection.getConnection();
                PreparedStatement ps = conn.prepareStatement(query)) {
            ps.setInt(1, userId);
            try (ResultSet rs = ps.executeQuery()) {
                while (rs.next()) {
                    Activity activity = new Activity();
                    activity.setActivityId(rs.getInt("activity_id"));
                    activity.setUserId(rs.getInt("user_id"));
                    activity.setActivityType(rs.getString("activity_type"));
                    activity.setDurationMinutes(rs.getInt("duration_minutes"));
                    activity.setCaloriesBurned(rs.getInt("calories_burned"));
                    activity.setActivityDate(rs.getDate("activity_date"));
                    activities.add(activity);
                }
            }
        } catch (SQLException e) {
            e.printStackTrace();
        }
        return activities;
    }

    public boolean deleteActivity(int activityId) {
        String query = "DELETE FROM activities WHERE activity_id = ?";
        try (Connection conn = DBConnection.getConnection();
                PreparedStatement ps = conn.prepareStatement(query)) {
            ps.setInt(1, activityId);
            return ps.executeUpdate() > 0;
        } catch (SQLException e) {
            e.printStackTrace();
            return false;
        }
    }

    public List<Activity> getAllActivities() {
        List<Activity> activities = new ArrayList<>();
        String query = "SELECT a.*, u.username FROM activities a JOIN users u ON a.user_id = u.user_id ORDER BY a.activity_date DESC";
        try (Connection conn = DBConnection.getConnection();
                PreparedStatement ps = conn.prepareStatement(query);
                ResultSet rs = ps.executeQuery()) {
            while (rs.next()) {
                Activity activity = new Activity();
                activity.setActivityId(rs.getInt("activity_id"));
                activity.setUserId(rs.getInt("user_id"));
                activity.setActivityType(rs.getString("activity_type"));
                activity.setDurationMinutes(rs.getInt("duration_minutes"));
                activity.setCaloriesBurned(rs.getInt("calories_burned"));
                activity.setActivityDate(rs.getDate("activity_date"));
                activities.add(activity);
            }
        } catch (SQLException e) {
            e.printStackTrace();
        }
        return activities;
    }

    public int getTotalActivityCount() {
        String query = "SELECT COUNT(*) FROM activities";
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


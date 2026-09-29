package com.fitness.service;

import com.fitness.dao.ActivityDAO;
import com.fitness.dao.GoalDAO;
import com.fitness.dao.NutritionDAO;
import com.fitness.model.Activity;
import com.fitness.model.Goal;
import com.fitness.model.Nutrition;

import java.util.List;

/**
 * Centralized service for automatic goal progress tracking.
 * Recalculates progress based on cumulative activities and nutrition data.
 * 
 * Goal categories supported:
 * 1. CALORIE_BURN  - Goals about burning calories (e.g., "Burn 2000 calories")
 * 2. WEIGHT_LOSS   - Goals about losing weight (e.g., "Lose 3kg", "Weight Loss 5kg")
 * 3. SESSION_COUNT  - Goals about workout sessions (e.g., "Gym 20 sessions")
 * 4. ACTIVITY_SPECIFIC - Goals about specific activities (e.g., "Run 100km", "Swim 10km")
 * 5. NUTRITION_TRACK - Goals about nutrition/eating (e.g., "Eat healthy", "Consume 5000 kcal")
 * 6. GENERAL_FITNESS - Catch-all for other fitness goals
 */
public class ProgressService {

    private final GoalDAO goalDAO;
    private final ActivityDAO activityDAO;
    private final NutritionDAO nutritionDAO;

    public ProgressService() {
        this.goalDAO = new GoalDAO();
        this.activityDAO = new ActivityDAO();
        this.nutritionDAO = new NutritionDAO();
    }

    /**
     * Recalculates and updates all goal progress for a given user.
     * Called after any activity or nutrition change.
     * Uses cumulative data from the database for accuracy.
     */
    public void recalculateAllGoals(int userId) {
        List<Goal> goals = goalDAO.getGoalsByUserId(userId);
        List<Activity> activities = activityDAO.getActivitiesByUserId(userId);
        List<Nutrition> nutritionList = nutritionDAO.getNutritionByUserId(userId);

        // Pre-calculate aggregate values from all user data
        int totalCaloriesBurned = 0;
        int totalDurationMinutes = 0;
        int totalSessions = activities.size();
        int totalCaloriesConsumed = 0;
        int totalMeals = nutritionList.size();

        for (Activity a : activities) {
            totalCaloriesBurned += a.getCaloriesBurned();
            totalDurationMinutes += a.getDurationMinutes();
        }

        for (Nutrition n : nutritionList) {
            totalCaloriesConsumed += n.getCaloriesConsumed();
        }

        for (Goal goal : goals) {
            String title = goal.getTitle().toLowerCase();
            String desc = goal.getDescription() != null ? goal.getDescription().toLowerCase() : "";
            String combined = title + " " + desc;

            double newProgress = calculateGoalProgress(combined, title, goal, activities,
                    totalCaloriesBurned, totalDurationMinutes, totalSessions,
                    totalCaloriesConsumed, totalMeals);

            // Update progress in database
            goalDAO.updateGoalProgress(goal.getGoalId(), newProgress);

            // Auto-update status based on progress to ensure consistency
            if (newProgress >= goal.getTargetValue()) {
                goalDAO.updateGoalStatus(goal.getGoalId(), "COMPLETED");
            } else if (newProgress > 0) {
                goalDAO.updateGoalStatus(goal.getGoalId(), "IN_PROGRESS");
            } else {
                goalDAO.updateGoalStatus(goal.getGoalId(), "PENDING");
            }
        }
    }

    /**
     * Calculates the progress value for a specific goal based on all user data.
     */
    private double calculateGoalProgress(String combined, String title, Goal goal,
            List<Activity> activities,
            int totalCaloriesBurned, int totalDurationMinutes, int totalSessions,
            int totalCaloriesConsumed, int totalMeals) {

        // ── Category 1: Calorie Burn Goals ──
        if (matchesCalorieBurn(combined)) {
            return totalCaloriesBurned;
        }

        // ── Category 2: Weight Loss Goals ──
        if (matchesWeightLoss(combined)) {
            // Deficit = Burned - Consumed. ~7700 kcal per kg.
            double netDeficit = totalCaloriesBurned - totalCaloriesConsumed;
            double kgLost = Math.max(0, netDeficit / 7700.0);
            return Math.round(kgLost * 100.0) / 100.0;
        }

        // ── Category 3: Duration-based Goals ──
        // If it specifically mentions minutes, hours, mins, hrs
        if (matchesDuration(combined)) {
            if (combined.contains("hour") || combined.contains(" hr")) {
                return Math.round((totalDurationMinutes / 60.0) * 10.0) / 10.0;
            }
            return totalDurationMinutes;
        }

        // ── Category 4: Session/Count Count Goals ──
        if (matchesSessionCount(combined)) {
            String activityType = detectActivityType(combined);
            if (activityType != null) {
                return countActivitiesByType(activities, activityType,
                        activityType.toLowerCase().substring(0, Math.min(3, activityType.length())));
            }
            return totalSessions;
        }

        // ── Category 5: Activity-Specific Goals (Default to session count if not duration) ──
        if (matchesActivitySpecific(combined)) {
            String activityType = detectActivityType(combined);
            if (activityType != null) {
                return countActivitiesByType(activities, activityType,
                        activityType.toLowerCase().substring(0, Math.min(3, activityType.length())));
            }
        }

        // ── Category 6: Nutrition Goals ──
        if (matchesNutrition(combined)) {
            if (combined.contains("calorie") || combined.contains("kcal") || combined.contains("consume")) {
                return totalCaloriesConsumed;
            }
            return totalMeals; // Count of meal logs
        }

        return totalSessions; // Default catch-all
    }

    private boolean matchesDuration(String text) {
        return text.contains("minute") || text.contains("hour") || text.contains("min") || text.contains(" hr");
    }

    // ── Matching Methods ──

    private boolean matchesCalorieBurn(String text) {
        return (text.contains("burn") && (text.contains("calorie") || text.contains("kcal")))
                || (text.contains("burn") && hasNumber(text) && !text.contains("lose") && !text.contains("weight"));
    }

    private boolean matchesWeightLoss(String text) {
        return text.contains("lose") || text.contains("weight loss") || text.contains("weight reduction")
                || (text.contains("kg") && (text.contains("lose") || text.contains("loss") || text.contains("reduce")));
    }

    private boolean matchesSessionCount(String text) {
        return text.contains("session") || text.contains("workout") || text.contains("times")
                || text.contains("attend") || text.contains("visit")
                || (text.contains("gym") && hasNumber(text))
                || text.contains("day");
    }

    private boolean matchesActivitySpecific(String text) {
        return text.contains("run") || text.contains("swim") || text.contains("cycl")
                || text.contains("walk") || text.contains("yoga") || text.contains("bik")
                || text.contains("km") || text.contains("mile") || text.contains("distance");
    }

    private boolean matchesNutrition(String text) {
        return text.contains("eat") || text.contains("food") || text.contains("meal")
                || text.contains("diet") || text.contains("nutri") || text.contains("consume")
                || text.contains("dish") || text.contains("healthy");
    }

    // ── Helper Methods ──

    /**
     * Counts activities that match a given type.
     * Uses fuzzy matching: checks both exact activityType and partial keyword matches.
     */
    private int countActivitiesByType(List<Activity> activities, String exactType, String... keywords) {
        int count = 0;
        for (Activity a : activities) {
            String type = a.getActivityType().toLowerCase();
            if (type.equalsIgnoreCase(exactType)) {
                count++;
                continue;
            }
            for (String keyword : keywords) {
                if (type.contains(keyword)) {
                    count++;
                    break;
                }
            }
        }
        return count;
    }

    /**
     * Detects the activity type from goal text.
     */
    private String detectActivityType(String text) {
        if (text.contains("run")) return "Running";
        if (text.contains("swim")) return "Swimming";
        if (text.contains("cycl") || text.contains("bik")) return "Cycling";
        if (text.contains("walk")) return "Walking";
        if (text.contains("yoga")) return "Yoga";
        if (text.contains("gym") || text.contains("weight")) return "Gym/Weights";
        return null;
    }

    /**
     * Checks if text contains any number.
     */
    private boolean hasNumber(String text) {
        for (char c : text.toCharArray()) {
            if (Character.isDigit(c)) return true;
        }
        return false;
    }
}

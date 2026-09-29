package com.fitness.util;

import java.sql.Connection;
import java.sql.Statement;

public class UpdateDB {
    public static void main(String[] args) {
        try (Connection conn = DBConnection.getConnection();
             Statement stmt = conn.createStatement()) {
            stmt.execute("ALTER TABLE goals ADD COLUMN startdate DATE AFTER current_value");
            System.out.println("Column 'startdate' added successfully.");
        } catch (Exception e) {
            System.err.println("Error: " + e.getMessage());
            // If it already exists, that's fine too
        }
    }
}

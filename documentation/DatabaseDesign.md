# Database Requirements & Design

## Database Name
`fitness_tracker_db`

## Database Normalization (3NF)
The database is designed in 3rd Normal Form:
*   **1NF:** All columns contain atomic values. Each row is unique with a Primary Key.
*   **2NF:** No partial dependencies; all non-key attributes are fully functional dependent on the primary key.
*   **3NF:** No transitive dependencies; non-key attributes do not depend on other non-key attributes.

## SQL Scripts

### CREATE DATABASE
```sql
CREATE DATABASE IF NOT EXISTS fitness_tracker_db;
USE fitness_tracker_db;
```

### CREATE TABLES
```sql
-- Users Table
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    full_name VARCHAR(100),
    role ENUM('USER', 'ADMIN') DEFAULT 'USER',
    age INT,
    weight_kg DECIMAL(5,2),
    height_cm DECIMAL(5,2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Goals Table
CREATE TABLE goals (
    goal_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    title VARCHAR(100) NOT NULL,
    description TEXT,
    target_value DECIMAL(10,2),
    current_value DECIMAL(10,2) DEFAULT 0.0,
    deadline DATE,
    status ENUM('PENDING', 'IN_PROGRESS', 'COMPLETED') DEFAULT 'PENDING',
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Activities Table
CREATE TABLE activities (
    activity_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    activity_type VARCHAR(50),
    duration_minutes INT,
    calories_burned INT,
    activity_date DATE,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Nutrition Table
CREATE TABLE nutrition (
    log_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    food_item VARCHAR(100),
    calories_consumed INT,
    log_date DATE,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);
```

### Sample INSERT Data
```sql
-- Sample Users
INSERT INTO users (username, password, email, full_name, role, age, weight_kg, height_cm) 
VALUES ('admin', 'admin123', 'admin@fitness.com', 'System Admin', 'ADMIN', 30, 75.0, 180.0);

INSERT INTO users (username, password, email, full_name, role, age, weight_kg, height_cm) 
VALUES ('johndoe', 'password123', 'john@gmail.com', 'John Doe', 'USER', 25, 80.0, 175.0);

-- Sample Goals
INSERT INTO goals (user_id, title, target_value, deadline, status) 
VALUES (2, 'Lose 5kg weight', 5.0, '2026-06-01', 'IN_PROGRESS');

-- Sample Activities
INSERT INTO activities (user_id, activity_type, duration_minutes, calories_burned, activity_date) 
VALUES (2, 'Running', 30, 300, '2026-02-18');
```

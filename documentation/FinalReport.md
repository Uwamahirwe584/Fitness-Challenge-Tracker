# Final Project Report: Fitness Challenge Tracker

## Abstract
The Fitness Challenge Tracker is a web-based application designed to help users monitor their health and fitness goals. Built using the Java MVC architecture, the system provides a robust platform for logging activities, setting goals, and tracking progress. The application features a responsive UI designed with Bootstrap and a secure persistence layer using MySQL and JDBC.

## 1. Introduction
Modern lifestyles often lack physical activity. This project aims to solve the problem of fragmented health data by providing a centralized tracker. Users can set personalized goals and receive insights into their daily activities and caloric balance.

## 2. Methodology (MVC Approach)
The project follows the Model-View-Controller design pattern:
*   **Model:** JavaBeans representing entities (`User`, `Goal`, `Activity`, `Nutrition`) and Data Access Objects (DAOs) for database interactions.
*   **View:** JSP pages styled with Bootstrap to provide a user-friendly interface.
*   **Controller:** Servlets that handle HTTP requests, process business logic, and manage navigation.

## 3. System Analysis & Design
### Requirements
*   **Functional:** Login/Register, CRUD for fitness data, progress updates.
*   **Non-functional:** Security, performance, and responsive design.

### Database Design
The database is in 3NF to ensure data integrity. Relationships are established between Users and their respective Health logs using Foreign Keys.

## 4. Implementation Details
*   **Authentication:** Session-based authentication ensures only logged-in users access their data.
*   **Business Logic:** Server-side validation for workout durations and calorie counts.
*   **Technology Stack:** Java 17+, Tomcat 10.1, MySQL 8.0, JDBC, JSP, Servlets.

## 5. Testing & Results
The system underwent unit and integration testing.
*   **Login Testing:** Verified valid/invalid credentials.
*   **CRUD Testing:** Confirmed goals can be created, updated, and deleted.
*   **Database Testing:** Verified data persists correctly across server restarts.

## 6. Conclusion & Future Enhancements
The Fitness Challenge Tracker successfully meets all initial requirements. Future versions will include:
*   Integration with wearable fitness devices (API).
*   Social features for team-based challenges.
*   Email notifications for goal deadlines.

## Appendices
*   **Source Code:** Distributed in the `src` directory.
*   **Database Schema:** Detailed in `DatabaseDesign.md`.

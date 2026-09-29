# System Design Document

## 1. System Architecture Diagram (MVC)

```mermaid
graph TD
    User((User))
    View[View: JSP/Bootstrap]
    Controller[Controller: Servlets]
    Model[Model: JavaBeans/DAO]
    DB[(Database: MySQL)]

    User <--> View
    View --> Controller
    Controller --> Model
    Model <--> DB
    Model --> View
```

## 2. Use Case Diagram
*   **User Actors:** Athlete/Normal User, Admin.
*   **Use Cases:**
    *   Register/Login
    *   Set Fitness Goal (CRUD)
    *   Log Daily Activity (CRUD)
    *   Track Nutrition/Calories
    *   View Progress Reports
    *   (Admin) Manage Users

## 3. Class Diagram
*   **Models:** `User`, `Goal`, `Activity`, `Nutrition`.
*   **DAOs:** `UserDAO`, `GoalDAO`, `ActivityDAO`, `NutritionDAO`.
*   **Controllers:** `LoginServlet`, `DashboardServlet`, `GoalServlet`, `ActivityServlet`.
*   **Relationship:** Controllers use DAOs; DAOs return Model objects.

## 4. Sequence Diagram (Log Activity)
1.  **User** fills form on `Dashboard.jsp`.
2.  **Dashboard.jsp** sends POST request to `ActivityServlet`.
3.  **ActivityServlet** validates input and creates an `Activity` object.
4.  **ActivityServlet** calls `ActivityDAO.addActivity()`.
5.  **ActivityDAO** executes SQL INSERT in **MySQL**.
6.  **ActivityServlet** redirects user back to `DashboardServlet` (refreshing data).

## 5. Database ER Diagram
*   `Users` (1) --- (N) `Goals`
*   `Users` (1) --- (N) `Activities`
*   `Users` (1) --- (N) `Nutrition Logs`

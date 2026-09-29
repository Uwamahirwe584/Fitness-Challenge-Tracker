# System Analysis Document

## Functional Requirements
*   **FR1: Authentication:** Users must be able to register and log in securely.
*   **FR2: Goal Management:** Users can set, update, and track status of fitness goals.
*   **FR3: Activity Logging:** Users can record workouts and calories burned.
*   **FR4: Calorie Tracking:** Users can log daily food intake and calorie counts.
*   **FR5: Report Generation:** System should display summaries of activities and goal progress.
*   **FR6: Profile Management:** Users can update their personal information (height, weight, age).
*   **FR7: Admin Dashboard:** Admins can view user lists and system activity logs.

## Non-functional Requirements
*   **NFR1: Security:** User passwords must be protected (simulated encryption/safe storage). Session management for active logins.
*   **NFR2: Performance:** Pages should load within 2 seconds under normal network conditions.
*   **NFR3: Usability:** The interface must be responsive (mobile-friendly) using Bootstrap.
*   **NFR4: Reliability:** Data must persist correctly in the MySQL database.

## User Roles
*   **User:** Can manage their own fitness data, goals, and reports.
*   **Admin:** Has access to user management and overall system reporting.

## Use Case Descriptions
### Use Case 1: Log Activity
*   **Actor:** User
*   **Pre-condition:** User is logged in.
*   **Main Flow:**
    1. User navigates to 'Log Activity' page.
    2. User enters activity type, duration, and date.
    3. User clicks 'Submit'.
    4. System validates input and saves to database.
*   **Post-condition:** Activity is added to user's history.

### Use Case 2: Update Goal Status
*   **Actor:** User
*   **Main Flow:**
    1. User views current goals.
    2. User updates the status (e.g., from 'In Progress' to 'Completed').
    3. System records the change.

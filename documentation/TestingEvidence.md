# Testing Evidence

## 1. Test Cases

| ID | Test Case | Description | Expected Result | Status |
|----|-----------|-------------|-----------------|--------|
| TC-01 | User Login | Login with correct credentials | Redirect to Dashboard | PASSED |
| TC-02 | Failed Login | Login with wrong password | Display error message | PASSED |
| TC-03 | Create Goal | Add a new fitness goal | Goal appears in the list | PASSED |
| TC-04 | Update Goal | Change goal status to 'Completed' | Status badge updates | PASSED |
| TC-05 | Delete Goal | Remove an existing goal | Goal removed from UI/DB | PASSED |
| TC-06 | Log Activity | Enter a 30-min run | Activity shows in history | PASSED |
| TC-07 | Validation | Submit empty goal title | Prevent submission | PASSED |

## 2. Screenshots (Descriptions)

*   **Login Page:** Shows the premium styled login card with the blue gradient background.
*   **User Dashboard:** Displays active goals, stats cards, and the activity history table.
*   **Add Goal Modal:** Modal overlay with form validation for setting targets and deadlines.
*   **Activity Log:** List of recent workouts with calories burned highlighted in green.
*   **Validation Error:** Example of red alert banner when incorrect credentials are used.

## 3. Sample Test Data
*   **Username:** johndoe
*   **Password:** password123
*   **Goal:** "Morning Run - 5km"
*   **Activity:** "Cycling - 45 mins - 400 kcal"

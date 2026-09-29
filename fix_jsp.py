
import os

filepath = r'c:\Program Files\Apache Software Foundation\Tomcat 10.1_Tomcat11\webapps\Fitness Challenge Tracker\views\managerDashboard.jsp'

with open(filepath, 'r', encoding='utf-8') as f:
    content = f.read()

# Fix Activity getter
content = content.replace('a.getDuration()', 'a.getDurationMinutes()')

# Fix Nutrition table and getters
old_nutrition_start = '<!-- ===== NUTRITION TABLE ===== -->'
old_nutrition_end = '<!-- ADD USER MODAL -->'

# Find the nutrition section
start_idx = content.find(old_nutrition_start)
end_idx = content.find(old_nutrition_end)

print(f"Start index: {start_idx}")
print(f"End index: {end_idx}")

if start_idx != -1 and end_idx != -1:
    new_nutrition_content = """<!-- ===== NUTRITION TABLE ===== -->
                                        <% } else if ("nutrition".equals(view)) { %>
                                            <div class="table-panel">
                                                <div class="table-toolbar">
                                                    <h5>Nutrition Logs</h5>
                                                    <div class="toolbar-right">
                                                        <div class="search-box">
                                                            <i class="bi bi-search"></i>
                                                            <input type="text"
                                                                placeholder="Search nutrition..."
                                                                onkeyup="filterTable('nutritionTable', this.value)">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="table-responsive">
                                                    <table class="data-table" id="nutritionTable">
                                                        <thead>
                                                            <tr>
                                                                <th>ID</th>
                                                                <th>User</th>
                                                                <th>Food Item</th>
                                                                <th>Calories</th>
                                                                <th>Date</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <% if (allNutrition != null && !allNutrition.isEmpty()) { 
                                                                for (Nutrition n : allNutrition) { %>
                                                                <tr>
                                                                    <td>#<%= n.getLogId() %></td>
                                                                    <td class="fw-medium">
                                                                        <%= usernameMap != null ? usernameMap.get(n.getUserId()) : "User #" + n.getUserId() %>
                                                                    </td>
                                                                    <td class="fw-bold"><%= n.getFoodItem() %></td>
                                                                    <td><%= n.getCaloriesConsumed() %></td>
                                                                    <td class="text-muted"><%= n.getLogDate() %></td>
                                                                </tr>
                                                            <% } } else { %>
                                                                <tr>
                                                                    <td colspan="5">
                                                                        <div class="empty-state">
                                                                            <i class="bi bi-egg-fried"></i>
                                                                            No nutrition logs found.
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                            <% } %>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <% } %>
                                    </div>
                                </main>

                                """
    content = content[:start_idx] + new_nutrition_content + content[end_idx:]

with open(filepath, 'w', encoding='utf-8') as f:
    f.write(content)

print("Successfully updated managerDashboard.jsp")

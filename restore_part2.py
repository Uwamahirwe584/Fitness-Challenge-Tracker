content2 = """Manage Users</a>
                                                                    <a href="managerDashboard?view=goals"
                                                                        class="btn-add"><i class="bi bi-trophy"></i>
                                                                        Manage Goals</a>
                                                                    <a href="managerDashboard?view=activities"
                                                                        class="btn-add"><i class="bi bi-lightning"></i>
                                                                        Manage Activities</a>
                                                                    <a href="managerDashboard?view=nutrition"
                                                                        class="btn-add"><i class="bi bi-egg-fried"></i>
                                                                        Manage Nutrition</a>
                                                                </div>
                                                            </div>

                                                            <!-- ===== USERS TABLE ===== -->
                                                            <% } else if ("users".equals(view)) { %>
                                                                <div class="table-panel">
                                                                    <div class="table-toolbar">
                                                                        <h5>Registered Users</h5>
                                                                        <div class="toolbar-right">
                                                                            <div class="search-box">
                                                                                <i class="bi bi-search"></i>
                                                                                <input type="text" id="userSearch"
                                                                                    placeholder="Search users..."
                                                                                    onkeyup="filterTable('userTable', this.value)">
                                                                            </div>
                                                                            <button class="btn-add"
                                                                                onclick="openModal('addUserModal')">
                                                                                <i class="bi bi-plus-lg"></i> Add New
                                                                                User
                                                                            </button>
                                                                        </div>
                                                                    </div>
                                                                    <div class="table-responsive">
                                                                        <table class="data-table" id="userTable">
                                                                            <thead>
                                                                                <tr>
                                                                                    <th>ID</th>
                                                                                    <th>Username</th>
                                                                                    <th>Email</th>
                                                                                    <th>Full Name</th>
                                                                                    <th>Role</th>
                                                                                    <th>Created At</th>
                                                                                    <th>Actions</th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                <% if (allUsers !=null &&
                                                                                    !allUsers.isEmpty()) { for (User u :
                                                                                    allUsers) { %>
                                                                                    <tr>
                                                                                        <td>#<%= u.getUserId() %>
                                                                                        </td>
                                                                                        <td class="fw-bold">
                                                                                            <%= u.getUsername() %>
                                                                                        </td>
                                                                                        <td>
                                                                                            <%= u.getEmail() %>
                                                                                        </td>
                                                                                        <td>
                                                                                            <%= u.getFullName() !=null ?
                                                                                                u.getFullName() : "-" %>
                                                                                        </td>
                                                                                        <td>
                                                                                            <span
                                                                                                class='badge-role badge-<%= u.getRole().toLowerCase() %>'>
                                                                                                <%= u.getRole() %>
                                                                                            </span>
                                                                                        </td>
                                                                                        <td class="text-muted">
                                                                                            <%= u.getCreatedAt() %>
                                                                                        </td>
                                                                                        <td>
                                                                                            <div class="action-btns">
                                                                                                <% if
                                                                                                    ("USER".equals(u.getRole()))
                                                                                                    { %>
                                                                                                    <button
                                                                                                        class="btn-edit"
                                                                                                        onclick="editUser(<%= u.getUserId() %>, '<%= u.getUsername() %>', '<%= u.getEmail() %>', '<%= u.getFullName() %>', '<%= u.getRole() %>')">
                                                                                                        <i
                                                                                                            class="bi bi-pencil-square"></i>
                                                                                                        Edit
                                                                                                    </button>
                                                                                                    <form
                                                                                                        action="managerDashboard"
                                                                                                        method="POST"
                                                                                                        style="display:inline;"
                                                                                                        onsubmit="return confirm('Delete this user?')">
                                                                                                        <input
                                                                                                            type="hidden"
                                                                                                            name="action"
                                                                                                            value="delete_user">
                                                                                                        <input
                                                                                                            type="hidden"
                                                                                                            name="userId"
                                                                                                            value="<%= u.getUserId() %>">
                                                                                                        <button
                                                                                                            type="submit"
                                                                                                            class="btn-delete">
                                                                                                            <i
                                                                                                                class="bi bi-trash"></i>
                                                                                                        </button>
                                                                                                    </form>
                                                                                                    <% } %>
                                                                                            </div>
                                                                                        </td>
                                                                                    </tr>
                                                                                    <% } } else { %>
                                                                                        <tr>
                                                                                            <td colspan="7">
                                                                                                <div
                                                                                                    class="empty-state">
                                                                                                    <i
                                                                                                        class="bi bi-people"></i>
                                                                                                    No users found.
                                                                                                </div>
                                                                                            </td>
                                                                                        </tr>
                                                                                        <% } %>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                </div>

                                                                <!-- ===== GOALS TABLE ===== -->
                                                                <% } else if ("goals".equals(view)) { %>
                                                                    <div class="table-panel">
                                                                        <div class="table-toolbar">
                                                                            <h5>Fitness Goals</h5>
                                                                            <div class="toolbar-right">
                                                                                <div class="search-box">
                                                                                    <i class="bi bi-search"></i>
                                                                                    <input type="text"
                                                                                        placeholder="Search goals..."
                                                                                        onkeyup="filterTable('goalTable', this.value)">
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="table-responsive">
                                                                            <table class="data-table" id="goalTable">
                                                                                <thead>
                                                                                    <tr>
                                                                                        <th>ID</th>
                                                                                        <th>User</th>
                                                                                        <th>Goal Type</th>
                                                                                        <th>Target Value</th>
                                                                                        <th>Current Value</th>
                                                                                        <th>Deadline</th>
                                                                                        <th>Status</th>
                                                                                    </tr>
                                                                                </thead>
                                                                                <tbody>
                                                                                    <% if (allGoals !=null &&
                                                                                        !allGoals.isEmpty()) { for (Goal
                                                                                        g : allGoals) { %>
                                                                                        <tr>
                                                                                            <td>#<%= g.getGoalId() %>
                                                                                            </td>
                                                                                            <td class="fw-medium">
                                                                                                <%= usernameMap !=null ?
                                                                                                    usernameMap.get(g.getUserId())
                                                                                                    : "User #" +
                                                                                                    g.getUserId() %>
                                                                                            </td>
                                                                                            <td>
                                                                                                <%= g.getGoalType() %>
                                                                                            </td>
                                                                                            <td>
                                                                                                <%= g.getTargetValue()
                                                                                                    %>
                                                                                            </td>
                                                                                            <td>
                                                                                                <%= g.getCurrentValue()
                                                                                                    %>
                                                                                            </td>
                                                                                            <td>
                                                                                                <%= g.getDeadline() %>
                                                                                            </td>
                                                                                            <td>
                                                                                                <span
                                                                                                    class='badge-status badge-<%= g.getStatus().toLowerCase().replace(" ", "") %>'>
                                                                                                    <%= g.getStatus() %>
                                                                                                </span>
                                                                                            </td>
                                                                                        </tr>
                                                                                        <% } } else { %>
                                                                                            <tr>
                                                                                                <td colspan="7">
                                                                                                    <div
                                                                                                        class="empty-state">
                                                                                                        <i
                                                                                                            class="bi bi-trophy"></i>
                                                                                                        No goals found.
                                                                                                    </div>
                                                                                                </td>
                                                                                            </tr>
                                                                                            <% } %>
                                                                                </tbody>
                                                                            </table>
                                                                        </div>
                                                                    </div>

                                                                    <!-- ===== ACTIVITIES TABLE ===== -->
                                                                    <% } else if ("activities".equals(view)) { %>
                                                                        <div class="table-panel">
                                                                            <div class="table-toolbar">
                                                                                <h5>Activity Logs</h5>
                                                                                <div class="toolbar-right">
                                                                                    <div class="search-box">
                                                                                        <i class="bi bi-search"></i>
                                                                                        <input type="text"
                                                                                            placeholder="Search activities..."
                                                                                            onkeyup="filterTable('activityTable', this.value)">
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="table-responsive">
                                                                                <table class="data-table"
                                                                                    id="activityTable">
                                                                                    <thead>
                                                                                        <tr>
                                                                                            <th>ID</th>
                                                                                            <th>User</th>
                                                                                            <th>Type</th>
                                                                                            <th>Duration (min)</th>
                                                                                            <th>Calories</th>
                                                                                            <th>Date</th>
                                                                                        </tr>
                                                                                    </thead>
                                                                                    <tbody>
                                                                                        <% if (allActivities !=null &&
                                                                                            !allActivities.isEmpty()) {
                                                                                            for (Activity a :
                                                                                            allActivities) { %>
                                                                                            <tr>
                                                                                                <td>#<%= a.getActivityId()
                                                                                                        %>
                                                                                                </td>
                                                                                                <td class="fw-medium">
                                                                                                    <%= usernameMap
                                                                                                        !=null ?
                                                                                                        usernameMap.get(a.getUserId())
                                                                                                        : "User #" +
                                                                                                        a.getUserId() %>
                                                                                                </td>
                                                                                                <td>
                                                                                                    <%= a.getActivityType()
                                                                                                        %>
                                                                                                </td>
                                                                                                <td>
                                                                                                    <%= a.getDuration()
                                                                                                        %>
                                                                                                </td>
                                                                                                <td class="fw-bold">
                                                                                                    <%= a.getCaloriesBurned()
                                                                                                        %>
                                                                                                </td>
                                                                                                <td class="text-muted">
                                                                                                    <%= a.getActivityDate()
                                                                                                        %>
                                                                                                </td>
                                                                                            </tr>
                                                                                            <% } } else { %>
                                                                                                <tr>
                                                                                                    <td colspan="6">
                                                                                                        <div
                                                                                                            class="empty-state">
                                                                                                            <i
                                                                                                                class="bi bi-lightning"></i>
                                                                                                            No
                                                                                                            activities
                                                                                                            found.
                                                                                                        </div>
                                                                                                    </td>
                                                                                                </tr>
                                                                                                <% } %>
                                                                                    </tbody>
                                                                                </table>
                                                                            </div>
                                                                        </div>

                                                                        <!-- ===== NUTRITION TABLE ===== -->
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
                                                                                    <table class="data-table"
                                                                                        id="nutritionTable">
                                                                                        <thead>
                                                                                            <tr>
                                                                                                <th>ID</th>
                                                                                                <th>User</th>
                                                                                                <th>Food Item</th>
                                                                                                <th>Calories</th>
                                                                                                <th>Protein</th>
                                                                                                <th>Carbs</th>
                                                                                                <th>Fats</th>
                                                                                                <th>Date</th>
                                                                                            </tr>
                                                                                        </thead>
                                                                                        <tbody>
                                                                                            <% if (allNutrition !=null
                                                                                                &&
                                                                                                !allNutrition.isEmpty())
                                                                                                { for (Nutrition n :
                                                                                                allNutrition) { %>
                                                                                                <tr>
                                                                                                    <td>#<%= n.getNutritionId()
                                                                                                            %>
                                                                                                    </td>
                                                                                                    <td
                                                                                                        class="fw-medium">
                                                                                                        <%= usernameMap
                                                                                                            !=null ?
                                                                                                            usernameMap.get(n.getUserId())
                                                                                                            : "User #" +
                                                                                                            n.getUserId()
                                                                                                            %>
                                                                                                    </td>
                                                                                                    <td class="fw-bold">
                                                                                                        <%= n.getFoodItem()
                                                                                                            %>
                                                                                                    </td>
                                                                                                    <td>
                                                                                                        <%= n.getCalories()
                                                                                                            %>
                                                                                                    </td>
                                                                                                    <td>
                                                                                                        <%= n.getProtein()
                                                                                                            %>g</td>
                                                                                                    <td>
                                                                                                        <%= n.getCarbohydrates()
                                                                                                            %>g</td>
                                                                                                    <td>
                                                                                                        <%= n.getFat()
                                                                                                            %>g</td>
                                                                                                    <td
                                                                                                        class="text-muted">
                                                                                                        <%= n.getLogDate()
                                                                                                            %>
                                                                                                    </td>
                                                                                                </tr>
                                                                                                <% } } else { %>
                                                                                                    <tr>
                                                                                                        <td colspan="8">
                                                                                                            <div
                                                                                                                class="empty-state">
                                                                                                                <i
                                                                                                                    class="bi bi-egg-fried"></i>
                                                                                                                No
                                                                                                                nutrition
                                                                                                                logs
                                                                                                                found.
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

                                                <!-- ADD USER MODAL -->
                                                <div id="addUserModal" class="modal-overlay">
                                                    <div class="modal-box">
                                                        <div class="modal-header">
                                                            <h5><i class="bi bi-person-plus"></i> Add New User</h5>
                                                            <button class="modal-close"
                                                                onclick="closeModal('addUserModal')">&times;</button>
                                                        </div>
                                                        <form action="managerDashboard" method="POST">
                                                            <input type="hidden" name="action" value="add_user">
                                                            <div class="modal-body">
                                                                <div class="form-group">
                                                                    <label>Username</label>
                                                                    <input type="text" name="username" required>
                                                                </div>
                                                                <div class="form-group">
                                                                    <label>Password</label>
                                                                    <input type="password" name="password" required>
                                                                </div>
                                                                <div class="form-group">
                                                                    <label>Email</label>
                                                                    <input type="email" name="email" required>
                                                                </div>
                                                                <div class="form-group">
                                                                    <label>Full Name</label>
                                                                    <input type="text" name="fullName">
                                                                </div>
                                                                <div class="form-group">
                                                                    <label>Role</label>
                                                                    <select name="role">
                                                                        <option value="USER">USER</option>
                                                                        <option value="MANAGER">MANAGER</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn-cancel"
                                                                    onclick="closeModal('addUserModal')">Cancel</button>
                                                                <button type="submit" class="btn-save">Create
                                                                    User</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>

                                                <!-- EDIT USER MODAL -->
                                                <div id="editUserModal" class="modal-overlay">
                                                    <div class="modal-box">
                                                        <div class="modal-header">
                                                            <h5><i class="bi bi-pencil-square"></i> Edit User</h5>
                                                            <button class="modal-close"
                                                                onclick="closeModal('editUserModal')">&times;</button>
                                                        </div>
                                                        <form action="managerDashboard" method="POST">
                                                            <input type="hidden" name="action" value="edit_user">
                                                            <input type="hidden" name="userId" id="editUserId">
                                                            <div class="modal-body">
                                                                <div class="form-group">
                                                                    <label>Username</label>
                                                                    <input type="text" name="username" id="editUsername"
                                                                        required>
                                                                </div>
                                                                <div class="form-group">
                                                                    <label>Email</label>
                                                                    <input type="email" name="email" id="editEmail"
                                                                        required>
                                                                </div>
                                                                <div class="form-group">
                                                                    <label>Full Name</label>
                                                                    <input type="text" name="fullName" id="editFullName">
                                                                </div>
                                                                <div class="form-group">
                                                                    <label>Role</label>
                                                                    <select name="role" id="editRole">
                                                                        <option value="USER">USER</option>
                                                                        <option value="MANAGER">MANAGER</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn-cancel"
                                                                    onclick="closeModal('editUserModal')">Cancel</button>
                                                                <button type="submit" class="btn-save">Update
                                                                    User</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>

                                                <script>
                                                    function openModal(id) {
                                                        document.getElementById(id).classList.add('open');
                                                    }

                                                    function closeModal(id) {
                                                        document.getElementById(id).classList.remove('open');
                                                    }

                                                    function editUser(id, username, email, fullName, role) {
                                                        document.getElementById('editUserId').value = id;
                                                        document.getElementById('editUsername').value = username;
                                                        document.getElementById('editEmail').value = email;
                                                        document.getElementById('editFullName').value = (fullName === 'null' || fullName === '-') ? '' : fullName;
                                                        document.getElementById('editRole').value = role;
                                                        openModal('editUserModal');
                                                    }

                                                    function filterTable(tableId, query) {
                                                        const q = query.toLowerCase();
                                                        const rows = document.getElementById(tableId).getElementsByTagName('tbody')[0].getElementsByTagName('tr');
                                                        for (let row of rows) {
                                                            const text = row.innerText.toLowerCase();
                                                            row.style.display = text.includes(q) ? '' : 'none';
                                                        }
                                                    }

                                                    // Close modal on outside click
                                                    window.onclick = function (event) {
                                                        if (event.target.classList.contains('modal-overlay')) {
                                                            event.target.classList.remove('open');
                                                        }
                                                    }
                                                </script>
                                            </body>

                                            </html>"""
with open(r"c:\Program Files\Apache Software Foundation\Tomcat 10.1_Tomcat11\webapps\Fitness Challenge Tracker\views\managerDashboard.jsp", "a", encoding="utf-8") as jsp:
    jsp.write(content2)

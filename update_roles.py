import os

jsp_path = r"c:\Program Files\Apache Software Foundation\Tomcat 10.1_Tomcat11\webapps\Fitness Challenge Tracker\views\adminDashboard.jsp"

with open(jsp_path, 'r', encoding='utf-8') as f:
    content = f.read()

# 1. Add .badge-manager CSS
badge_pending = """.badge-pending {
                                                        background: #fff8e1;
                                                        color: #856404;
                                                        padding: 3px 10px;
                                                        border-radius: 20px;
                                                        font-size: .72rem;
                                                        font-weight: 700;
                                                    }"""
badge_manager = """.badge-manager {
                                                        background: #f3e5f5;
                                                        color: #6a1b9a;
                                                        padding: 3px 10px;
                                                        border-radius: 20px;
                                                        font-size: .72rem;
                                                        font-weight: 700;
                                                    }"""

# Since I don't know the exact spacing, I'll use a more flexible search or just find the line
content = content.replace(".badge-pending {", badge_manager + "\n\n                                                    .badge-pending {", 1)

# 2. Update Role display in table
# Handle both old patterns (if any) and the current one
old_role_logic = """<% if
                                                                                            ("ADMIN".equals(u.getRole()))
                                                                                            { %><span
                                                                                                class="badge-admin">ADMIN</span>
                                                                                            <% } else { %><span
                                                                                                    class="badge-user">USER</span>
                                                                                                <% } %>"""

new_role_logic = """<% if ("ADMIN".equals(u.getRole())) { %>
                                                                                            <span class="badge-admin">ADMIN</span>
                                                                                        <% } else if ("MANAGER".equals(u.getRole())) { %>
                                                                                            <span class="badge-manager">MANAGER</span>
                                                                                        <% } else { %>
                                                                                            <span class="badge-user">USER</span>
                                                                                        <% } %>"""

# Trying to find the role logic more reliably
if '("ADMIN".equals(u.getRole()))' in content:
    import re
    # Match the whole if/else block for roles
    pattern = r'<% if\s+\("ADMIN"\.equals\(u\.getRole\(\)\)\)\s+\{ %>.*?<% } else { %>.*?<% } %>'
    content = re.sub(pattern, new_role_logic, content, count=1, flags=re.DOTALL)

# 3. Update Modals
# Add User
content = content.replace('<option value="USER">USER</option>', '<option value="USER">USER</option>\n                                                                                    <option value="MANAGER">MANAGER</option>', 1)
# Edit User
content = content.replace('<option value="USER">USER</option>', '<option value="USER">USER</option>\n                                                                                    <option value="MANAGER">MANAGER</option>', 1)

with open(jsp_path, 'w', encoding='utf-8') as f:
    f.write(content)

print("Updates applied via Python script.")

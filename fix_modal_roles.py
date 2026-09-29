import os

jsp_path = r"c:\Program Files\Apache Software Foundation\Tomcat 10.1_Tomcat11\webapps\Fitness Challenge Tracker\views\adminDashboard.jsp"

with open(jsp_path, 'r', encoding='utf-8') as f:
    lines = f.readlines()

# Fix Add User Modal (lines 906-911 approx)
new_lines = []
skip = 0
for i in range(len(lines)):
    if skip > 0:
        skip -= 1
        continue
    
    # Target 1: Add User Role Select
    if '<select name="role" class="form-select">' in lines[i]:
        if '<option value="MANAGER">MANAGER</option>' in lines[i+2]: # Check if it has duplicates
             new_lines.append(lines[i])
             new_lines.append(lines[i+1])
             new_lines.append(lines[i+2])
             new_lines.append(lines[i+4]) # Skip i+3 which is the duplicate
             skip = 4
             continue

    # Target 2: Edit User Role Select
    if '<select name="role" id="eu_role"' in lines[i]:
        if '<option value="MANAGER">MANAGER</option>' not in lines[i+2]:
            new_lines.append(lines[i])
            new_lines.append(lines[i+1])
            new_lines.append('                                                                                     <option value="MANAGER">MANAGER</option>\n')
            # The next should be ADMIN
            skip = 0 # Don't skip, let it append naturally
            
    new_lines.append(lines[i])

with open(jsp_path, 'w', encoding='utf-8') as f:
    f.writelines(new_lines)

print("Modal roles fixed.")

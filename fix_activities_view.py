import re

path = 'C:/Program Files/Apache Software Foundation/Tomcat 10.1_Tomcat11/webapps/Fitness Challenge Tracker/views/managerDashboard.jsp'

with open(path, 'r', encoding='utf-8') as f:
    lines = f.readlines()

original_len = len(lines)
new_lines = []
i = 0
actions_th_removed = False
colspan_fixed = False

while i < len(lines):
    line = lines[i]

    # Remove <th>Actions</th> block (spans 2 lines in the activities table only)
    if not actions_th_removed and '<th>Actions' in line:
        # Skip this line and the closing </th> line
        actions_th_removed = True
        i += 1
        # also skip next line if it's just the closing </th>
        if i < len(lines) and '</th>' in lines[i] and '<th>' not in lines[i]:
            i += 1
        continue

    # Fix colspan="7" -> colspan="6" in the activities empty-state only
    if not colspan_fixed and 'colspan="7"' in line:
        line = line.replace('colspan="7"', 'colspan="6"')
        colspan_fixed = True

    new_lines.append(line)
    i += 1

with open(path, 'w', encoding='utf-8') as f:
    f.writelines(new_lines)

print(f'Done. Lines: {original_len} -> {len(new_lines)}')
print(f'Actions th removed: {actions_th_removed}')
print(f'Colspan fixed: {colspan_fixed}')

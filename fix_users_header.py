path = 'C:/Program Files/Apache Software Foundation/Tomcat 10.1_Tomcat11/webapps/Fitness Challenge Tracker/views/managerDashboard.jsp'

with open(path, 'r', encoding='utf-8') as f:
    lines = f.readlines()

# Find the line with <th>Role</th> inside the userTable and add <th>Actions</th> after it
role_th_found = False
for i, line in enumerate(lines):
    if '<th>Role</th>' in line and not role_th_found:
        # Insert <th>Actions</th> right after this line
        indent = '                                                                                '
        lines.insert(i + 1, indent + '<th>Actions</th>\r\n')
        role_th_found = True
        print(f'Inserted Actions th after line {i+1}')
        break

if not role_th_found:
    print('ERROR: <th>Role</th> not found')

with open(path, 'w', encoding='utf-8') as f:
    f.writelines(lines)

print('Done.')

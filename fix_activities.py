import sys

path = 'C:/Program Files/Apache Software Foundation/Tomcat 10.1_Tomcat11/webapps/Fitness Challenge Tracker/views/managerDashboard.jsp'

with open(path, 'r', encoding='utf-8') as f:
    content = f.read()

# The buggy string has a leading space before activities
old = '" activities".equals(view)'
new = '"activities".equals(view)'

if old in content:
    content = content.replace(old, new)
    with open(path, 'w', encoding='utf-8') as f:
        f.write(content)
    print('SUCCESS: Fixed the leading-space typo in activities condition')
else:
    print('NOT FOUND with single quotes. Trying other variants...')
    # Check what's actually there
    idx = content.find('activities".equals')
    if idx >= 0:
        print('Found at index:', idx)
        print('Context:', repr(content[max(0,idx-15):idx+40]))
    else:
        print('activities".equals not found at all')

import os

jsp_path = r"c:\Program Files\Apache Software Foundation\Tomcat 10.1_Tomcat11\webapps\Fitness Challenge Tracker\views\adminDashboard.jsp"

with open(jsp_path, 'r', encoding='utf-8') as f:
    content = f.read()

# Fix the messy HTML I created in the edit modal
broken_snippet = """<select name="role" id="eu_role"
                                                                                    class="form-select">
                                                                                     <option value="MANAGER">MANAGER</option>
                                                                                <select name="role" id="eu_role"
                                                                                    class="form-select">
                                                                                    <option value="USER">USER</option>
                                                                                    <option value="ADMIN">ADMIN</option>
                                                                                </select>"""

correct_snippet = """<select name="role" id="eu_role" class="form-select">
                                                                                    <option value="USER">USER</option>
                                                                                    <option value="MANAGER">MANAGER</option>
                                                                                    <option value="ADMIN">ADMIN</option>
                                                                                </select>"""

# Using a more flexible approach because of whitespace
import re

# Search for the messy part. I'll search for the sequence of tags ignoring indentation.
pattern = r'<select name="role" id="eu_role"\s+class="form-select">\s+<option value="MANAGER">MANAGER</option>\s+<select name="role" id="eu_role"\s+class="form-select">\s+<option value="USER">USER</option>\s+<option value="ADMIN">ADMIN</option>\s+</select>'

if re.search(pattern, content):
    content = re.sub(pattern, correct_snippet, content, count=1)
else:
    # If regex failed, try a line-by-line fix which is safer
    lines = content.splitlines()
    new_lines = []
    i = 0
    while i < len(lines):
        if 'id="eu_role"' in lines[i]:
            # Peek ahead to see if it's the broken mess
            if i + 3 < len(lines) and 'value="MANAGER"' in lines[i+2] and 'id="eu_role"' in lines[i+3]:
                # It's the broken part
                new_lines.append('                                                                                <select name="role" id="eu_role" class="form-select">')
                new_lines.append('                                                                                    <option value="USER">USER</option>')
                new_lines.append('                                                                                    <option value="MANAGER">MANAGER</option>')
                new_lines.append('                                                                                    <option value="ADMIN">ADMIN</option>')
                new_lines.append('                                                                                </select>')
                i += 7 # skip the broken lines
                continue
        new_lines.append(lines[i])
        i += 1
    content = "\n".join(new_lines)

with open(jsp_path, 'w', encoding='utf-8') as f:
    f.write(content)

print("Modal roles cleaned up.")

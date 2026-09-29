with open(r"c:\Program Files\Apache Software Foundation\Tomcat 10.1_Tomcat11\webapps\Fitness Challenge Tracker\views\adminDashboard.jsp", 'r', encoding='utf-8') as f:
    lines = f.readlines()

print("Total lines:", len(lines))
print()
print("=== All openEdit* onclick lines ===")
for i, line in enumerate(lines, 1):
    s = line.strip()
    if 'openEdit' in s and 'onclick' in s:
        print(f"  {i}: {s[:140]}")

print()
print("=== Broken patterns (onclick with .replace inside) ===")
bad = 0
for i, line in enumerate(lines, 1):
    if 'onclick="openEdit' in line and '.replace(' in line:
        print(f"  BROKEN {i}: {line.strip()[:100]}")
        bad += 1
if bad == 0:
    print("  NONE - all clean!")

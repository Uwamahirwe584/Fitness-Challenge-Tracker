import os
base = r"c:\Program Files\Apache Software Foundation\Tomcat 10.1_Tomcat11\webapps\Fitness Challenge Tracker"
jsp_path  = os.path.join(base, "views", "adminDashboard.jsp")
goal_path = os.path.join(base, "goal_btn.txt")
act_path  = os.path.join(base, "act_btn.txt")
nut_path  = os.path.join(base, "nut_btn.txt")

with open(jsp_path,  'r', encoding='utf-8') as f: lines = f.readlines()
with open(goal_path, 'r', encoding='utf-8') as f: goal_repl = f.readlines()
with open(act_path,  'r', encoding='utf-8') as f: act_repl  = f.readlines()
with open(nut_path,  'r', encoding='utf-8') as f: nut_repl  = f.readlines()

print(f"Original lines: {len(lines)}")

# Goal: lines 1059-1080 (0-indexed 1058-1079), inclusive
g_s, g_e = 1058, 1080    # [g_s : g_e] replaces lines 1059..1080
lines[g_s:g_e] = goal_repl
shift1 = len(goal_repl) - (g_e - g_s)
print(f"Goal fix: removed {g_e-g_s} lines, inserted {len(goal_repl)}, net shift={shift1}")

# Activity: lines 1312-1329 (0-indexed 1311-1328) adjusted for shift1
a_s = 1311 + shift1
a_e = 1329 + shift1
lines[a_s:a_e] = act_repl
shift2 = len(act_repl) - (a_e - a_s)
print(f"Activity fix: removed {a_e-a_s} lines, inserted {len(act_repl)}, net shift={shift2}")

# Nutrition: lines 1577-1592 (0-indexed 1576-1591) adjusted for both shifts
n_s = 1576 + shift1 + shift2
n_e = 1592 + shift1 + shift2
lines[n_s:n_e] = nut_repl
shift3 = len(nut_repl) - (n_e - n_s)
print(f"Nutrition fix: removed {n_e-n_s} lines, inserted {len(nut_repl)}, net shift={shift3}")

with open(jsp_path, 'w', encoding='utf-8') as f: f.writelines(lines)
print(f"\nSUCCESS: File saved. New total lines: {len(lines)}")

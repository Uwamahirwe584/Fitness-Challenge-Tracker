import mysql.connector

try:
    conn = mysql.connector.connect(
        host="localhost",
        user="root",
        password="",
        database="fitness_tracker_db"
    )
    cursor = conn.cursor()
    cursor.execute("ALTER TABLE goals ADD COLUMN startdate DATE AFTER current_value")
    conn.commit()
    print("Column 'startdate' added successfully to 'goals' table.")
except mysql.connector.Error as err:
    print(f"Error: {err}")
finally:
    if 'conn' in locals() and conn.is_connected():
        cursor.close()
        conn.close()

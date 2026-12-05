import sqlite3

conn = sqlite3.connect("dev.db")

cursor = conn.cursor()
cursor.execute("INSERT INTO roles (name, value) VALUES (?, ?)", ('CEO', 100))

conn.commit()
conn.close()

print("A new role inserted...")

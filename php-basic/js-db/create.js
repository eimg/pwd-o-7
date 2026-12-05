const Database = require("better-sqlite3");
const db = new Database("dev.db");

const statement = db.prepare("INSERT INTO roles (name, value) VALUES (?, ?)");
statement.run("CFO", 101);

console.log("A new role inserted...");

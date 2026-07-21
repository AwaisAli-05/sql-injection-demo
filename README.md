# SQL Injection Demonstration

> **Educational project by Muhammad Awais — Cybersecurity Student, Pakistan**

A hands-on demonstration of SQL injection attacks and how to prevent them, built with PHP, MySQL, HTML, and CSS. This project shows the difference between a **vulnerable** login system and a **secure** one side by side.

---

## What is SQL Injection?

SQL Injection is one of the most common and dangerous web vulnerabilities (ranked in the **OWASP Top 10**). It happens when user input is directly inserted into a SQL query without sanitization — allowing an attacker to manipulate the query and bypass authentication, steal data, or even delete entire databases.

---

## Project Structure

```
sql-injection-demo/
├── index.html           ← Login page (switch between vulnerable/secure mode)
├── login_vulnerable.php ← ❌ Unsafe backend (raw input in query)
├── login_secure.php     ← ✅ Safe backend (prepared statements)
├── welcome.php          ← Page shown after successful/bypassed login
└── README.md
```

---

## Setup Instructions (XAMPP)

**Requirements:** XAMPP installed with Apache + MySQL running

**1. Clone the repo**
```bash
git clone https://github.com/yourusername/sql-injection-demo
```

**2. Move to XAMPP folder**
```
Copy the project folder to:  C:\xampp\htdocs\sql-injection-demo\
```

**3. Create the database**

Open **phpMyAdmin** → `http://localhost/phpmyadmin` → run this SQL:

```sql
CREATE DATABASE sql_demo;

USE sql_demo;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(50) NOT NULL
);

INSERT INTO users (username, password) VALUES
('admin', 'admin123'),
('awais', 'mypassword'),
('user1', 'pass123');
```

**4. Run the project**

Open your browser and go to:
```
http://localhost/sql-injection-demo/index.html
```

---

## How to Use

### Vulnerable Mode (default)
The form sends data to `login_vulnerable.php` — raw input goes straight into the SQL query.

Try these attack payloads in the Username field:

| Payload | Password | What happens |
|---|---|---|
| `' OR '1'='1` | anything | Bypasses login completely |
| `admin'--` | anything | Password check ignored |
| `' OR 1=1--` | anything | Returns all users |

### Secure Mode
Click the **Secure** button — the same payloads now fail completely because prepared statements treat input as plain text, never as SQL.

---

## Attack vs Defense

| | Vulnerable | Secure |
|---|---|---|
| Input handling | Raw `$_POST` in query string | Stored separately |
| Query method | `$conn->query("... '$input'")` | `prepare()` + `bind_param()` |
| Injection result | Login bypassed | Input treated as literal text |
| Fix | Use prepared statements | Already implemented ✅ |

---

## Key Concept

**Vulnerable query:**
```sql
SELECT * FROM users WHERE username = '' OR '1'='1' AND password = ''
```
`'1'='1'` is always TRUE → the WHERE condition is always met → attacker is logged in.

**Secure query (prepared statement):**
```sql
SELECT * FROM users WHERE username = ?
```
The `?` placeholder means the input is **bound as data**, not interpreted as SQL. The injection string is searched literally as a username — it finds nothing.

---

## What I Learned

- How SQL injection attacks work at the query level
- Why unsanitized input is dangerous
- How prepared statements and parameterized queries prevent injection
- The difference between `query()` and `prepare()` + `bind_param()` in PHP/MySQLi
- OWASP Top 10 vulnerability classification

---

## Tech Stack

`PHP` `MySQL` `HTML5` `CSS3` `XAMPP` `Apache`

---

## Disclaimer

> This project is for **educational purposes only**. The vulnerable code is intentionally insecure to demonstrate attack vectors in a controlled environment. Never use the vulnerable version in any real or production system.

---

### Author
Muhammad Awais

    Cybersecurity Student
    React Frontend Developer

GitHub: https://github.com/AwaisAli-05

linkedin: https://www.linkedin.com/in/muhammad-awais-a48259328/

# EmployeeHub — PHP CRUD API + Frontend

A complete Employee Management System built with PHP, MySQL, and vanilla JavaScript.

## Features
- Full **CRUD** operations (Create, Read, Update, Delete)
- RESTful PHP API with JSON responses
- Proper HTTP status codes (200, 201, 400, 404, 409, 500)
- Input sanitization with `htmlspecialchars` and PDO prepared statements
- Modern frontend dashboard (no frameworks, pure HTML/CSS/JS)
- Real-time search/filter
- Live stats sidebar (total employees, departments)
- Toast notifications

---

## Project Structure
```
employee-crud/
├── config/
│   └── database.php       # PDO DB connection
├── api/
│   └── employees.php      # Single-file REST API (GET, POST, PUT, DELETE)
├── frontend/
│   └── index.html         # Dashboard UI
├── database.sql           # DB schema + sample data
└── README.md
```

---

## Setup Instructions

### 1. Requirements
- XAMPP (or Laragon / any PHP + MySQL environment)
- PHP 7.4+
- MySQL / MariaDB

### 2. Database Setup
1. Open **phpMyAdmin** → go to the **SQL** tab
2. Paste the contents of `database.sql` and click **Go**
3. This creates the `employee_db` database and sample employees

### 3. Place Files
Copy the project folder to your XAMPP `htdocs`:
```
C:/xampp/htdocs/employee-crud/
```

### 4. Configure DB Connection
Open `config/database.php` and update if needed:
```php
private $host     = "localhost";
private $db_name  = "employee_db";
private $username = "root";
private $password = "";   // set your MySQL password if you have one
```

### 5. Run
- Start **Apache** and **MySQL** in XAMPP Control Panel
- Open your browser:
  - **Frontend**: `http://localhost/employee-crud/frontend/index.html`
  - **API directly**: `http://localhost/employee-crud/api/employees.php`

---

## API Endpoints

Base URL: `http://localhost/employee-crud/api/employees.php`

| Method | URL                        | Description         |
|--------|----------------------------|---------------------|
| GET    | `/employees.php`           | Get all employees   |
| GET    | `/employees.php?id=1`      | Get one employee    |
| POST   | `/employees.php`           | Create employee     |
| PUT    | `/employees.php?id=1`      | Update employee     |
| DELETE | `/employees.php?id=1`      | Delete employee     |

### Request Body (POST / PUT)
```json
{
  "name":       "Juan dela Cruz",
  "email":      "juan@company.com",
  "department": "Engineering",
  "position":   "Software Engineer",
  "salary":     55000,
  "hired_at":   "2023-01-15"
}
```

### Sample Responses
**GET all** → `200 OK`
```json
[
  { "id": 1, "name": "Juan dela Cruz", "email": "...", ... }
]
```
**POST** → `201 Created`
```json
{ "message": "Employee created successfully.", "id": 4 }
```
**DELETE** → `200 OK`
```json
{ "message": "Employee deleted successfully." }
```

---

## Tech Stack
| Layer    | Technology         |
|----------|--------------------|
| Backend  | PHP 8 (PDO)        |
| Database | MySQL / MariaDB    |
| Frontend | HTML5, CSS3, JS ES6|
| Testing  | Postman            |

---

*Final Exam Project — PSC 221 Software Engineering*

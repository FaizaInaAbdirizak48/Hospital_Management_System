# Hospital Management System (HMS)

## 1. Project Overview

The Hospital Management System (HMS) is a web-based application developed using PHP and MySQL. It helps manage hospital operations, including patient records, doctors, departments, appointments, rooms, admissions, payments, and system users.

The system provides backend APIs, authentication, authorization, and database management to support secure hospital operations.

## 2. Technologies Used

- PHP
- MySQL
- HTML
- CSS
- JavaScript
- XAMPP
- Apache
- Postman
- Visual Studio Code

## 3. Project Modules

1. Authentication and Authorization
2. Patients Management
3. Doctors Management
4. Departments Management
5. Appointments Management
6. Rooms Management
7. Admissions Management
8. Payments Management
9. Users Management
10. Admin Dashboard

## 4. API Operations

The API supports CRUD operations where applicable:

- **GET:** Retrieve records.
- **POST:** Create new records.
- **PUT:** Update existing records.
- **DELETE:** Remove records.

## 5. Installation and Setup

1. Install XAMPP.
2. Start Apache and MySQL.
3. Copy the project folder into `C:\xampp\htdocs\`.
4. Open phpMyAdmin.
5. Create or import the `hospital_management_system` database using the supplied SQL file.
6. Configure the database connection in `config/database.php`.
7. Open the project in your browser:

   `http://localhost/Hospital_Management_System/`

## 6. API Testing

Postman is used to test the backend API endpoints.

**Base URL:**

`http://localhost/Hospital_Management_System/api/`

The APIs should be tested for successful responses, validation errors, authentication, and authorization.

## 7. Security Features

- Password hashing using PHP `password_hash()`.
- Password verification using `password_verify()`.
- Authentication middleware.
- Role-based authorization.
- Prepared SQL statements to help prevent SQL injection.
- Input validation.
- Password fields excluded from user listing responses.
- Session-based login and logout.
- Five-minute inactivity timeout (pending final verification).

## 8. Project Structure

- `api/` – Backend API endpoints.
- `assets/` – CSS and JavaScript files.
- `config/` – Database configuration.
- `frontend/` – Login, dashboard, and management pages.
- `includes/` – Shared PHP functions.
- `middleware/` – Authentication and authorization.
- `database/` – Database SQL file, if included.

## 9. Developer

**Backend Development:** PHP and MySQL



## 10. Project Structure section.
Hospital_Management_System/
│
├── api/
│   ├── auth/
│   │   ├── login.php
│   │   ├── logout.php
│   │   └── expire.php
│   │
│   ├── patients/
│   ├── doctors/
│   ├── departments/
│   ├── appointments/
│   ├── rooms/
│   ├── admissions/
│   ├── payments/
│   └── users/
│       ├── index.php
│       ├── create.php
│       ├── update.php
│       ├── remove.php
│       └── show.php
│
├── assets/
│   ├── css/
│   │   └── style.css
│   │
│   └── js/
│       ├── login.js
│       ├── dashboard.js
│       └── users.js
│
├── config/
│   └── database.php
│
├── database/
│   └── hospital_management_system.sql
│
├── frontend/
│   ├── index.php
│   ├── register.php
│   ├── forgot_password.php
│   │
│   ├── dashboard/
│   │   └── index.php
│   │
│   └── pages/
│       ├── patients.php
│       ├── doctors.php
│       ├── departments.php
│       ├── appointments.php
│       ├── rooms.php
│       ├── admissions.php
│       ├── payments.php
│       └── users.php
│
├── includes/
│   └── response.php
│
├── middleware/
│   ├── authenticate.php
│   └── authorize.php
│
├── .gitignore
└── README.md


## 11. Project Status

The main backend API modules and management pages have been implemented. Final security testing, integration verification, and submission preparation remain in progress.


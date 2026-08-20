# Doctor Appointment & Hospital Management System

A PHP and MySQL based web application for managing doctor appointments, patients, doctors, hospitals, medical history, and administrative tasks.

The project provides separate areas for **patients/users, doctors, and administrators**, making it easier to manage the different parts of a hospital appointment workflow from one system.

## Main Features

### 👤 Patient / User

- User registration and login
- Book doctor appointments
- Select doctor specialization
- Select hospital
- View appointment history
- Manage profile information
- Change email and password
- View medical history
- Search and view available hospitals
- Receive appointment-related notifications

### 👨‍⚕️ Doctor

- Doctor login
- Doctor dashboard
- Manage appointments
- Check appointment availability
- View and manage patients
- Add patient information
- Edit patient records
- View patient medical history
- Update doctor profile
- Change password
- Forgot/reset password functionality

### 🛠️ Admin

- Admin login
- Dashboard with system information
- Manage doctors
- Add and edit doctor information
- Manage patients/users
- Manage hospitals
- Add and edit hospital information
- Manage doctor specializations
- View appointment history
- Generate reports between selected dates
- View doctor login logs
- View user login logs
- Manage contact messages and unread queries
- Change admin password

## Technologies Used

- **PHP**
- **MySQL / MariaDB**
- **HTML5**
- **CSS3**
- **JavaScript**
- **Bootstrap**
- **jQuery**
- **Font Awesome**
- **AJAX**
- **phpMyAdmin** for database management

## Project Structure

```text
hospital/
│
├── index.php
├── hms.sql
│
├── assets/
│   ├── css/
│   ├── js/
│   ├── images/
│   ├── fonts/
│   └── plugins/
│
├── uploaded_image/
│
└── hms/
    ├── user-login.php
    ├── registration.php
    ├── dashboard.php
    ├── book-appointment.php
    ├── appointment-history.php
    ├── manage-medhistory.php
    ├── view-medhistory.php
    ├── view_hospital.php
    │
    ├── admin/
    │   ├── dashboard.php
    │   ├── manage-doctors.php
    │   ├── manage-users.php
    │   ├── manage-patient.php
    │   ├── manage_hospital.php
    │   ├── add-doctor.php
    │   ├── add_hospital.php
    │   ├── doctor-specilization.php
    │   └── reports
    │
    ├── doctor/
    │   ├── dashboard.php
    │   ├── appointment-history.php
    │   ├── manage-patient.php
    │   ├── add-patient.php
    │   ├── edit-patient.php
    │   └── edit-profile.php
    │
    └── include/
        ├── config.php
        ├── checklogin.php
        ├── header.php
        ├── sidebar.php
        └── footer.php
```

## How the System Works

The application follows a role-based workflow:

```text
Patient/User
     │
     ├── Register / Login
     ├── Search Hospital
     ├── Select Doctor
     ├── Book Appointment
     └── View Medical History

Doctor
     │
     ├── Login
     ├── View Appointments
     ├── Manage Patients
     └── Update Patient Records

Admin
     │
     ├── Manage Doctors
     ├── Manage Patients
     ├── Manage Hospitals
     ├── Manage Specializations
     └── Generate Reports
```

## Database

The project includes the database dump:

```text
hms.sql
```

The database contains tables for areas such as:

- Admin accounts
- Doctors
- Patients/users
- Appointments
- Doctor specializations
- Hospital information
- Medical history
- Login/activity logs
- Contact messages

The included SQL file is designed for **MySQL/MariaDB**.

## Installation

### 1. Install a local PHP environment

You can use:

- XAMPP
- WAMP
- Laragon

Make sure Apache and MySQL/MariaDB are running.

### 2. Copy the project

Place the project inside your web server directory.

For XAMPP:

```text
C:/xampp/htdocs/
```

Example:

```text
C:/xampp/htdocs/hospital/
```

### 3. Create the database

Open phpMyAdmin and create a database named:

```text
hms
```

Import:

```text
hms.sql
```

into the database.

### 4. Configure the database connection

Open:

```text
hms/include/config.php
```

and make sure the database host, username, password, and database name match your local MySQL configuration.

### 5. Start the application

Start Apache and MySQL from XAMPP/WAMP/Laragon.

Then open:

```text
http://localhost/hospital/
```

## Default Login

The included database contains sample credentials for development/testing.

**Do not use the sample credentials in a real production environment.**

Change or remove default accounts before deploying the application publicly.

## Security Notes

Before uploading this project to a public GitHub repository:

- Remove real database credentials.
- Change default passwords.
- Do not commit production credentials.
- Review uploaded files for sensitive information.
- Use prepared statements instead of directly inserting user input into SQL queries.
- Validate and sanitize uploaded files.
- Use secure password hashing such as `password_hash()` instead of storing reversible or weak password formats.
- Consider adding CSRF protection to forms.
- Use HTTPS when deploying the application online.

## Purpose

This project can be used as a **college/project portfolio application** to demonstrate PHP, MySQL, CRUD operations, authentication, appointment management, role-based dashboards, and database-driven web development.

## Author

**Manish Bist**

GitHub: [Manish-Bist](https://github.com/Manish-Bist)

Email: Mnishbist08@gmail.com

---

If you find this project useful, feel free to ⭐ the repository.

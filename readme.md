#  Jirisan Wildlife Observation System

A minimalist PHP-MySQL web application for recording and managing wildlife observations in Jirisan National Park.  
Developed as a course project to demonstrate **CRUD operations**, **role-based access**, and **database management** using native PHP and MySQL.

---

##  Overview

This project allows users to record wildlife sightings, which are then reviewed by park administrators before being published publicly.  
The app demonstrates key backend concepts in a clean, role-driven workflow:

- Observers submit wildlife observations (pending approval)
- Administrators review and approve/reject them
- Public users view approved observations only

---

##  Features

| Feature | Public | Observer | Admin |
|----------|---------|----------|-------|
| View approved observations | ✅ | ✅ | ✅ |
| Submit new observation | ❌ | ✅ | ✅ |
| View personal submissions | ❌ | ✅ | ❌ |
| Approve/reject observations | ❌ | ❌ | ✅ |
| Delete observations | ❌ | ❌ | ✅ |
| Manage species master list | ❌ | ❌ | ✅ |

---

##  Project Structure

```

WildlifeDatabase/
├── config/
│   └── database.php           \# MySQL connection setup
│
├── setup/
│   └── jirisan_wildlife.sql   \# Database schema \& sample data
│
├── public/
│   └── index.php              \# Public homepage – displays approved sightings
│
├── observer/
│   ├── login.php              \# Login page for observers and admins
│   ├── logout.php             \# Logout handler
│   ├── dashboard.php          \# Observer dashboard – personal submissions
│   └── add_observation.php    \# Form to report new wildlife sighting
│
├── admin/
│   ├── admin_dashboard.php    \# Admin panel for moderating all observations
│   └── manage_species.php     \# Species addition \& removal
│
├── includes/
│   ├── session_check.php      \# Session validation helper
│   ├── header.php             \# Common top navigation
│   └── footer.php             \# Common page footer
│
├── css/
│   └── style.css              \# Core styling
│
└── README.md

```

---

##  Setup Instructions

### 1. Database Setup

1. Open your browser and go to `http://localhost/phpmyadmin`
2. Create a new database called **jirisan_wildlife**
3. Import the SQL file located at `setup/jirisan_wildlife.sql`
4. Confirm that the tables `users`, `species`, and `observations` were created successfully

### 2. Configure Database Connection

Edit `config/database.php` to match your local MySQL credentials:

```

<?php
$host = 'localhost';
$dbname = 'jirisan_wildlife';
$username = 'root';
$password = '';  // Adjust if you set a MySQL password
?>
```

### 3. Project Access

- Public view: `http://localhost/jirisan_project/public/index.php`
- Observer/Admin login: `http://localhost/jirisan_project/observer/login.php`

---

##  Default Login Accounts

| Role | Username | Password |
|------|-----------|-----------|
| Administrator | admin | admin123 |
| Observer | observer1 | pass123 |
| Observer | observer2 | pass123 |

---

##  Core Functionality

- **Create:** Observers add new observation (status = pending)
- **Read:** Admins and public view approved reports
- **Update:** Admins approve/reject submissions
- **Delete:** Admins can remove records or species

Database relationships are defined as:
- `users.id` → `observations.user_id`
- `species.id` → `observations.species_id`

---
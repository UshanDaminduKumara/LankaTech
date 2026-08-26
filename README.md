# **LankaTech Admin Portal & Website 🎓**

A comprehensive educational management system featuring a public-facing website and a dynamic, Single Page Application (SPA) admin dashboard. Built with Object-Oriented PHP (OOP) and AJAX, the admin system allows administrators to manage courses, instructors, student applications, and system users seamlessly without page reloads.

## 🎥 Demo Video

[![Watch the video](https://youtu.be/dYr88uMk9Hw.jpg)](https://youtu.be/dYr88uMk9Hw)

## **🚀 Features**

* **SPA Architecture:** Seamless navigation and CRUD operations in the dashboard using jQuery AJAX.  
* **OOP Backend:** Secure, modular database interactions using PHP Data Objects (PDO) and prepared statements.  
* **Dynamic Dashboard:** Real-time KPI tracking and data visualization using Chart.js.  
* **Interactive DataTables:** Fast, searchable, and paginated tables for managing large datasets.  
* **Separation of Concerns:** Distinct directories for the public website (webside) and the admin portal (dashboard).

## **🛠️ Tech Stack**

* **Backend:** PHP 8 (OOP, PDO), MySQL  
* **Frontend:** HTML5, CSS3, JavaScript (jQuery, AJAX)  
* **Libraries:** Bootstrap 5, DataTables, Chart.js, SweetAlert2, FontAwesome 6

## **📂 Folder Structure**

lankatech/  
│  
├── dashboard/                  \# Secure Admin Dashboard Application  
│   ├── ajax/                   \# AJAX endpoints connecting frontend to backend classes  
│   ├── assets/                 \# Static dashboard files (CSS, JS, images)  
│   ├── classes/                \# OOP PHP Classes (Course, Instructor, Student, User, Dashboard)  
│   ├── config/                 \# Database configuration (Database.php)  
│   ├── includes/               \# Reusable dashboard UI components (header, footer, sidebar)  
│   ├── views/                  \# UI modules loaded dynamically into the dashboard via AJAX  
│   ├── index.php               \# Main application shell (SPA container)  
│   ├── login.php               \# System login page  
│   └── logout.php              \# Session termination script  
│  
├── db/                         \# Database Exports  
│   └── lankatech\_db.sql        \# Contains the database schema and sample data  
│  
└── webside/                    \# Public-Facing Frontend Website  
    ├── classes/                \# OOP classes for frontend operations  
    ├── includes/               \# Reusable website UI components  
    ├── ajax\_register.php       \# Handles student application form submissions  
    └── index.php               \# Public landing page and course catalog

## **⚙️ Setup & Installation**

1. **Clone the Repository:** Place the lankatech folder into your local server directory (e.g., htdocs for XAMPP or www for WAMP).  
2. **Database Configuration:**  
   * Navigate to the db/ folder.  
   * Import the lankatech\_db.sql file into your MySQL database (e.g., via phpMyAdmin).  
   * Open dashboard/config/Database.php and update the database credentials (host, dbname, username, password) to match your local environment.  
3. **Run the Application:**  
   * **Public Website:** Access via http://localhost/lankatech/webside/  
   * **Admin Dashboard:** Access via http://localhost/lankatech/dashboard/  
4. **Default Admin Login:**  
   * **Username:** admin  
   * **Password:** admin

## **🚧 Roadmap & Upcoming Updates**

This project is actively being improved. The following updates are pending in the next iteration:

* **Authentication Upgrade:** Transition the current hardcoded admin login to query the users database table with secure password hashing (password\_verify).  
* **Dashboard Enhancements:** Add advanced filtering for the Chart.js visualizations and integrate actual revenue calculations once the payment tables are structured.
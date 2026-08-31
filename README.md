# Hostel Management System (HMS)

The Hostel Management System (HMS) is a web-based application developed to automate and streamline the management of hostel operations at Ravenshaw University. The system replaces traditional paper-based processes with an efficient, secure, and user-friendly online portal. It provides a unified digital platform for three distinct types of users: Students, Wardens, and Mess Managers.

## 🚀 Features

### Student Portal
*   **Registration & Tracking:** Register for hostel accommodation and track application status.
*   **Hostel Life Management:** Apply for leave, submit complaints with photo evidence, and view notice board updates.
*   **Mess Operations:** Set daily meal preferences (Breakfast/Lunch/Dinner) and view itemized monthly mess bills.

### Warden Portal (Admin)
*   **Application Management:** Review student applications, verify uploaded documents, and assign rooms from available inventory.
*   **Student Administration:** Import student records via CSV, approve or reject leave requests, and publish notices.
*   **Operations & Billing:** Manage and reply to student complaints, and generate monthly mess bills.

### Mess Manager Portal
*   **Menu & Pricing:** Publish daily mess menus and configure per-meal prices used for bill generation.
*   **Preference Tracking:** Monitor student-submitted meal preferences filtered by date and meal type.

## 🛠️ Technology Stack

*   **Backend:** PHP 8.2
*   **Database:** MySQL/MariaDB 10.4
*   **Database Access:** PDO (PHP Data Objects) with Prepared Statements for secure data handling.
*   **Frontend:** HTML5, CSS3, Bootstrap 5.3, and Bootstrap Icons
*   **Server:** Apache 2.4

## 📋 Prerequisites

*   A local development environment such as XAMPP v3.3 installed on Windows.

## ⚙️ Installation & Setup

1.  **Clone the Repository:** Download the project files and place the root directory into your XAMPP `htdocs` folder.
2.  **Start Services:** Open the XAMPP Control Panel and start the Apache and MySQL modules.
3.  **Configure the Database:** 
    *   Open phpMyAdmin (usually `http://localhost/phpmyadmin`).
    *   Create a new database named `hms_db`.
    *   Import the `schema.sql` file (or the `.sql` export inside the `/database/` folder) to set up the tables and seed data.
    *   Ensure your database connection settings in `config/db.php` match your local setup.
4.  **Launch the Application:** Open your web browser and navigate to `http://localhost/YOUR_FOLDER_NAME/index.php` to access the main landing page.

## 📁 Project Structure

*   `/assets/`: Contains CSS, JavaScript, and image files.
*   `/auth/`: Holds the login and logout scripts for all users.
*   `/config/`: Contains the PDO database connection settings (`db.php`).
*   `/core/`: Contains session authentication guards to protect pages.
*   `/database/`: Contains exported database backups.
*   `/includes/`: Shared files like headers and footers used across the application.
*   `/mess_manager/`: Dedicated folder for the mess manager portal.
*   `/student/`: Dedicated folder for the student portal and dashboard.
*   `/warden/`: Dedicated folder for the warden admin portal.
*   `/uploads/`: Uses file-based storage for student photos, guardian photos, fee receipts, and complaint evidence.
*   `*.csv files`: Sample data files (`extended_students_data.csv`, `new_students_data.csv`, `students_21_to_40.csv`) for testing the student bulk import feature.
*   `index.php`: The main landing page of the application.
*   `schema.sql`: The primary database schema export file.

## 👥 Authors

Developed by the Information Technology Management (ITM) project team at Ravenshaw University:
*   Sunaram Munda
*   Sibani Sahu
*   Puja Das
*   Krishna Tripathy
*   Swatik Sekhar Patra

**Project Guide:** Mr. Srikant Kumar Bej

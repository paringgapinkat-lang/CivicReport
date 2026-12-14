# CivicReport

**A Web-Based Public Infrastructure Complaint and Tracking System**

CivicReport is a web-based information system designed to help citizens submit public infrastructure complaints and enable government administrators to manage, monitor, and track reported issues.

## Features

### Citizen
- User registration and login.
- Submit infrastructure complaints.
- Select complaint categories.
- Provide location and issue descriptions.
- Receive a unique Report ID.
- Track complaint status.

### Administrator
- Admin dashboard.
- View submitted complaints.
- Verify and update complaint status.
- Add administrative notes.
- Manage user accounts and roles.

## Complaint Categories

- Road Damage
- Streetlight
- Drainage
- Public Facility
- Other

## Technology Stack

- PHP (Native)
- MySQL
- HTML
- CSS
- JavaScript
- XAMPP

## Installation

1. Clone or download this repository.
2. Place the project folder inside the XAMPP `htdocs` directory.
3. Create a MySQL database.
4. Import `database.sql` using phpMyAdmin.
5. Copy `config/database.example.php` and rename the copy to `database.php`.
6. Update the database credentials in `config/database.php`.
7. Start Apache and MySQL from XAMPP.
8. Open `http://localhost/CivicReport/` in your browser.

## Live Demo

https://civicreport.xo.je/

## Project Purpose

CivicReport aims to improve the management of public infrastructure complaints by providing a centralized platform for reporting, monitoring, and administrative follow-up.

## Future Improvements

- Complaint photo uploads.
- Automated notifications.
- Complaint status history.
- Department assignment.
- Improved accountability and reporting.

## License

This project was developed for academic purposes.

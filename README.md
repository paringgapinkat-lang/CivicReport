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

## Project Structure

CivicReport/
├── admin/
│   ├── dashboard.php
│   ├── update-status.php
│   └── users.php
├── assets/
│   └── css/
├── citizen/
├── config/
│   └── database.example.php
├── includes/
├── database.sql
├── index.php
├── login.php
├── logout.php
└── register.php

## Installation

1. Clone or download this repository.
2. Place the project folder inside the XAMPP `htdocs` directory.
3. Start Apache and MySQL from the XAMPP Control Panel.
4. Open phpMyAdmin and import the `database.sql` file. This will automatically create the `civicreport_db` database and its tables.
5. Navigate to the `config` folder.
6. Copy `database.example.php` and rename the copied file to `database.php`.
7. Update the database credentials in `config/database.php` according to your local MySQL configuration.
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

CIVICREPORT - PHP NATIVE MVP
1. Extract folder CivicReport into C:\xampp\htdocs\
2. Start Apache and MySQL in XAMPP.
3. Open http://localhost/phpmyadmin and import database.sql.
4. Check config/database.php. Default XAMPP credentials are often root with blank password.
5. Open http://localhost/CivicReport/register.php and create an account.
6. To make that account an admin, open phpMyAdmin > civicreport_db > SQL and run:
   UPDATE users SET role='admin' WHERE email='your-email@example.com';
   Replace with your registered email.
7. Open http://localhost/CivicReport/
This is an academic local MVP. Add CSRF protection, HTTPS, stronger access controls and security review before any public deployment.

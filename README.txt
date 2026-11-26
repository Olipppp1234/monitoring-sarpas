Fuel Terminal Parepare - Stock Monitoring (PHP + MySQL)
-------------------------------------------------------

How to install:
1. Copy the project folder to your PHP webserver document root (e.g., htdocs or www).
2. Edit config.php and set DB credentials if MySQL root password is not empty.
3. In your browser run: http://your-server/setup.php
   This will create database, tables and a default admin user:
   Username: admin
   Password: admin123
4. After setup, delete setup.php for security.
5. Open login.php to sign in.

Features included:
- Login / Logout (users table)
- CRUD for items (name, category, quantity, unit, date_in)
- Sidebar navigation
- Print/Cetak daftar barang (print only the list)
- Simple search on dashboard

Security notes:
- Change the default admin password immediately.
- This is a minimal starter project. For production, enable HTTPS, use stronger access controls, and sanitize/validate inputs further.


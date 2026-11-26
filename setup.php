<?php
// setup.php - Run once in browser or CLI to create DB + tables and an admin user.
// Usage: place this file in project root and open http://your-server/setup.php
$host = 'localhost';
$user = 'root';
$pass = ''; // set your MySQL root password if any
$dbname = 'fuel_terminal';

$conn = new mysqli($host, $user, $pass);
if ($conn->connect_error) die('Connection failed: ' . $conn->connect_error);

if (!$conn->query("CREATE DATABASE IF NOT EXISTS `{$dbname}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci")) {
    die('Error creating database: ' . $conn->error);
}

$conn->select_db($dbname);

// items table
$sql_items = "CREATE TABLE IF NOT EXISTS items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    category VARCHAR(100) NOT NULL,
    quantity INT NOT NULL DEFAULT 0,
    unit VARCHAR(50) NOT NULL,
    date_in DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
if (!$conn->query($sql_items)) die('Error creating items table: ' . $conn->error);

// users table
$sql_users = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    fullname VARCHAR(150) DEFAULT 'Administrator',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
if (!$conn->query($sql_users)) die('Error creating users table: ' . $conn->error);

// insert default admin if not exists
$adminUser = 'admin';
$adminPass = 'admin123'; // change this after first login
$check = $conn->prepare('SELECT id FROM users WHERE username = ?');
$check->bind_param('s', $adminUser);
$check->execute();
$check->store_result();
if ($check->num_rows === 0) {
    $hash = password_hash($adminPass, PASSWORD_DEFAULT);
    $ins = $conn->prepare('INSERT INTO users (username, password, fullname) VALUES (?, ?, ?)');
    $fullname = 'Admin';
    $ins->bind_param('sss', $adminUser, $hash, $fullname);
    $ins->execute();
    echo "Default admin created. Username: admin | Password: admin123<br>\nPlease change the password after first login.<br>\n";
} else {
    echo "Admin user already exists.<br>\n";
}

echo "Setup complete. Delete setup.php after successful installation for security.<br>\n";
$conn->close();

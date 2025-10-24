<?php
// db.php
$DB_HOST = getenv('DB_HOST') ?: 'localhost';
$DB_USER = getenv('DB_USER') ?: 'root';
$DB_PASS = getenv('DB_PASS') ?: '';
$DB_NAME = getenv('DB_NAME') ?: 'events_city';

$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS);
if ($mysqli->connect_errno) { die('Failed to connect to MySQL: ' . $mysqli->connect_error); }

$mysqli->query("CREATE DATABASE IF NOT EXISTS `$DB_NAME` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
$mysqli->select_db($DB_NAME);

$mysqli->query("CREATE TABLE IF NOT EXISTS users (id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(50) UNIQUE NOT NULL, password VARCHAR(255) NOT NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
$mysqli->query("CREATE TABLE IF NOT EXISTS events (id INT AUTO_INCREMENT PRIMARY KEY, title VARCHAR(255) NOT NULL, description TEXT NOT NULL, category VARCHAR(100) NOT NULL, location VARCHAR(255) NOT NULL, event_date DATE NOT NULL, image VARCHAR(255) DEFAULT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$res = $mysqli->query("SELECT COUNT(*) AS c FROM users WHERE username='admin'");
$row = $res ? $res->fetch_assoc() : ['c'=>0];
if (intval($row['c']) === 0) {
  $hash = password_hash('admin', PASSWORD_DEFAULT);
  $stmt = $mysqli->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
  $u = 'admin';
  $stmt->bind_param('ss', $u, $hash);
  $stmt->execute();
  $stmt->close();
}
function h($s){ return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
?>

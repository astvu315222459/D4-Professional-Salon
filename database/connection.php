<?php
/**
 * File: database/connection.php
 * Description: Creates a single MySQLi database connection that is
 *              reused by every page in the project.
 *
 * IMPORTANT: Update the constants below to match your local server
 * (XAMPP / WAMP / Live Hosting) database credentials.
 */

// ---------------- DATABASE CONFIGURATION ----------------
define('DB_HOST', 'localhost');     // Database host
define('DB_USER', 'root');          // Database username
define('DB_PASS', '');              // Database password
define('DB_NAME', 'd4_salon');      // Database name
// ----------------------------------------------------------

// Create connection using MySQLi (object-oriented style)
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection and stop the script with a friendly message on failure
if ($conn->connect_error) {
    die('Database Connection Failed: ' . $conn->connect_error);
}

// Set charset to avoid encoding issues
$conn->set_charset('utf8mb4');
?>

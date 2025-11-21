<?php
// Database connection settings
$host = "localhost"; // server name
$user = "root"; // default XAMPP username
$pass = ""; // default XAMPP password is empty
$db = "crud_demo"; // the database we created
// Try to connect to the MySQL database

$conn = mysqli_connect($host, $user, $pass, $db);
// If connection fails, stop the script and show an error
if (!$conn) {
die("Connection failed: " . mysqli_connect_error());
}
?>
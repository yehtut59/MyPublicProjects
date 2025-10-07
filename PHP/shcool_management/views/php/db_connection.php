<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "school_management";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

return $conn;
?>
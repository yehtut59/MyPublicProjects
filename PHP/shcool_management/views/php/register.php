<?php

include 'db_connection.php';
$username = $_POST['name'];
$password = $_POST['password'];
$email = $_POST['email'];


// Check if the username and password are empty
if (empty($username) || empty($password)) {
    echo "Username and password cannot be empty.";
    exit();
}
// Prepare and bind
$sql = "INSERT INTO users (name, pass, email) VALUES ('$username', '$password' , '$email');";
$result = mysqli_query($conn, $sql);

if($result === false) {
    echo "Error: " . mysqli_error($conn);
    exit();
}
else{
    include '../html/login.html';
   
}
?>
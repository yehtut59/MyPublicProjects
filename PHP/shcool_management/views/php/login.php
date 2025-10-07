<?php
    
    session_start();
    include 'db_connection.php';
    $username = $_POST['name'];
    $password = $_POST['password'];


    // Check if the username and password are empty
    if (empty($username) || empty($password)) {
        echo "Username and password cannot be empty.";
        exit();
    }
    // Prepare and bind
    $sql = "SELECT * FROM users WHERE name = '$username' AND pass = '$password';";
    
    $result = mysqli_query($conn, $sql);

    
    if ($result === false) {
        echo "Error: " . mysqli_error($conn);
        exit();
    }
    else{
        $_SESSION['username'] = $username;
        $_SESSION['password'] = $password;
        // include '../html/home.php';
        header("Location: ../html/home.php");
    }
    // Check if the query was successful
    // Execute the statement
   
?>
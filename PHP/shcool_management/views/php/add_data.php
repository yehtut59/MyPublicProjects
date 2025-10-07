<?php
    include 'db_connection.php';

    $type = $_POST['type'];

    if ($type == 'student'){
        $name = $_POST['name'];
        $contact = $_POST['contact'];
        $address = $_POST['address'];
        $email = $_POST['email'];
        $gender = $_POST['gender'];

        if (empty($name) || empty($contact) || empty($address) || empty($email) || empty($gender)) {
            echo "<script>alert('All fields are required');
            window.location.href = '../html/add_student.html';</script>";
            exit();
        }

        $sql = "INSERT INTO student (name, contact, address, email, gender) VALUES ('$name', '$contact' , '$address', '$email', '$gender'); ";
        $result = mysqli_query($conn, $sql);
        if ($result != false) {
            echo "<script>;
            window.location.href = '../html/student.php';</script>";
        }
    }
    else if ($type == 'teacher'){
        $name = $_POST['name'];
        $contact = $_POST['contact'];
        $address = $_POST['address'];
        $email = $_POST['email'];
        $gender = $_POST['gender'];

        if (empty($name) || empty($contact) || empty($address) || empty($email) || empty($gender)) {
            echo "<script>alert('All fields are required');
            window.location.href = '../html/add_teacher.html';</script>";
            exit();
        }

        $sql = "INSERT INTO teacher (name, contact, address, email, gender) VALUES ('$name', '$contact' , '$address', '$email', '$gender'); ";
        $result = mysqli_query($conn, $sql);
        if ($result != false) {
            echo "<script>;
            window.location.href = '../html/teacher.php';</script>";
        }
    }
    else if ($type == 'subjects'){
        $name = $_POST['name'];
        $short_name = $_POST['short_name'];

        if (empty($name) || empty($short_name)) {
            echo "<script>alert('All fields are required');
            window.location.href = '../html/add_subject.html';</script>";
            exit();
        }
        $sql = "INSERT INTO subjects (name, short_name) VALUES ('$name', '$short_name'); ";
        $result = mysqli_query($conn, $sql);
        if ($result != false) {
            echo "<script>;
            window.location.href = '../html/subjects.php';</script>";
        }
    }

?>
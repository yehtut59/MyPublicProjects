<?php
    $type = $_POST['type'];

    include 'db_connection.php';

    if ($type == 'student'){
        $id = $_POST['student_id'];
        $name = $_POST['name'];
        $contact = $_POST['contact'];
        $address = $_POST['address'];
        $email = $_POST['email'];
        $gender = $_POST['gender'];

        $sql = "UPDATE student SET name = '$name', contact = '$contact', address = '$address', email = '$email', gender = '$gender' WHERE id = '$id';";
        $result = mysqli_query($conn, $sql);
        echo "<script>
        window.location.href = '../html/student.php';</script>";
    }
    else if ($type == 'teacher'){
        $id = $_POST['teacher_id'];
        $name = $_POST['name'];
        $contact = $_POST['contact'];
        $address = $_POST['address'];
        $email = $_POST['email'];
        $gender = $_POST['gender'];

        $sql = "UPDATE teacher SET name = '$name', contact = '$contact', address = '$address', email = '$email', gender = '$gender' WHERE id = '$id';";
        $result = mysqli_query($conn, $sql);
        echo "<script>
        window.location.href = '../html/teacher.php';</script>";
    }
    else if ($type == 'subjects'){
        $id = $_POST['subject_id'];
        $name = $_POST['name'];
        $short_name = $_POST['short_name'];

        $sql = "UPDATE subjects SET name = '$name', short_name = '$short_name' WHERE id = '$id';";
        $result = mysqli_query($conn, $sql);
        echo "<script>
        window.location.href = '../html/subjects.php';</script>";
    }
?>
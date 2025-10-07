<?php
    include 'db_connection.php';

    $type = $_GET['type'];
    echo $type;
    if ($type == 'student'){
        echo $_GET['student_id'];
        $id = $_GET['student_id'];
        
        $sql = "DELETE FROM student WHERE id = '$id';";
        $result = mysqli_query($conn, $sql);
        echo "<script>
        window.location.href = '../html/student.php';</script>";
    }
    else if ($type == 'teacher'){
        $id = $_GET['teacher_id'];
        $sql = "DELETE FROM teacher WHERE id = '$id';";
        $result = mysqli_query($conn, $sql);
        echo "<script>
        window.location.href = '../html/teacher.php';</script>";
    }
    else if ($type == 'subjects'){
        $id = $_GET['subject_id'];
        $sql = "DELETE FROM subjects WHERE id = '$id';";
        $result = mysqli_query($conn, $sql);
        echo "<script>
        window.location.href = '../html/subjects.php';</script>";
    }


?>
function cancelAdd(type) {

    if (type == 'student') {
        window.location.href = "../html/student.php";
    }
    else if (type == 'teacher') {
        window.location.href = "../html/teacher.php";
    } else if (type == 'subjects') {
        window.location.href = "../html/subjects.php";
    }
}
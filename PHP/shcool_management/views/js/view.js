function addStudent(type) {
    console.log('Hello');
    // window.open('../html/add_student.html', '_blank');
    if (type == 'student') {
        window.location.href = '../html/add_student.html';
    } else if (type == 'teacher') {
        window.location.href = '../html/add_teacher.html';
    } else if (type == 'subjects') {
        window.location.href = '../html/add_subjects.html';
    }
}

function deleteStudent(id,type) {
    window.location.href = '../php/delete_data.php?id=' + encodeURIComponent(id)+ '&type=' + encodeURIComponent(type);
}

function toEditView(id,type){
    window.location.href = '../html/edit_view.php?id=' + encodeURIComponent(id)+ '&type=' + encodeURIComponent(type);
}


function toTableView(type){
    window.location.href = '../html/' + type + '.php';
}
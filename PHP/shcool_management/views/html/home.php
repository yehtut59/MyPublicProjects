<!DOCTYPE html>
<html>

    <head>
        <title>Register</title>
        <link rel="stylesheet" href="../css/bootstrap/css/bootstrap.min.css">
        <link rel="stylesheet" href="../css/main.css">
        <script src="../js/view.js"></script>
    </head>

    <body>
        <div class="header">
            <h1>YHS School</h1>
        </div>
        <div style="display: flex;flex-wrap: nowrap;">
            <div class="sidebar">
                <div class="container">
                    <div class="row">
                        <!-- Sidebar -->
                        
                        <a class="p-3 sidebardiv" href="home.php">Home</a>
                        <a class="mt-4 p-3 sidebardiv" href="student.php">Students</a>
                        <a class="mt-4 p-3 sidebardiv" href="teacher.php">Teachers</a>
                        
                        <a class="mt-4 p-3 sidebardiv" href="subjects.php">Subjects</a>
                        <a class="mt-4 p-3 sidebardiv" href="about.php">About</a>
            
                        <!-- Main content placeholder -->
                        <!-- <main class="col-md-10 ms-sm-auto px-4 py-4">
                            <h1>Welcome to YHS School System</h1>
                            <p>Select an option from the sidebar to get started.</p>
                        </main> -->
                    </div>
                </div>
            </div>
            <div class="w-100">
                
                <div class="row mt-5">
                    <div class="col-4">
                        <div class="home_popup" onclick="toTableView('student')" style="background-color:rgb(146, 146, 146);">
                            <br/>
                            <h1><?php
                                    include '../php/db_connection.php';
                                    $stmt = $conn->prepare("SELECT * FROM student");
                                    $stmt->execute();
                                    $result = $stmt->get_result();
                                    echo $result->num_rows;
                                ?>
                            </h1>
                            <h1>Students</h1><i class="bi bi-mortarboard"></i>
                            
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="home_popup" onclick="toTableView('teacher')" style="background-color:rgb(255, 253, 147);">
                        <br/>
                            <h1><?php
                                    include '../php/db_connection.php';
                                    $stmt = $conn->prepare("SELECT * FROM teacher");
                                    $stmt->execute();
                                    $result = $stmt->get_result();
                                    echo $result->num_rows;
                                ?>
                            </h1>
                            <h1>Teachers</h1>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="home_popup" onclick="toTableView('subjects')" style="background-color:rgb(33, 129, 226);">
                        <br/>
                            <h1 class="text"><?php
                                    include '../php/db_connection.php';
                                    $stmt = $conn->prepare("SELECT * FROM subjects");
                                    $stmt->execute();
                                    $result = $stmt->get_result();
                                    echo $result->num_rows;
                                ?>
                            </h1>
                            <h1>Subjects</h1>
                        </div>
                    </div>
                </div>
                <br/>
                <hr/>
                <br/>

                <div class="row mt-5 text-center">
                                   
                    <div class="col-3"></div>
                    
                    <div class="col-6" style=" padding: 10px; text-align: center; margin-top: 20px;">
                        <p><strong>Contact Us:</strong></p>
                        <p>YHS School System</p>
                        <p>Email: contact@schoolmanagement.com</p>
                        <p>Phone: +1-234-567-890</p>
                        <p>Address: 123 School Lane, Education City, Country</p>
                    </div>

                    <div class="col-3"></div>

                   
                </div>

                

            </div>
        </div>
        
        
    </body>

    <footer>

    </footer>
</html>
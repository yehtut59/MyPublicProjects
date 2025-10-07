<!DOCTYPE html>
<html>

    <head>
        <title>Subjects</title>
        <link rel="stylesheet" href="../css/bootstrap/css/bootstrap.min.css">
        <link rel="stylesheet" href="../css/main.css">
        <script src="../js/view.js"></script>
    </head>
    <body>
        <div class="header">
            <h1>YHS School</h1>
        </div>
        <form method="POST">
            <input type="hidden" name="type" value="subjects" />
            <div style="display: flex;flex-wrap: nowrap;">
                <div class="sidebar">
                    <div class="container">
                        <div class="row">
                            <!-- Sidebar -->
                            <a class="p-3 sidebardiv" href="home.php">Home</a>
                            <a class="mt-4 p-3 sidebardiv" href="student.php">Students</a>
                            <a class="mt-4 p-3 sidebardiv" href="teacher.php">Teachers</a>
                            
                            <a class="mt-4 p-3 sidebardiv" href="subjects.php">Subjects</a>
                            <a class="mt-4 p-3 sidebardiv" href="about.html">About</a>
        
                        </div>
                    </div>
                </div>
                <div class="w-100">
                    <div class="row">
                        
                        <div class="col-10 pt-5 text-start px-5 align-middle ">
                            <h2>Subjects List</h2>
                        </div>
                        <div class="col-1"></div>
                    </div>
                    <hr/>

                    <div class="row">
                        
                        <div class="col-3 float-center align-middle px-5">
                        <input type="text" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>" class="searchbar" name="name" placeholder="Enter subject name....">
                        </div>
                        <div class="col-3">
                            <button type="submit" class="btn btn-primary float-start hbtn" >
                                Search
                            </button>
                        </div>
                        <div class="col-6">
                            <button name="delete" class="btn btn-danger float-end hbtn" >
                                Delete Subjects
                            </button> 

                            <button type="button" onclick="addStudent('subjects')" class="btn btn-primary float-end hbtn" >
                                + Add Subjects
                            </button>

                            
                        </div>
                    </div>
                    <br/>
                    <div>
                        
                        <div class="card shadow rounded-4">
                            <div class="card-body p-4">
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle text-center">
                                        <thead class="table-dark">
                                            <tr>
                                                <th scope="col"></th>
                                                <th scope="col">ID</th>
                                                <th scope="col">Name</th>
                                                <th scope="col">Short Name</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php
                                                include '../php/db_connection.php';
                                                if (isset($_POST['delete'])) {
                                                    
                                                    header("Location: ../php/delete_data.php?subject_id=" . $_POST['subject_id'] . "&type=subjects");

                                                }
                                                if (isset($_POST['name'])) {
                                                    $search = $_POST['name'];
                                                   
                                                    $sql = "SELECT * FROM subjects WHERE name LIKE '%".$search."%'";
                                                    $stmt =  mysqli_query($conn, $sql);;
                                                }
                                                else {
                                                    $sql = "SELECT * FROM subjects";
                                                    $stmt =  mysqli_query($conn, $sql);;
                                                }
                                                
                                                // $stmt->execute();
                                                // $result = $stmt->get_result();

                                                $result = $stmt;
                                                if ($result->num_rows > 0) {
                                                    while($row = $result->fetch_assoc()) {
                                                        echo "<tr >
                                                                <td><input type='checkbox' name='subject_id' value='" . $row["id"] . "'/></td>
                                                                <td onclick=\"toEditView(" . $row["id"] . ", 'subjects')\">" . $row["id"] . "</td>
                                                                <td onclick=\"toEditView(" . $row["id"] . ", 'subjects')\">" . $row["name"] . "</td>
                                                                <td onclick=\"toEditView(" . $row["id"] . ", 'subjects')\">" . $row["short_name"] . "</td>
                                                            
                                                            </tr>";
                                                    }
                                                
                                                }
                                                else{
                                                    echo "<tr>
                                                                <td><input type='checkbox'/></td>
                                                                <td></td>
                                                                <td></td>
                                                                <td></td>
                                                            </tr>";
                                                }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr />
                </div>
            </div>
        </form>
        
        
        
    </body>
</html>
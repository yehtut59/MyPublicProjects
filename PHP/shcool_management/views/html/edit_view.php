<!DOCTYPE html>
<html>

    <head>
        <title>Edit View</title>
        <link rel="stylesheet" href="../css/bootstrap/css/bootstrap.min.css">
        <link rel="stylesheet" href="../css/main.css">
        <script src="../js/add.js"></script>
    </head>

    <body>
        <div class="header">
            <h1>YHS School</h1>
        </div>
        <form action="../php/update_data.php" method="post">
            
            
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
        
                        </div>
                    </div>
                </div>
                <?php if ($_GET['type'] == 'student'): ?>
                    <input type="hidden" name="type" value="student"/>
                    <?php
                        include '../php/db_connection.php';
                        $id = $_GET['id'];
                        $sql = "SELECT * FROM `student` WHERE `id` = '$id'";
                        $result = $conn->query($sql);
                        $row = $result->fetch_assoc();
                    ?>
                    <div class="w-100">
                        <div class="row">
                            
                            <div class="col-10 pt-5 text-start px-5 align-middle ">
                                <h2>Student Edit</h2>
                            </div>
                            <div class="col-1"></div>
                        </div>
                        <hr/>
                        <div class="row">
                            <div class="col-1"></div>
                            <div class="col-10">
                                <div class="card">
                                    <div class="card-body p-4">
                                        <form>
                                            <div class="mb-3">
                                                <input type="hidden" name="student_id" value="<?php echo $row['id']; ?>">
                                                <label for="name" class="form-label">Name</label>
                                                <input type="text" class="form-control" name="name" value="<?php echo $row['name']?>" placeholder="Enter student name....">
                                            </div>
                                            <div class="mb-3">
                                                <label for="email" class="form-label">Email address</label>
                                                <input type="email" class="form-control" name="email" value="<?php echo $row['email']?>" placeholder="Enter student email....">
                                            </div>
                                            <div class="mb-3">
                                                <label for="phone" class="form-label">Phone</label>
                                                <input type="text" class="form-control" name="contact" value="<?php echo $row['contact']?>" placeholder="Enter student phone....">
                                            </div>
                                            <div class="mb-3">
                                                <label for="address" class="form-label">Address</label>
                                                <input type="text" class="form-control" name="address" value="<?php echo $row['address']?>" placeholder="Enter student address....">
                                            </div>
                                            <div class="mb-3">
                                                <label for="gender" class="form-label">Gender</label>
                                                <select name="gender" class="form-select" value="<?php echo $row['gender']?>">
                                                    <option value="male">Male</option>
                                                    <option value="female">Female</option>
                                                </select>
                                            </div>
                            </div>
                            <div class="col-1"></div>
                        </div>
                        <div class="row">
                            <div class="col-1"></div>
                            <div class="col-10">
                                <button type="submit" class="btn btn-primary float-start hbtn" >Update</button>
                                <button type="button" onclick="cancelAdd('student')" class="btn btn-danger float-start hbtn" >Cancel</button>
                            </div>
                            <div class="col-1"></div>
                        <hr/>
                    </div>
                <?php elseif($_GET['type'] == 'teacher'): ?>
                    <input type="hidden" name="type" value="teacher"/>
                    <?php
                        include '../php/db_connection.php';
                        $id = $_GET['id'];
                        $sql = "SELECT * FROM `teacher` WHERE `id` = '$id'";
                        $result = $conn->query($sql);
                        $row = $result->fetch_assoc();
                    ?>
                    <div class="w-100">
                    <div class="row">
                        
                        <div class="col-10 pt-5 text-start px-5 align-middle ">
                            <h2>Teacher Edit</h2>
                        </div>
                        <div class="col-1"></div>
                    </div>
                    <hr/>
                    <div class="row">
                        <div class="col-1"></div>
                        <div class="col-10">
                            <div class="card">
                                <div class="card-body p-4">
                                    <form>
                                        <div class="mb-3">
                                            <input type="hidden" name="teacher_id" value="<?php echo $row['id']; ?>">
                                            <label for="name" class="form-label">Name</label>
                                            <input type="text" class="form-control" name="name" value="<?php echo $row['name']; ?>" placeholder="Enter teacher name....">
                                        </div>
                                        <div class="mb-3">
                                            <label for="email" class="form-label">Email address</label>
                                            <input type="email" class="form-control" name="email" value="<?php echo $row['email']; ?>" placeholder="Enter teacher email....">
                                        </div>
                                        <div class="mb-3">
                                            <label for="phone" class="form-label">Phone</label>
                                            <input type="text" class="form-control" name="contact" value="<?php echo $row['contact']; ?>" placeholder="Enter teacher phone....">
                                        </div>
                                        <div class="mb-3">
                                            <label for="address" class="form-label">Address</label>
                                            <input type="text" class="form-control" name="address" value="<?php echo $row['address']; ?>" placeholder="Enter teacher address....">
                                        </div>
                                        <div class="mb-3">
                                            <label for="gender" class="form-label" value="<?php echo $row['gender']; ?>">Gender</label>
                                            <select name="gender" class="form-select">
                                                <option value="male">Male</option>
                                                <option value="female">Female</option>
                                              </select>
                                        </div>
                                    </form>
                                </div>
                        </div>
                        <div class="col-1"></div>
                    </div>
                    <div class="row">
                        <div class="col-1"></div>
                        <div class="col-10">
                            <button type="submit" class="btn btn-primary float-start hbtn" >Update</button>
                            <button type="button" onclick="cancelAdd('teacher')" class="btn btn-danger float-start hbtn" >Cancel</button>
                        </div>
                        <div class="col-1"></div>
                        
                    </div>
                    <hr/>
                </div>
                <?php elseif($_GET['type'] == 'subjects'): ?>
                    <input type="hidden" name="type" value="subjects"/>
                    <?php
                        include '../php/db_connection.php';
                        $id = $_GET['id'];
                        $sql = "SELECT * FROM `subjects` WHERE `id` = '$id'";
                        $result = $conn->query($sql);
                        $row = $result->fetch_assoc();
                    ?>
                    <div class="w-100">
                        <div class="row">
                            
                            <div class="col-10 pt-5 text-start px-5 align-middle ">
                                <h2>Subjects Edit</h2>
                            </div>
                            <div class="col-1"></div>
                        </div>
                        <hr/>
                        <div class="row">
                            <div class="col-1"></div>
                            <div class="col-10">
                                <div class="card">
                                    <div class="card-body p-4">
                                        <form>
                                            <div class="mb-3">
                                                <input type="hidden" name="subject_id" value="<?php echo $row['id']; ?>">
                                                <label for="name" class="form-label">Name</label>
                                                <input type="text" class="form-control" name="name" value="<?php echo $row['name']; ?>" placeholder="Enter subject name....">
                                            </div>
                                            <div class="mb-3">
                                                <label for="text" class="form-label">Short Name</label>
                                                <input type="text" class="form-control" name="short_name" value="<?php echo $row['short_name']; ?>" placeholder="Enter short name....">
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="col-1"></div>
                        </div>
                        <div class="row">
                            <div class="col-1"></div>
                            <div class="col-10">
                                <button type="submit" class="btn btn-primary float-start hbtn" >Update</button>
                                <button type="button" onclick="cancelAdd('subjects')" class="btn btn-danger float-start hbtn" >Cancel</button>
                            </div>
                            <div class="col-1"></div>
                            <hr/>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </form>
        
        
    </body>
</html>

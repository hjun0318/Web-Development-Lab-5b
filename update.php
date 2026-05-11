<!DOCTYPE html>
<html>
    <head>
        <title>Update Page</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body class="homepage">
        <?php
            session_start();
            $conn = mysqli_connect("localhost", "root", "", "lab_5b");
        
            if (!$conn) {
                die("Connection failed");
            }
            $s_matric = $_GET['id'];

            $query = "SELECT * FROM users WHERE matric='$s_matric'";
            $query_run = mysqli_query($conn, $query);
            $row = mysqli_fetch_assoc($query_run);

            if(isset($_POST['update'])) {
                $update_matric = $_POST['updateMatric'];
                $update_name = $_POST['updateName'];
                $update_role = $_POST['updateRole'];
                $update_sql = "UPDATE users SET matric='$update_matric', name='$update_name', role='$update_role' WHERE matric='$s_matric'";
                $data = mysqli_query($conn, $update_sql);

                if($data) {
                    echo "<script>alert('Data updated successfully'); window.location.href='homepage.php';</script>";
                }
            }

            if(isset($_GET['action']) && $_GET['action'] == 'delete') {
                $s_matric = $_GET['id'];
                $delete_sql = "DELETE FROM users WHERE matric='$s_matric'";
                mysqli_query($conn, $delete_sql);
                header('Location: homepage.php');
            }

        ?>

        <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100vh; color: white;">
            <h2>Update</h2>
            <form method="POST">
                <div>
                    <label>Matric</label>
                    <input type="text" name="updateMatric" value="<?php echo $row['matric'] ?>">

                    <label>Name</label>
                    <input type="text" name="updateName" value="<?php echo $row['name'] ?>">

                    <label>Role</label>
                    <select name="updateRole">
                        <option value="<?php echo $row['role'] ?>">
                            <?php echo $row['role'] ?>
                        </option>
                        <option value="lecturer">Lecturer</option>
                        <option value="student">Student</option>
                    </select>

                    <input type="submit" name="update" value="update">
                </div>
            </form>
        </div>
    </body>
</html>
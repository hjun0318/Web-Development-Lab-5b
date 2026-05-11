<!DOCTYPE html>
<html>
    <head>
        <title>Home Page</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body class="homepage">
        <?php
            session_start();
            $conn = mysqli_connect("localhost", "root", "", "lab_5b");
        
            if (!$conn) {
                die("Connection failed");
            }

            $query = "SELECT * FROM users";
            $query_run = mysqli_query($conn, $query);
        ?>
        <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100vh">
            <div>
                <h2 style="color: white;">Welcome <?= $_SESSION['name']?></h2>
            </div>
            <div>
                <table>
                    <tr>
                        <th>Matric No</th>
                        <th>Name</th>
                        <th>level</th>
                        <th colspan="2">Action</th>
                    </tr>
                    <?php
                        if(mysqli_num_rows($query_run) > 0) {
                            foreach($query_run as $row) {
                                ?>
                                <tr>
                                    <td><?= $row['matric']; ?></td>
                                    <td><?= $row['name']; ?></td>
                                    <td><?= $row['role']; ?></td>
                                    <td style="width: 35px;"><a href="update.php?id=<?php echo $row['matric'] ?>">Update</a></td>
                                    <td style="width: 35px;"><a href="update.php?id=<?php echo $row['matric'] ?>&action=delete">Delete</a></td>
                                </tr>
                                <?php
                            }
                        } else {
                            echo "No Record Found";
                        }
                    ?>
                </table>
            </div>
        </div>
    </body>
</html>
<?php
    session_start();

    $conn = mysqli_connect("localhost", "root", "", "lab_5b");

    if (!$conn) {
        die("Connection failed");
    }

    $matric = $_POST['matric'];
    $hashedpassword = hash('sha256', $_POST['password']);

    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE matric=? AND password=?");
    mysqli_stmt_bind_param($stmt, "ss", $matric, $hashedpassword);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        $_SESSION['matric'] = $row['matric'];
        $_SESSION['name'] = $row['name'];
        $_SESSION['role'] = $row['role'];

        header("Location: homepage.php");
    } else {
        echo "Invalid Username or Password";
        echo '<meta http-equiv="refresh" content=3;url=index.php>';
    }
?>
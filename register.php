<?php
    $registerMatric=$_POST['registerMatric'];
    $registerName=$_POST['registerName'];
    $registerPassword=hash('sha256', $_POST['registerPassword']);
    $registerRole=$_POST['registerRole'];

    $conn = mysqli_connect("localhost", "root", "", "lab_5b");

    if($conn->connect_error){
        die('Connection Failed : '.$conn->connect_error);
    } else {
        $stmt = $conn->prepare("insert into users(matric, name, password, role) values(?, ?, ?, ?)");
        $stmt->bind_param("ssss", $registerMatric, $registerName, $registerPassword, $registerRole);
        $stmt->execute();
        echo "Registration Successful...";
        $stmt->close();
        $conn->close();
        // header("Location: index.php");
        echo '<meta http-equiv="refresh" content=3;url=index.php>';
    }
?>
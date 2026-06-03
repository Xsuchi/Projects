<?php

session_start();

include 'db.php';

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM users
        WHERE email='$email'";

$result = $conn->query($sql);

if($result->num_rows > 0){

    $user = $result->fetch_assoc();

    if(password_verify(
        $password,
        $user['password']
    )){

        $_SESSION['username']
            = $user['username'];

        header("Location: home.php");
        exit();

    } else {

        echo "Invalid Password";

    }

} else {

    echo "User Not Found";

}

?>
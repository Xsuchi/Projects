<?php

session_start();

if(!isset($_SESSION['username'])){
    header("Location: index.html");
    exit();
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Home</title>
</head>
<body>

<h1>
Welcome
<?php echo $_SESSION['username']; ?>
</h1>

<h2>
Login Successful
</h2>

<a href="logout.php">
Logout
</a>

</body>
</html>
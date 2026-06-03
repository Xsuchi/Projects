<?php

$conn = new mysqli(
    "localhost",
    "appuser",
    "AppPassword123!",
    "userdb"
);

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

?>
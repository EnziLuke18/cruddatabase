<?php
include "conn.php";

$name = $_POST['name'];
$email = $_POST['email'];

$sql = "INSERT INTO members (name, email) VALUES ('$name', '$email')";
mysqli_query($conn, $sql);

header("Location: main.php");
?>
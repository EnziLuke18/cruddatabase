<?php
include "conn.php";

$id = $_POST['id'];
$name = $_POST['name'];
$email = $_POST['email'];

$sql = "UPDATE members SET name='$name', email='$email' WHERE id=$id";
mysqli_query($conn, $sql);

header("Location: main.php");
?>
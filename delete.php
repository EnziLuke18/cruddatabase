<?php
include "conn.php";

$id = $_GET['id'];

$sql = "DELETE FROM members WHERE id=$id";
mysqli_query($conn, $sql);

header("Location: main.php");
?>
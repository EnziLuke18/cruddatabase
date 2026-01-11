<?php
session_start();
include "conn.php";

$uname = $_POST['uname'];
$pass = $_POST['password'];

$sql = "SELECT * FROM details WHERE Username='$uname' AND Password='$pass'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) === 1) {
    $row = mysqli_fetch_assoc($result);
    $_SESSION['user_name'] = $row['Username'];
    header("Location: main.php");
} else {
    echo "Wrong Username or Password. <a href='index.php'>Try Again</a>";
}
?>
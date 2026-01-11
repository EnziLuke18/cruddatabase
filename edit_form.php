<?php
include "conn.php";
$id = $_GET['id'];
$sql = "SELECT * FROM members WHERE id=$id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Member</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="box">
        <h3>Edit Member</h3>
        <form action="modify.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
            <input type="text" name="name" value="<?php echo $row['name']; ?>">
            <input type="email" name="email" value="<?php echo $row['email']; ?>">
            <button type="submit">Update</button>
        </form>
        <br>
        <a href="main.php">Cancel</a>
    </div>

</body>
</html>
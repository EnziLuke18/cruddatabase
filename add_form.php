<!DOCTYPE html>
<html>
<head>
    <title>Add Member</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="box">
        <h3>Add Member</h3>
        <form action="insert.php" method="POST">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <button type="submit">Save</button>
        </form>
        <br>
        <a href="main.php">Cancel</a>
    </div>

</body>
</html>
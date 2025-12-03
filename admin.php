<?php
include 'config.php';


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Admin Panel</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: Arial;
        }
    </style>
</head>

<body>

    <div>
        <h1>Hello World</h1>
        <p>Selamat datang, <?php echo $_SESSION['nama']; ?>!</p>
        <a href="logout.php">Log Out</a>
    </div>

</body>

</html>
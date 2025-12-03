<?php include 'config.php'; ?>

<?php
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $pass  = $_POST['pass'];

    $data = mysqli_query($conn, "SELECT * FROM m_user WHERE email='$email'");

    if (mysqli_num_rows($data) > 0) {
        $row = mysqli_fetch_assoc($data);

        if (password_verify($pass, $row['pass'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['nama']    = $row['nama'];
            header("Location: admin.php");
            exit;
        } else {
            $msg = "Password salah!";
        }
    } else {
        $msg = "Akun tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Login</title>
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
        <h2>Login</h2>

        <?php if (!empty($msg)) echo "<p style='color:red;'>$msg</p>"; ?>

        <form method="post">
            <p><input type="email" name="email" placeholder="Email" required></p>
            <p><input type="password" name="pass" placeholder="Password" required></p>
            <p><button type="submit" name="login">Login</button></p>
        </form>

        <a href="register.php">Register</a>
    </div>

</body>

</html>
<?php include 'config.php'; ?>

<?php
if (isset($_POST['register'])) {
    $nama  = $_POST['nama'];
    $email = $_POST['email'];
    $pass  = password_hash($_POST['pass'], PASSWORD_DEFAULT);

    $check = mysqli_query($conn, "SELECT * FROM m_user WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        $msg = "Email sudah terdaftar!";
    } else {
        mysqli_query($conn, "INSERT INTO m_user(nama,email,pass) VALUES('$nama','$email','$pass')");
        $msg = "Registrasi berhasil! Silakan login.";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Register</title>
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
        <h2>Register</h2>

        <?php if (!empty($msg)) echo "<p style='color:green;'>$msg</p>"; ?>

        <form method="post">
            <p><input type="text" name="nama" placeholder="Nama" required></p>
            <p><input type="email" name="email" placeholder="Email" required></p>
            <p><input type="password" name="pass" placeholder="Password" required></p>
            <p><button type="submit" name="register">Register</button></p>
        </form>

        <a href="login.php">Login</a>
    </div>

</body>

</html>
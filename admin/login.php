<?php
session_start();
include "../backend/config.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = $_POST['username'];
    $pass = md5($_POST['password']);

    $q = mysqli_query($conn,
        "SELECT * FROM admin WHERE username='$user' AND password='$pass'"
    );

    if (mysqli_num_rows($q) === 1) {
        $_SESSION['admin'] = $user;
        header("Location: orders.php");
        exit;
    } else {
        $error = "Invalid login";
    }
}
?>

<form method="POST">
    <h2>Admin Login</h2>
    <?php if(isset($error)) echo "<p>$error</p>"; ?>
    <input name="username" placeholder="Username">
    <input name="password" type="password" placeholder="Password">
    <button>Login</button>
</form>

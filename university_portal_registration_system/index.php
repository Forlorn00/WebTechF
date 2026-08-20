<?php

session_start();

if (isset($_POST["login"])) {

    $username = $_POST["username"];
    $password = $_POST["password"];

    // Store username and password in session
    $_SESSION["username"] = $username;
    $_SESSION["password"] = $password;

    // Create cookie if Remember Me is checked
    if (isset($_POST["remember"])) {
        setcookie(
            "remember_user",
            $username,
            time() + (86400 * 30),
            "/"
        );
    }

    header("Location: dashboard.php");
    exit();
}

?>

<!DOCTYPE html>
<html>

<head>

    <title>University Portal</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

    <h2>University Portal</h2>

    <p class="subtitle">Student Login</p>

    <form method="POST">

        <label>Username</label>

        <input
            type="text"
            name="username"
            placeholder="Enter username"
            required
        >

        <label>Password</label>

        <input
            type="password"
            name="password"
            placeholder="Enter password"
            required
        >

        <label class="remember">

            <input
                type="checkbox"
                name="remember"
            >

            Remember Me

        </label>

        <button type="submit" name="login">
            Login
        </button>

    </form>

</div>

</body>

</html>
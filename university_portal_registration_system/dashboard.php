<?php

session_start();

if (!isset($_SESSION["username"])) {

    header("Location: index.php");

    exit();

}

$username = $_SESSION["username"];

?>

<!DOCTYPE html>
<html>

<head>

    <title>Dashboard</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

    <h2>Student Dashboard</h2>

    <div class="info">

        <p>
            Welcome,
            <strong><?php echo htmlspecialchars($username); ?></strong>
        </p>

        <p>
            Your username is stored in the
            <strong>PHP Session</strong>.
        </p>

    </div>

    <a href="cookie.php">View Cookie</a>

    <a href="logout.php">Logout</a>

</div>

</body>

</html>
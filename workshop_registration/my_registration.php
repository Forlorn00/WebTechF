<?php

session_start();

include "db.php";

$student_id = $_SESSION["student_id"]
    ?? $_COOKIE["student_id"]
    ?? "";

if ($student_id == "") {

    $message = "No registration information found.";

} else {

    $sql = mysqli_prepare(
        $conn,
        "SELECT
            registrations.*,
            workshops.workshop_name,
            workshops.workshop_date,
            workshops.workshop_time
         FROM registrations
         JOIN workshops
         ON registrations.workshop_id = workshops.id
         WHERE registrations.student_id = ?"
    );

    mysqli_stmt_bind_param(
        $sql,
        "s",
        $student_id
    );

    mysqli_stmt_execute($sql);

    $result = mysqli_stmt_get_result($sql);

    $registration = mysqli_fetch_assoc($result);

}

?>

<!DOCTYPE html>
<html>

<head>

    <title>My Registration</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

    <h2>My Registration</h2>

    <?php if (isset($registration) && $registration): ?>

        <div class="info">

            <p>
                <strong>Student ID:</strong>
                <?php echo htmlspecialchars($registration["student_id"]); ?>
            </p>

            <p>
                <strong>Name:</strong>
                <?php echo htmlspecialchars($registration["name"]); ?>
            </p>

            <p>
                <strong>Email:</strong>
                <?php echo htmlspecialchars($registration["email"]); ?>
            </p>

            <p>
                <strong>Department:</strong>
                <?php echo htmlspecialchars($registration["department"]); ?>
            </p>

            <hr>

            <p>
                <strong>Workshop:</strong>
                <?php echo htmlspecialchars($registration["workshop_name"]); ?>
            </p>

            <p>
                <strong>Date:</strong>
                <?php echo htmlspecialchars($registration["workshop_date"]); ?>
            </p>

            <p>
                <strong>Time:</strong>
                <?php echo htmlspecialchars($registration["workshop_time"]); ?>
            </p>

        </div>

        <p class="success">
            You are successfully registered for this workshop.
        </p>

    <?php else: ?>

        <p class="error">
            <?php echo $message ?? "No registration found."; ?>
        </p>

    <?php endif; ?>

    <a href="index.php">
        Back to Registration
    </a>

</div>

</body>

</html>
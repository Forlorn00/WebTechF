<?php

session_start();

include "db.php";

header("Content-Type: application/json");

$student_id = trim($_POST["student_id"] ?? "");
$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$department = trim($_POST["department"] ?? "");
$workshop_id = $_POST["workshop_id"] ?? "";

if (
    $student_id == "" ||
    $name == "" ||
    $email == "" ||
    $department == "" ||
    $workshop_id == ""
) {

    echo json_encode([
        "success" => false,
        "message" => "Please fill in all fields."
    ]);

    exit();

}


if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

    echo json_encode([
        "success" => false,
        "message" => "Please enter a valid email address."
    ]);

    exit();

}


$check = mysqli_prepare(
    $conn,
    "SELECT id FROM workshops WHERE id = ?"
);

mysqli_stmt_bind_param(
    $check,
    "i",
    $workshop_id
);

mysqli_stmt_execute($check);

$result = mysqli_stmt_get_result($check);

if (mysqli_num_rows($result) == 0) {

    echo json_encode([
        "success" => false,
        "message" => "Selected workshop does not exist."
    ]);

    exit();

}


$check_registration = mysqli_prepare(
    $conn,
    "SELECT id FROM registrations WHERE student_id = ?"
);

mysqli_stmt_bind_param(
    $check_registration,
    "s",
    $student_id
);

mysqli_stmt_execute($check_registration);

$result = mysqli_stmt_get_result($check_registration);

if (mysqli_num_rows($result) > 0) {

    echo json_encode([
        "success" => false,
        "message" => "This Student ID is already registered."
    ]);

    exit();

}


$sql = mysqli_prepare(
    $conn,
    "INSERT INTO registrations
    (student_id, name, email, department, workshop_id)
    VALUES (?, ?, ?, ?, ?)"
);

mysqli_stmt_bind_param(
    $sql,
    "ssssi",
    $student_id,
    $name,
    $email,
    $department,
    $workshop_id
);

if (mysqli_stmt_execute($sql)) {

    $_SESSION["student_id"] = $student_id;
    $_SESSION["registered"] = true;


    if (isset($_POST["remember"])) {

        setcookie(
            "student_id",
            $student_id,
            time() + (86400 * 30),
            "/"
        );

    }

    echo json_encode([
        "success" => true,
        "message" => "Registration successful!"
    ]);

} else {

    echo json_encode([
        "success" => false,
        "message" => "Registration failed. Please try again."
    ]);

}

?>
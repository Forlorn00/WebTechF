<?php
session_start();

if (!isset($_SESSION['student_id'])) {
 header("Location: index.php");
 exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>University Portal - Registration Review</title>
 <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

 <div class="header">
 <h1>University Portal</h1>
 <p>Registration Review</p>
 </div>

 <div class="card">

 <h2>Step 3: Review Registration</h2>

 <div class="info-section">

 <h3>Session Information</h3>

 <div class="info-row">
 <span>Student ID</span>
 <strong>
 <?php echo htmlspecialchars($_SESSION['student_id']); ?>
 </strong>
 </div>

 <div class="info-row">
 <span>Name</span>
 <strong>
 <?php echo htmlspecialchars($_SESSION['name']); ?>
 </strong>
 </div>

 <div class="info-row">
 <span>Email</span>
 <strong>
 <?php echo htmlspecialchars($_SESSION['email']); ?>
 </strong>
 </div>

 <div class="info-row">
 <span>Department</span>
 <strong>
 <?php echo htmlspecialchars($_SESSION['department']); ?>
 </strong>
 </div>

 <div class="info-row">
 <span>Semester</span>
 <strong>
 <?php echo htmlspecialchars($_SESSION['semester']); ?>
 </strong>
 </div>

 <div class="info-row">
 <span>Course</span>
 <strong>
 <?php echo htmlspecialchars($_SESSION['course']); ?>
 </strong>
 </div>

 <div class="info-row">
 <span>Credit</span>
 <strong>
 <?php echo htmlspecialchars($_SESSION['credit']); ?>
 </strong>
 </div>

 </div>

 <div class="cookie-section">

 <h3>Cookie Information</h3>

 <?php if (isset($_COOKIE['student_id'])): ?>

 <p>
 <strong>Remembered Student ID:</strong>
 <?php echo htmlspecialchars($_COOKIE['student_id']); ?>
 </p>

 <p class="success">
 Student ID has been remembered by the browser.
 </p>

 <?php else: ?>

 <p class="warning">
 No Student ID cookie was found.
 </p>

 <?php endif; ?>

 </div>

 <div class="button-group">

 <a href="academic.php" class="back-button">
 Back
 </a>

 <a href="complete.php" class="complete-button">
 Complete Registration
 </a>

 </div>

 </div>

</div>

</body>
</html>
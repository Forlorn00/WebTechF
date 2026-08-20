<?php
session_start();

// Prevent access if student information does not exist
if (!isset($_SESSION['student_id'])) {
 header("Location: index.php");
 exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

 $_SESSION['semester'] = $_POST['semester'];
 $_SESSION['course'] = $_POST['course'];
 $_SESSION['credit'] = $_POST['credit'];

 header("Location: review.php");
 exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>University Portal - Academic Information</title>
 <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

 <div class="header">
 <h1>University Portal</h1>
 <p>Student Registration System</p>
 </div>

 <div class="card">

 <h2>Step 2: Academic Information</h2>

 <div class="student-summary">

 <h3>Student Information</h3>

 <p>
 <strong>Student ID:</strong>
 <?php echo htmlspecialchars($_SESSION['student_id']); ?>
 </p>

 <p>
 <strong>Name:</strong>
 <?php echo htmlspecialchars($_SESSION['name']); ?>
 </p>

 <p>
 <strong>Email:</strong>
 <?php echo htmlspecialchars($_SESSION['email']); ?>
 </p>

 <p>
 <strong>Department:</strong>
 <?php echo htmlspecialchars($_SESSION['department']); ?>
 </p>

 </div>

 <form method="POST" action="">

 <label for="semester">Semester</label>

 <select id="semester" name="semester" required>
 <option value="">Select Semester</option>
 <option value="Spring 2026">Spring 2026</option>
 <option value="Summer 2026">Summer 2026</option>
 <option value="Fall 2026">Fall 2026</option>
 </select>

 <label for="course">Course Selection</label>

 <select id="course" name="course" required>
 <option value="">Select Course</option>
 <option value="Web Technologies">
 Web Technologies
 </option>
 <option value="Artificial Intelligence">
 Artificial Intelligence
 </option>
 <option value="Software Engineering">
 Software Engineering
 </option>
 <option value="Database Management System">
 Database Management System
 </option>
 <option value="Computer Networks">
 Computer Networks
 </option>
 </select>

 <label for="credit">Credit</label>

 <select id="credit" name="credit" required>
 <option value="">Select Credit</option>
 <option value="1 Credit">1 Credit</option>
 <option value="2 Credits">2 Credits</option>
 <option value="3 Credits">3 Credits</option>
 <option value="4 Credits">4 Credits</option>
 </select>

 <div class="button-group">

 <a href="index.php" class="back-button">
 Back
 </a>

 <button type="submit">
 Continue Registration
 </button>

 </div>

 </form>

 </div>

</div>

</body>
</html>
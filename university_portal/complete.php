<?php
session_start();

$studentName = $_SESSION['name'] ?? 'Student';

// Remove all session variables
session_unset();

// Destroy the session
session_destroy();
?>

<!DOCTYPE html>
<html lang="en">

<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>Registration Complete</title>
 <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

 <div class="card success-card">

 <div class="success-icon">✓</div>

 <h1>Registration Completed!</h1>

 <p>
 Thank you, 
 <strong><?php echo htmlspecialchars($studentName); ?></strong>.
 </p>

 <p>
 Your university registration has been completed successfully.
 </p>

 <div class="button-group center">

 <a href="index.php" class="complete-button">
 New Registration
 </a>

 </div>

 </div>

</div>

</body>
</html>
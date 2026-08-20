<?php
session_start();

// If the student already has a remembered ID, use it as the default value
$rememberedID = $_COOKIE['student_id'] ?? '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

 $_SESSION['student_id'] = $_POST['student_id'];
 $_SESSION['name'] = $_POST['name'];
 $_SESSION['email'] = $_POST['email'];
 $_SESSION['department'] = $_POST['department'];

 // Remember Student ID using cookie
 if (isset($_POST['remember_id'])) {
 setcookie("student_id", $_POST['student_id'], time() + (86400 * 30), "/");
 }

 header("Location: academic.php");
 exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>University Portal - Student Information</title>
 <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

 <div class="header">
 <h1>University Portal</h1>
 <p>Student Registration System</p>
 </div>

 <div class="card">

 <h2>Step 1: Student Information</h2>

 <form method="POST" action="">

 <label for="student_id">Student ID</label>
 <input 
 type="text" 
 id="student_id" 
 name="student_id"
 value="<?php echo htmlspecialchars($rememberedID); ?>"
 required
 >

 <label for="name">Full Name</label>
 <input 
 type="text" 
 id="name" 
 name="name"
 required
 >

 <label for="email">Email Address</label>
 <input 
 type="email" 
 id="email" 
 name="email"
 required
 >

 <label for="department">Department</label>
 <select id="department" name="department" required>
 <option value="">Select Department</option>
 <option value="Computer Science and Engineering">
 Computer Science and Engineering
 </option>
 <option value="Electrical and Electronic Engineering">
 Electrical and Electronic Engineering
 </option>
 <option value="Business Administration">
 Business Administration
 </option>
 <option value="Architecture">
 Architecture
 </option>
 <option value="English">
 English
 </option>
 </select>

 <div class="checkbox">
 <input 
 type="checkbox" 
 id="remember_id" 
 name="remember_id"
 >
 <label for="remember_id">Remember Student ID</label>
 </div>

 <button type="submit">Next: Academic Information</button>

 </form>

 </div>

</div>

</body>
</html>
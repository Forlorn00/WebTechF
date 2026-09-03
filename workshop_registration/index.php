<?php

session_start();

$remembered_id = $_COOKIE["student_id"] ?? "";

?>

<!DOCTYPE html>
<html>

<head>

    <title>Workshop Registration</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

    <h2>Workshop Registration</h2>

    <p class="subtitle">
        Register for an available university workshop
    </p>

    <div id="message"></div>

    <form id="registrationForm">

        <label>Student ID</label>

        <input
            type="text"
            name="student_id"
            value="<?php echo htmlspecialchars($remembered_id); ?>"
            placeholder="Enter Student ID"
            required
        >

        <label>Name</label>

        <input
            type="text"
            name="name"
            placeholder="Enter your name"
            required
        >

        <label>Email</label>

        <input
            type="email"
            name="email"
            placeholder="Enter your email"
            required
        >

        <label>Department</label>

        <select name="department" required>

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

            <option value="English">
                English
            </option>

        </select>

        <label>Workshop</label>

        <select name="workshop_id" id="workshop" required>

            <option value="">
                Loading workshops...
            </option>

        </select>

        <label class="remember">

            <input
                type="checkbox"
                name="remember"
            >

            Remember Student ID

        </label>

        <button type="submit">
            Register
        </button>

    </form>

    <a href="my_registration.php">
        View My Registration
    </a>

</div>


<script>


fetch("workshops.php")

    .then(response => response.json())

    .then(data => {

        let workshop = document.getElementById("workshop");

        workshop.innerHTML =
            '<option value="">Select Workshop</option>';

        data.forEach(item => {

            workshop.innerHTML +=
                '<option value="' + item.id + '">' +
                item.workshop_name +
                ' - ' +
                item.workshop_date +
                ' - ' +
                item.workshop_time +
                '</option>';

        });

    })

    .catch(error => {

        document.getElementById("workshop").innerHTML =
            '<option value="">Unable to load workshops</option>';

    });



document.getElementById("registrationForm")
.addEventListener("submit", function(event) {

    event.preventDefault();

    let formData = new FormData(this);

    fetch("register.php", {
        method: "POST",
        body: formData
    })

    .then(response => response.json())

    .then(data => {

        let message = document.getElementById("message");

        message.innerHTML = data.message;

        if (data.success) {

            message.className = "success";

            this.reset();

        } else {

            message.className = "error";

        }

    })

    .catch(error => {

        document.getElementById("message").innerHTML =
            "Something went wrong.";

        document.getElementById("message").className =
            "error";

    });

});

</script>

</body>

</html>
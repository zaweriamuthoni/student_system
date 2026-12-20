<?php

include'database.php';
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport"content="width=device-width,initial-scale=1.0">
        <title>Student Registration</title>
        <link rel="stylesheet"href="style.css">
</head>
<body>
    <div class="container">
        <h1>Student Registration</h1>
        <p>Register a new student below</p>

        <form action="register.php"method="POST">
            <label>Full Name</label>
            <input type="text"name="full_name"placeholder="Enter full name"required>
            
            <label>Admission Number</label>
            <input type="text"name="email"placeholder="Enter admission number"required>

            <label>Phone Number</label>
            <input type="text"name="phone"placeholder="Enter phone number"required>

            <label>Course</label>
            <select name="course"required>
                <option value="">Select Course</option>
                <option value="Computer Programming">Computer Programming</option>
                <option value="ICT">ICT</option>
                <option value="Buisness Management">Buisness Management</option>
                <option value="Electrical Engineering">Electrical Engineering</option>
</select>

<button type="submit">Register Student</button>

</form>
</div>
</body>
</html>
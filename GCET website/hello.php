<?php

$conn = mysqli_connect("localhost", "root", "", "gcet_jammu");

if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST["fullname"] ?? "";
    $father = $_POST["fathername"] ?? "";
    $dob = $_POST["dob"] ?? "";
    $email = $_POST["email"] ?? "";
    $mobile = $_POST["mobile"] ?? "";
    $course = $_POST["course"] ?? "";

    $sql = "INSERT INTO students
    (fullname, fathername, dob, email, mobile, course)
    VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt, "ssssss",
        $name, $father, $dob, $email,$mobile, $course
    );

    if (mysqli_stmt_execute($stmt)) {
        echo "<h1>Admission Submitted Successfully!</h1>";
        echo "Student data saved in database.";
    } else {
        echo "Error: " . mysqli_error($conn);
    }

    mysqli_stmt_close($stmt);
}

mysqli_close($conn);

?>
<html>
<head>
    <title>GCET Jammu Admission Form</title>
</head>
<body>

<h1>GCET Jammu Admission Form</h1>

<form action="hello.php" method="POST">

    Full Name:
    <input type="text" name="fullname" required>
    <br><br>

    Father's Name:
    <input type="text" name="fathername" required>
    <br><br>

    Date of Birth:
    <input type="date" name="dob" required>
    <br><br>

    Email:
    <input type="email" name="email" required>
    <br><br>

    Mobile Number:
    <input type="tel" name="mobile" required>
    <br><br>

    Course:
    <select name="course" required>
        <option value="">Select Course</option>
        <option value="CSE">CSE</option>
        <option value="IT">IT</option>
        <option value="ECE">ECE</option>
    </select>

    <br><br>

    <button type="submit">Submit</button>

</form>

</body>
</html>
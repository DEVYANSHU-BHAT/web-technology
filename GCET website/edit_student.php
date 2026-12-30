<?php
$conn = mysqli_connect("localhost", "root", "", "gcet_jammu");

if (!$conn) {
    die("Database Connection Failed");
}

$id = intval($_GET['id'] ?? 0);

if ($id <= 0) {
    die("Invalid Student ID");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['fullname'];
    $father = $_POST['fathername'];
    $dob = $_POST['dob'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $course = $_POST['course'];

    $sql = "UPDATE students SET
    fullname=?, fathername=?, dob=?,
    email=?, mobile=?, course=?
    WHERE id=?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt, "ssssssi",
        $name, $father, $dob,
        $email, $mobile, $course, $id
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: admin_admissions.php");
        exit;
    } else {
        echo "Update Failed";
    }
}

$stmt = mysqli_prepare($conn, "SELECT * FROM students WHERE id=?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$student = mysqli_fetch_assoc($result);

if (!$student) {
    die("Student Not Found");
}
?>

<h1>Edit Student Details</h1>

<form method="POST">

Full Name:
<input type="text" name="fullname"
value="<?php echo htmlspecialchars($student['fullname']); ?>" required>
<br><br>

Father Name:
<input type="text" name="fathername"
value="<?php echo htmlspecialchars($student['fathername']); ?>" required>
<br><br>

Date of Birth:
<input type="date" name="dob"
value="<?php echo $student['dob']; ?>" required>
<br><br>

Email:
<input type="email" name="email"
value="<?php echo htmlspecialchars($student['email']); ?>" required>
<br><br>

Mobile:
<input type="text" name="mobile"
value="<?php echo htmlspecialchars($student['mobile']); ?>" required>
<br><br>

Course:
<select name="course" required>
<option value="CSE" <?php if($student['course']=="CSE") echo "selected"; ?>>CSE</option>
<option value="IT" <?php if($student['course']=="IT") echo "selected"; ?>>IT</option>
<option value="ECE" <?php if($student['course']=="ECE") echo "selected"; ?>>ECE</option>
</select>
<br><br>

<button type="submit">Update Student</button>

</form>
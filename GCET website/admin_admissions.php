<?php

$conn = mysqli_connect("localhost", "root", "", "gcet_jammu");

if (!$conn) {
    die("Database Connection Failed");
}

$sql = "SELECT * FROM students";
$result = mysqli_query($conn, $sql);

?>

<html>
<head>
    <title>Admin Admission Management</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>

<h1>GCET Jammu - Admin Panel</h1>

<h2>All Student Admission Records</h2>

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <th>Full Name</th>
    <th>Father Name</th>
    <th>DOB</th>
    <th>Email</th>
    <th>Mobile</th>
    <th>Course</th>

</tr>

<?php

while ($row = mysqli_fetch_assoc($result)) {

?>

<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo htmlspecialchars($row['fullname']); ?></td>
    <td><?php echo htmlspecialchars($row['fathername']); ?></td>
    <td><?php echo $row['dob']; ?></td>
    <td><?php echo htmlspecialchars($row['email']); ?></td>
    <td><?php echo htmlspecialchars($row['mobile']); ?></td>
    <td><?php echo htmlspecialchars($row['course']); ?></td>
    <td><a href="edit_student.php?id=<?php echo $row['id']; ?>">Edit</a></td>
    <td><a href="delete_student.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this student?');">Delete</a></td>
</tr>

<?php
}
mysqli_close($conn);
?>

</table>

</body>
</html>
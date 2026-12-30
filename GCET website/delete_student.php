<?php
$conn = mysqli_connect("localhost", "root", "", "gcet_jammu");

if (!$conn) {
    die("Database Connection Failed");
}

$id = intval($_GET['id'] ?? 0);

if ($id > 0) {

    $sql = "DELETE FROM students WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: admin_admissions.php");
        exit;
    } else {
        echo "Delete Failed";
    }
} else {
    echo "Invalid Student ID";
}

mysqli_close($conn);
?>
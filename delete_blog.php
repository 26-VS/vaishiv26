<?php
include("../db.php");

// get id from URL
$id = $_GET['id'];

// delete query
mysqli_query($conn, "DELETE FROM blogs WHERE id=$id");

// redirect back to dashboard
header("Location: dashboard.php");
exit;
?>
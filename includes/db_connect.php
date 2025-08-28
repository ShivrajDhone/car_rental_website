<?php
$conn = mysqli_connect("localhost:1234", "root", "", "carrental");
if(!$conn){ die("Database connection failed: " . mysqli_connect_error()); }
?>

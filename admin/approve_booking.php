<?php
session_start();
if (!isset($_SESSION['adminid'])) header("Location: index.php");
include("../includes/db_connect.php");

$id = $_GET['id'] ?? "";
if ($id) {
    // Set booking status to 'confirmed'
    mysqli_query($conn, "UPDATE bookings SET status='confirmed' WHERE id='$id'");
}
header("Location: manage_bookings.php");
exit();
?>

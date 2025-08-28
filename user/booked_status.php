<?php
session_start();
if (!isset($_SESSION['uid'])) {
    header("Location: login.php");
    exit();
}
include("../includes/db_connect.php");
include("../includes/header.php");
include("user_navbar.php");

$user_id = $_SESSION['uid'];
$bookings = mysqli_query($conn, "SELECT b.*, c.car_name, c.brand FROM bookings b JOIN cars c ON b.car_id=c.id WHERE b.user_id = '$user_id' ORDER BY b.id DESC");
?>

<h3 class="mb-4">Your Booking Status</h3>
<table class="table table-striped">
  <thead>
    <tr>
      <th>Car</th>
      <th>Brand</th>
      <th>Start Date</th>
      <th>End Date</th>
      <th>Amount</th>
      <th>Status</th>
    </tr>
  </thead>
  <tbody>
    <?php while ($b = mysqli_fetch_assoc($bookings)): ?>
    <tr>
      <td><?=htmlspecialchars($b['car_name'])?></td>
      <td><?=htmlspecialchars($b['brand'])?></td>
      <td><?=htmlspecialchars($b['start_date'])?></td>
      <td><?=htmlspecialchars($b['end_date'])?></td>
      <td><strong>₹<?=number_format($b['total_amount'], 2)?></strong></td>
      <td><?=htmlspecialchars(ucfirst($b['status']))?></td>
    </tr>
    <?php endwhile; ?>
  </tbody>
</table>

<?php include("../includes/footer.php"); ?>

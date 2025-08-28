<?php
session_start();
if (!isset($_SESSION['adminid'])) header("Location: index.php");
include("../includes/db_connect.php");
include("../includes/header.php");
include("admin_navbar.php");

$cars = mysqli_query($conn, "SELECT * FROM cars");
?>
<div class="card shadow p-4">
  <h3 class="mb-4">Manage Cars</h3>
  <table class="table table-striped">
    <thead>
      <tr>
        <th>Car Name</th><th>Brand</th><th>Model</th><th>Price/Day</th><th>Status</th><th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php while($car = mysqli_fetch_assoc($cars)): ?>
      <tr>
        <td><?= htmlspecialchars($car['car_name']) ?></td>
        <td><?= htmlspecialchars($car['brand']) ?></td>
        <td><?= htmlspecialchars($car['model']) ?></td>
        <td>₹<?= number_format($car['price_per_day'], 2) ?></td>
        <td><?= htmlspecialchars($car['status']) ?></td>
        <td>
          <a href="edit_car.php?id=<?=$car['id']?>" class="btn btn-sm btn-secondary">Edit</a>
          <a href="delete_car.php?id=<?=$car['id']?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete car?')">Delete</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
<?php include("../includes/footer.php"); ?>

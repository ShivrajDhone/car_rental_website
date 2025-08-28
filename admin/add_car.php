<?php
session_start();
if (!isset($_SESSION['adminid'])) header("Location: index.php");
include("../includes/db_connect.php");
include("../includes/header.php");
include("admin_navbar.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $car_name = $_POST['car_name'];
    $brand = $_POST['brand'];
    $model = $_POST['model'];
    $price = $_POST['price'];
    // Image upload handling (simplified for demo)
    $image = ""; // handle as needed
    mysqli_query($conn, "INSERT INTO cars(car_name, brand, model, price_per_day, status, image) VALUES ('$car_name', '$brand', '$model', '$price', 'available', '$image')");
    $msg = "Car added successfully!";
}
?>
<div class="card shadow p-4">
  <h3 class="mb-4">Add New Car</h3>
  <?php if(isset($msg)): ?><div class="alert alert-success"><?= $msg ?></div><?php endif; ?>
  <form method="POST" enctype="multipart/form-data">
    <div class="mb-3"><input type="text" class="form-control" name="car_name" placeholder="Car Name" required></div>
    <div class="mb-3"><input type="text" class="form-control" name="brand" placeholder="Brand" required></div>
    <div class="mb-3"><input type="text" class="form-control" name="model" placeholder="Model" required></div>
    <div class="mb-3"><input type="number" step="0.01" class="form-control" name="price" placeholder="Price per Day" required></div>
    <div class="mb-3"><input type="file" class="form-control" name="image"></div>
    <button class="btn btn-primary" type="submit">Add Car</button>
  </form>
</div>
<?php include("../includes/footer.php"); ?>

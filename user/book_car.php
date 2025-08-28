<?php
session_start();
if (!isset($_SESSION['uid'])) {
    header("Location: login.php");
    exit();
}

include("../includes/db_connect.php");

$car_id = $_GET['id'] ?? null;

if (!$car_id) {
    header("Location: cars.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['uid'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];

    // Calculate number of rental days (inclusive)
    $from = new DateTime($start_date);
    $to = new DateTime($end_date);
    $days = $from->diff($to)->days + 1;

    // Fetch car price per day
    $car_q = mysqli_query($conn, "SELECT price_per_day FROM cars WHERE id='$car_id'");
    $car = mysqli_fetch_assoc($car_q);
    $price_per_day = $car['price_per_day'];

    // Calculate total amount
    $total_amount = $days * $price_per_day;

    // Insert booking with total amount
    mysqli_query($conn, "INSERT INTO bookings (user_id, car_id, start_date, end_date, status, total_amount) 
        VALUES ('$user_id', '$car_id', '$start_date', '$end_date', 'pending', '$total_amount')");

    $msg = "Booking request sent! Total amount: ₹" . number_format($total_amount, 2);
}

include("../includes/header.php");
include("user_navbar.php");

$car_q = mysqli_query($conn, "SELECT * FROM cars WHERE id='$car_id'");
$car = mysqli_fetch_assoc($car_q);
?>

<div class="card shadow p-4 my-4">
    <h3>Book Car: <?=htmlspecialchars($car['car_name'])?></h3>
    <?php if (isset($msg)): ?>
        <div class="alert alert-success"><?= $msg ?></div>
    <?php endif; ?>
    <form method="POST" class="row g-3">
        <div class="col-md-6">
            <label for="start_date" class="form-label">Start Date</label>
            <input type="date" name="start_date" id="start_date" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label for="end_date" class="form-label">End Date</label>
            <input type="date" name="end_date" id="end_date" class="form-control" required>
        </div>
        <div class="col-12">
            <button class="btn btn-success" type="submit">Book Now</button>
            <a href="cars.php" class="btn btn-secondary ms-2">Back to Cars</a>
        </div>
    </form>
</div>
<?php include("../includes/footer.php"); ?>

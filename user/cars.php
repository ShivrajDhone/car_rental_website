<?php
session_start();
if (!isset($_SESSION['uid'])) {
    header("Location: login.php");
    exit();
}
include("../includes/db_connect.php");
include("../includes/header.php");
include("user_navbar.php");

$cars = mysqli_query($conn, "SELECT * FROM cars WHERE status='available'");
?>

<h3 class="mt-5 fw-bold text-primary text-center">Available Cars for Booking</h3>
<!-- Decorative hero image, centered and neatly sized -->
<div class="d-flex justify-content-center mb-4">
    <img src="../assets/images/car1.jpg"
         alt="Car"
         class="img-fluid animate__animated animate__fadeInLeft"
         style="max-width: 380px; min-height: 180px; object-fit: cover;">
</div>

<!-- Responsive car cards grid -->
<div class="row justify-content-center">
    <?php while ($car = mysqli_fetch_assoc($cars)): ?>
        <div class="col-lg-4 col-md-6 mb-4 d-flex align-items-stretch">
            <div class="card shadow-sm w-75">
                <?php if ($car['image']): ?>
                    <img src="/carrental/assets/images/<?= htmlspecialchars($car['image']) ?>"
                         class="card-img-top"
                         style="height:180px;object-fit:cover;" alt="Car Image">
                <?php else: ?>
                    <img src="/carrental/assets/images/car.jpg"
                         class="card-img-top"
                         style="height:180px;object-fit:cover;" alt="Car Image">
                <?php endif; ?>
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title"><?= htmlspecialchars($car['car_name']) ?></h5>
                    <p class="card-text mb-2">
                        <?= htmlspecialchars($car['brand']) ?> - <?= htmlspecialchars($car['model']) ?>
                    </p>
                    <p class="card-text mb-3">
                        <strong>₹<?= number_format($car['price_per_day'], 2) ?></strong> per day
                    </p>
                    <a href="book_car.php?id=<?= $car['id'] ?>" class="btn btn-primary mt-auto w-100">Book Now</a>
                </div>
            </div>
        </div>
    <?php endwhile; ?>
</div>

<?php include("../includes/footer.php"); ?>

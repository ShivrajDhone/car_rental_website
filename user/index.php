<?php
session_start();
if (!isset($_SESSION['uid'])) {
    header("Location: login.php");
    exit();
}
include("../includes/header.php");
include("user_navbar.php");
?>
<div class="row justify-content-center mb-4">
  <div class="col-lg-8">
    
      <div class="row g-0 align-items-center">
        <div class="col-md-6">
          <img src="../assets/images/car.jpg" alt="Car" class="img-fluid animate__animated animate__fadeInLeft" style="object-fit:cover; height:100%; min-height:230px;">
        </div>
        <div class="col-md-6 p-4">
          <h1 class="display-6 fw-bold mb-3 text-primary">Welcome to CarRent!</h1>
          <p class="lead mb-4">Book premium cars easily and keep track of your bookings with a seamless experience.</p>
          <a href="cars.php" class="btn btn-lg btn-primary rounded-pill fw-bold shadow-sm">Book a Car Now</a>
        </div>
      </div>
  </div>
</div>

<?php
session_start();
if (!isset($_SESSION['adminid'])) header("Location: index.php");
include("../includes/header.php");
include("admin_navbar.php");
?>
<div class="row justify-content-center mt-5">
  <div class="col-lg-9">
    <div class="border-0 overflow-hidden p-0">
      <div class="row g-0 align-items-center">
        <!-- Left: Welcome Text -->
        <div class="col-md-6 p-5 text-start">
          <h2 class="mb-3 text-primary fw-bold">Welcome, Admin!</h2>
          <p class="lead mb-4">Use the navigation above to manage cars and bookings with ease.</p>
          <ul class="list-unstyled mb-4">
            <li class="mb-2"><i class="bi bi-car-front-fill me-2 text-success"></i> Add or update car listings</li>
            <li class="mb-2"><i class="bi bi-journal-check me-2 text-success"></i> Approve or reject bookings</li>
            <li class="mb-2"><i class="bi bi-people-fill me-2 text-success"></i> Track user activity</li>
          </ul>
          <span class="badge bg-success py-2 px-3 rounded-pill shadow-sm">Admin Panel Active</span>
        </div>
        <!-- Right: Image -->
        <div class="col-md-6 text-center">
          <img src="../assets/images/admin.jpg"
               alt="Admin Dashboard"
               class="img-fluid h-100 rounded-end animate__animated animate__fadeInRight"
               style="max-height: 320px; object-fit: cover; box-shadow: 0 0 24px rgba(0,0,0,0.06); margin: 24px auto;">
        </div>
      </div>
    </div>
  </div>
</div>
<?php include("../includes/footer.php"); ?>

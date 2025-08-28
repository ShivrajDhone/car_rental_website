<?php
session_start();
if (!isset($_SESSION['adminid']))
    header("Location: index.php");

include("../includes/db_connect.php");
include("../includes/header.php");
include("admin_navbar.php");

$query = "SELECT b.id, u.name, c.car_name, b.start_date, b.end_date, b.status, b.total_amount FROM bookings b
          JOIN users u ON b.user_id = u.id
          JOIN cars c ON b.car_id = c.id
          ORDER BY b.id DESC";
$result = mysqli_query($conn, $query);
?>
<div class="card shadow p-4">
    <h3 class="mb-4">Manage Bookings</h3>
    <table class="table table-bordered align-middle">
        <thead>
            <tr>
                <th>#</th>
                <th>User</th>
                <th>Car</th>
                <th>From</th>
                <th>To</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php $i = 1;
            while ($b = mysqli_fetch_assoc($result)) : ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><?= htmlspecialchars($b['name']) ?></td>
                    <td><?= htmlspecialchars($b['car_name']) ?></td>
                    <td><?= htmlspecialchars($b['start_date']) ?></td>
                    <td><?= htmlspecialchars($b['end_date']) ?></td>
                    <td><strong>₹<?= number_format($b['total_amount'], 2) ?></strong></td>
                    <td><?= htmlspecialchars($b['status']) ?></td>
                    <td>
                        <a href="approve_booking.php?id=<?= $b['id'] ?>" class="btn btn-sm btn-success">Approve</a>
                        <a href="cancel_booking.php?id=<?= $b['id'] ?>" class="btn btn-sm btn-danger">Cancel</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
<?php include("../includes/footer.php"); ?>

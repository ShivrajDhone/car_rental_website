<?php
session_start();
include("../includes/db_connect.php");
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = md5($_POST['password']);
    $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' AND password='$password' AND role='admin'");
    if (mysqli_fetch_assoc($result)) {
        $_SESSION['adminid'] = $email;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid admin credentials!";
    }
}
include("../includes/header.php");
?>
<div class="row justify-content-center">
  <div class="col-md-5">
    <div class="card mt-5 shadow">
      <div class="card-body">
        <h3 class="text-center mb-4">Admin Login</h3>
        <?php if (isset($error)): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
        <form method="POST" autocomplete="off">
          <input class="form-control mb-3" type="email" name="email" placeholder="Admin Email" required>
          <input class="form-control mb-3" type="password" name="password" placeholder="Password" required>
          <button class="btn btn-dark w-100" type="submit">Login</button>
        </form>
      </div>
    </div>
  </div>
</div>
<?php include("../includes/footer.php"); ?>

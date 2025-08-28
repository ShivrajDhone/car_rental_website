<?php
session_start();
include("../includes/db_connect.php");
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = md5($_POST['password']);
    $res = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' AND password='$password'");
    if ($user = mysqli_fetch_assoc($res)) {
        $_SESSION['uid'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        header("Location: index.php");
        exit();
    } else {
        $error = "Invalid email or password!";
    }
}
include("../includes/header.php");
?>
<div class="row justify-content-center">
  <div class="col-md-5">
    <div class="card shadow mt-5 p-4">
      <h3 class="text-center mb-4">User Login</h3>
      <?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
      <form method="POST" autocomplete="off">
        <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
        <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
        <button class="btn btn-primary w-100" type="submit">Login</button>
      </form>
      <div class="mt-3 text-center">
        <a href="register.php">New user? Register here</a>
      </div>
    </div>
  </div>
</div>
<?php include("../includes/footer.php"); ?>

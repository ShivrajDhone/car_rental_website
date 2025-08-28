<?php
include("../includes/db_connect.php");
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = md5($_POST['password']);
    mysqli_query($conn, "INSERT INTO users(name,email,password) VALUES('$name','$email','$password')");
    header("Location: login.php");
    exit();
}
include("../includes/header.php");
?>
<div class="row justify-content-center">
  <div class="col-md-5">
    <div class="card shadow mt-5 p-4">
      <h3 class="text-center mb-4">Register New Account</h3>
      <form method="POST">
        <input type="text" name="name" class="form-control mb-3" placeholder="Full Name" required>
        <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
        <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
        <button class="btn btn-success w-100" type="submit">Register</button>
      </form>
      <div class="mt-3 text-center">
        <a href="login.php">Already have an account? Login here</a>
      </div>
    </div>
  </div>
</div>
<?php include("../includes/footer.php"); ?>

<?php
session_start();
include("../config/db.php");

if(isset($_POST['login'])){

    $u = $_POST['username'];
    $p = $_POST['password'];

    // Prepared statement (SQL injection хамгаалалт)
    $stmt = $conn->prepare("SELECT * FROM customer WHERE username=? AND password=?");
    $stmt->bind_param("ss", $u, $p);
    $stmt->execute();
    $q = $stmt->get_result();

    if($q->num_rows > 0){
        $user = $q->fetch_assoc();

        // SESSION хадгалах (ХАМГИЙН ЧУХАЛ)
        $_SESSION['user'] = $user['username'];
        $_SESSION['cust_ID'] = $user['cust_ID'];

        header("Location: ../pages/home.php");
        exit;

    } else {
        $error = "Username эсвэл password буруу байна.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Login - RMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background: #f5f5f7; display:flex; align-items:center; justify-content:center; min-height:100vh; }
.login-card { background:#fff; border-radius:16px; padding:36px 32px; width:320px; }
.form-control { border-radius:8px; }
.btn-login { background:#714B67; color:#fff; width:100%; border:none; padding:10px; border-radius:8px; }
</style>
</head>
<body>

<div class="login-card">
  <h4 class="text-center">🍽 Login</h4>

  <?php if(isset($error)): ?>
    <div class="alert alert-danger py-2"><?= $error ?></div>
  <?php endif; ?>

  <form method="POST">
    <input name="username" class="form-control mb-2" placeholder="Username" required>
    <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
    <button name="login" class="btn-login">Sign in</button>
  </form>
</div>

</body>
</html>
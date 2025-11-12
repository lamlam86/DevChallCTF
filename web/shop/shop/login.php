<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $u = $_POST['username'] ?? '';
  $p = $_POST['password'] ?? '';

  if (!waf($u) || !waf($p)) {
    $msg = "<div class='notice error'>WAF blocked</div>";
  } else {
    $st = $mysqli->prepare("SELECT id FROM users WHERE username=? AND password=? LIMIT 1");
    $st->bind_param("ss", $u, $p);
    $st->execute();
    $res = $st->get_result();
    if ($res && $row = $res->fetch_assoc()) {
      $_SESSION['uid'] = (int)$row['id'];
      $_SESSION['username'] = $u;
      header("Location: index.php"); exit;
    }
    $msg = "<div class='notice error'>Sai tài khoản hoặc mật khẩu</div>";
  }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Login — Halloween CTF</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="css/auth.css">
</head>
<body class="auth-page">
  <div class="auth-card">

    <h1 class="auth-title">Login — Halloween CTF</h1>

    <?php if (!empty($msg)) echo $msg; ?>

    <form method="post" class="auth-form">
      <div class="field">
        <label for="user">Username</label>
        <input id="user" class="input" name="username" type="text" placeholder="Username" required>
      </div>

      <div class="field">
        <label for="pass">Password</label>
        <input id="pass" class="input" name="password" type="password" placeholder="•••" required>
      </div>

      <button class="btn btn-primary" type="submit">Login</button>

      <div class="auth-switch" style="margin-top:14px">
        <span>Already have account?</span>
        <a class="btn btn-outline" href="register.php">Register</a>
      </div>
    </form>

  </div>
</body>
</html>

<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = $_POST['username'] ?? '';
  $fullname = $_POST['fullname'] ?? '';
  $password = $_POST['password'] ?? '';

  if (!waf($username) || !waf($fullname) || !waf($password)) {
    $msg = "<div class='notice error'>WAF blocked</div>";
  } elseif (strlen($username) < 1 || strlen($username) > 32 ||
            strlen($fullname) < 1 || strlen($fullname) > 10 ||
            strlen($password) < 1 || strlen($password) > 32) {
    $msg = "<div class='notice error'>Invalid input</div>";
  } else {
    $chk = $mysqli->prepare("SELECT 1 FROM users WHERE username=? LIMIT 1");
    $chk->bind_param("s", $username);
    $chk->execute();
    if ($chk->get_result()->num_rows) {
      $msg = "<div class='notice error'>Username đã tồn tại, hãy chọn tên khác</div>";
    } else {
      $stmt = $mysqli->prepare("INSERT INTO users(username, fullname, password) VALUES(?,?,?)");
      $stmt->bind_param("sss", $username, $fullname, $password);
      $stmt->execute();
      $uid = $stmt->insert_id;
      $mysqli->query("INSERT INTO coins(coin, uid) VALUES (900, {$uid})");
      $msg = "<div class='notice success'>Đăng ký thành công! Bạn có 900 coins.</div>";
    }
  }
}
?>

<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Register</title>
  <link rel="stylesheet" href="css/auth.css">
</head>
<body>
  <main class="page">
    <section class="auth-card">
      <h2 class="auth-title">Register — Halloween CTF</h2>
      <?php if(isset($msg)) echo $msg; ?>
      <form method="post">
        <div class="form-row">
          <label>Username</label>
          <input class="input" name="username" placeholder="yourname" required>
        </div>
        <div class="form-row">
          <label>Fullname (≤ 10)</label>
          <input class="input" name="fullname" maxlength="10" placeholder="Your Name" required>
        </div>
        <div class="form-row">
          <label>Password</label>
          <input class="input" type="password" name="password" placeholder="••••••••" required>
        </div>
        <button class="btn" type="submit">Register</button>
      </form>
      <div class="actions">Already have account? <a href="login.php">Login</a></div>
    </section>
  </main>
</body>
</html>

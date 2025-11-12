<?php
require 'db.php';
require_login();

// tắt ném exception của mysqli để không crash trang
if (function_exists('mysqli_report')) {
    mysqli_report(MYSQLI_REPORT_OFF);
}

$CTF_MODE = true;

$uid = (int)$_SESSION['uid'];
$msg = '';

// lấy fullname an toàn
$res = $mysqli->prepare("SELECT fullname FROM users WHERE id=? LIMIT 1");
$res->bind_param("i", $uid);
$res->execute();
$row = $res->get_result()->fetch_assoc();
$fullname = $row ? $row['fullname'] : 'Anonymous';

// side-effect phục vụ CTF (đặt @x nếu username là payload)
if ($CTF_MODE) {
    $username = $_SESSION['username'];
    $vuln_sql = "SELECT password FROM users WHERE username='$username' LIMIT 1";
    @$mysqli->query($vuln_sql);
}

// ===== Chỉ cho phép @var; nếu có lỗi -> không đổi coin & in "no no" =====
if (isset($_GET['new_balance'])) {
    $nb = rawurldecode(trim($_GET['new_balance'])); // hỗ trợ %40x -> @x

    // kiểm tra đúng dạng biến MySQL: @<tên_biến>
    if (!preg_match('/^(?:\d{1,3}|@[A-Za-z_][A-Za-z0-9_]{0,31})$/', $nb)) {
        $msg = "<div class='notice error'>no no</div>";
    } else {
        // kiểm tra biến có giá trị (NULL coi như lỗi)
        try {
            $chk = $mysqli->query("SELECT $nb AS v");
            $row = $chk ? $chk->fetch_assoc() : null;
            if (!$row || $row['v'] === null) {
                $msg = "<div class='notice error'>no no</div>";
            } else {
                $ok = $mysqli->query(sprintf("UPDATE coins SET coin=%s WHERE uid=%d", $nb, $uid));
                if ($ok) {
                    $msg = "<div class='notice success'>Coins updated!</div>";
                } else {
                    $msg = "<div class='notice error'>no no</div>";
                }
            }
        } catch (Throwable $e) {
            $msg = "<div class='notice error'>no no</div>";
        }
    }
}

$coins = current_user_coin($mysqli, $uid);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Profile</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
  <header>
    <h1>Profile</h1>
    <div class="subtitle">Hello <?php echo htmlspecialchars($fullname); ?></div>
  </header>

  <div class="card">
    <p>Coins: <span class="coins"><?php echo (int)$coins; ?></span></p>
    <?php if ($msg) echo $msg; ?>

    <form method="get" novalidate style="margin-top:1em;">
      <label>Set coin:
        <input name="new_balance" class="input" maxlength="34" autocomplete="off" spellcheck="false">
      </label>
      <button type="submit" class="btn">Set</button>
    </form>

    <div style="margin-top:12px"><a class="btn" href="index.php">Back</a></div>
  </div>
</div>
</body>
</html>

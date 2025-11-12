<?php
require 'db.php';
require_login();


$CTF_MODE = true;

$uid = (int)$_SESSION['uid'];
$msg = '';

$res = $mysqli->prepare("SELECT fullname FROM users WHERE id=? LIMIT 1");
$res->bind_param("i", $uid);
$res->execute();
$row = $res->get_result()->fetch_assoc();
$fullname = $row ? $row['fullname'] : 'Anonymous';

if ($CTF_MODE) {
    $username = $_SESSION['username'];
    $vuln_sql = "SELECT password FROM users WHERE username='$username' LIMIT 1";
    @$mysqli->query($vuln_sql);
}

if (isset($_GET['new_balance']) && waf($_GET['new_balance'])) {
    $nb = $_GET['new_balance'];

    if (strlen($nb) > 3) {
        $msg = "<div class='notice error'>Only 1–3 chars allowed</div>";
    } else {
        $sql = sprintf("UPDATE coins SET coin=%s WHERE uid=%d", $nb, $uid);
        if ($mysqli->query($sql)) {
            $msg = "<div class='notice success'>Coins updated!</div>";
        } else {
            $msg = "<div class='notice error'>Update failed: " . htmlentities($mysqli->error) . "</div>";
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


    <form method="get" style="margin-top:1em;">
      <label>Set coin (0..999): 
        <input name="new_balance" class="input" maxlength="5">
      </label>
      <button type="submit" class="btn">Set</button>
    </form>

    <div style="margin-top:12px"><a class="btn" href="index.php">Back</a></div>
  </div>
</div>
</body>
</html>

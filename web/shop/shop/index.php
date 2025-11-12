<?php
require 'db.php';
require_login();

$uid=(int)$_SESSION['uid'];
$coins = current_user_coin($mysqli, $uid);
$msg = $_GET['msg'] ?? '';

$items = $mysqli->query("SELECT id,name,price,is_flag FROM items ORDER BY id")->fetch_all(MYSQLI_ASSOC);

if(isset($_GET['buy'])){
  $id=(int)$_GET['buy'];
  $stmt=$mysqli->prepare("SELECT id,name,price,is_flag FROM items WHERE id=?");
  $stmt->bind_param("i",$id); $stmt->execute();
  $item=$stmt->get_result()->fetch_assoc();
  if(!$item){ $msg="<div class='notice error'>Item not found</div>"; }
  else if($coins < (int)$item['price']){ $msg="<div class='notice error'>Not enough coins</div>"; }
  else {
    $new = $coins - (int)$item['price'];
    $u=$mysqli->prepare("UPDATE coins SET coin=? WHERE uid=?");
    $u->bind_param("ii",$new,$uid); $u->execute();
    $coins=$new;
    if((int)$item['is_flag']===1){
      $f=$mysqli->prepare("SELECT flag FROM items WHERE id=?");
      $f->bind_param("i",$id); $f->execute();
      $flag=$f->get_result()->fetch_assoc()['flag'] ?? '(no flag)';
      $msg="<div class='notice success'>Bought {$item['name']} — FLAG: <code>{$flag}</code></div>";
    } else {
      $msg="<div class='notice success'>Bought {$item['name']}! Remaining: {$coins}</div>";
    }
  }
}
?>
<!doctype html><html><head>
<meta charset="utf-8"><title>Halloween CTF Marketplace</title>
<link rel="stylesheet" href="css/style.css">
</head><body>
<div class="container">

<header>
  <div>
    <h1>Halloween CTF — Marketplace</h1>
    <div class="subtitle">Coins khởi đầu 900 — Flag giá 1000</div>
  </div>
  <div style="text-align:right">
    <div class="subtitle">Hi, <?php echo htmlentities($_SESSION['username']); ?></div>
    <div>Coins: <span class="coins"><?php echo $coins; ?></span></div>
  </div>
</header>

<?php if($msg) echo $msg; ?>

<div class="card">
  <div style="display:flex;justify-content:space-between;align-items:center;">
    <h2>Marketplace</h2>
    <div>
      <a class="btn" href="profile.php">Profile</a>
      <a class="btn" href="bet.php" style="margin-left:8px">Bet (T1 vs KT)</a>
      <a class="btn" href="logout.php" style="margin-left:8px">Logout</a>
    </div>
  </div>

  <div class="items-grid" style="margin-top:12px;">
    <?php foreach($items as $it): ?>
      <div class="item <?php echo ((int)$it['is_flag']===1)?'flag':''; ?>">
        <div>
          <div class="title"><?php echo htmlentities($it['name']); ?></div>
          <div class="desc">Price</div>
        </div>
        <div style="display:flex;align-items:center;justify-content:space-between;margin-top:12px">
          <div class="price"><?php echo (int)$it['price']; ?></div>
          <a class="btn" href="?buy=<?php echo (int)$it['id']; ?>">Buy</a>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<footer>© Halloween CTF</footer>
</div>
</body></html>

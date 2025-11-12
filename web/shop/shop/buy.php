<?php
require 'db.php'; require_login();
$uid=(int)$_SESSION['uid'];
$id=(int)($_GET['id']??0);

$stmt=$mysqli->prepare("SELECT id,name,price,is_flag,flag FROM items WHERE id=?");
$stmt->bind_param("i",$id); $stmt->execute();
$item=$stmt->get_result()->fetch_assoc();
if(!$item){ header("Location: index.php?msg=".urlencode("Item not found")); exit; }

$coins = current_user_coin($mysqli, $uid);
if($coins < (int)$item['price']){
  header("Location: index.php?msg=".urlencode("Not enough coins")); exit;
}

$new = $coins - (int)$item['price'];
$u=$mysqli->prepare("UPDATE coins SET coin=? WHERE uid=?");
$u->bind_param("ii",$new,$uid); $u->execute();

if((int)$item['is_flag']===1){
  header("Location: index.php?msg=".urlencode("Bought ".$item['name']." — FLAG: ".$item['flag']));
} else {
  header("Location: index.php?msg=".urlencode("Bought ".$item['name']."! Remaining: ".$new));
}
exit;

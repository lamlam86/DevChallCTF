<?php
session_start();

$DB_HOST = getenv('DB_HOST') ?: 'mysql';
$DB_NAME = getenv('DB_NAME') ?: 'ctfd_chall';
$DB_USER = getenv('DB_USER') ?: 'ctfd';
$DB_PASS = getenv('DB_PASS') ?: 'ctfdpass';

$mysqli = @new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($mysqli->connect_errno) { die("DB connect error"); }
$mysqli->set_charset('utf8mb4');

function waf($s) {
    if (is_array($s)) return false;

    $s = (string)$s;
    for ($i=0; $i<2; $i++) {
        $d = rawurldecode($s);
        if ($d === $s) break;
        $s = $d;
    }
    $s = preg_replace('/\/\*.*?\*\//s', '', $s);
    $s = preg_replace('/[\x00-\x1F\x7F]/', '', $s);

    if (preg_match('/\b(select|union|update|delete|insert|drop|alter|truncate|create|replace|sleep|benchmark|load_file|outfile|infile)\b/i', $s)) {
        return false;
    }
    if (preg_match('/[()|&;]/', $s)) return false;
    return strlen((string)$s) <= 64;
}

function require_login() {
  if (empty($_SESSION['uid'])) { header('Location: login.php'); exit; }
}

function current_user_coin(mysqli $db, int $uid): int {
  $q = $db->prepare("SELECT coin FROM coins WHERE uid=?");
  $q->bind_param("i", $uid);
  $q->execute();
  $r = $q->get_result()->fetch_assoc();
  return $r ? (int)$r['coin'] : 0;
}

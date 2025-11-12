<?php
require 'db.php';
require_login();

$uid    = (int)($_SESSION['uid'] ?? 0);
$coins  = current_user_coin($mysqli, $uid);
$msg    = '';
$result = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $choice = $_POST['choice'] ?? '';
    $bet    = isset($_POST['bet']) ? (int)$_POST['bet'] : 0;

    if (!in_array($choice, ['T1','KT'], true)) {
        $msg = '<div class="notice error">Invalid choice</div>';
    } elseif ($bet <= 0) {
        $msg = '<div class="notice error">Bet must be positive</div>';
    } elseif ($bet > $coins) {
        $msg = '<div class="notice error">Not enough coins</div>';
    } else {
        $winner = ($choice === 'T1') ? 'KT' : 'T1'; // rigged
        $new = $coins - $bet;

        $u = $mysqli->prepare('UPDATE coins SET coin=? WHERE uid=? AND coin>=?');
        $u->bind_param('iii', $new, $uid, $bet);
        $u->execute();

        $coins = $new;
        $result = [
            'player_choice' => $choice,
            'winner'        => $winner,
            'bet'           => $bet,
            'remaining'     => $new,
        ];
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Bet — T1 vs KT</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
  <header>
    <h1>Bet Arena — T1 vs KT</h1>
    <div class="subtitle">Coins: <span class="coins"><?php echo (int)$coins; ?></span></div>
  </header>

  <div class="card bet-hero">
    <?php if ($msg) { echo $msg; } ?>

    <?php if ($result === null): ?>
      <h3>Place your bet</h3>
      <form method="post" class="bet-row">
        <div class="team-pick">
          <label class="team-option">
            <input type="radio" name="choice" value="T1" checked>
            <img src="assets/t1.svg" alt="T1"><span>T1</span>
          </label>
          <label class="team-option">
            <input type="radio" name="choice" value="KT">
            <img src="assets/kt.svg" alt="KT"><span>KT</span>
          </label>
        </div>
        <input class="input amount-input" type="number" name="bet" min="1" max="<?php echo (int)$coins; ?>" placeholder="Amount" required>
        <button class="btn btn-lg" type="submit">Bet</button>
      </form>

    <?php else: ?>
      <div class="lose-overlay" id="loseOverlay"><div class="lose-text">LOSE</div></div>

      <h3>Fight!</h3>
      <div class="arena">
        <div class="fight-wrap" id="arena">
          <div class="logo-box">
            <img id="p1" src="assets/<?php echo strtolower($result['player_choice']); ?>.svg" alt="<?php echo htmlspecialchars($result['player_choice']); ?>">
            <div style="margin-top:10px;font-weight:800"><?php echo htmlspecialchars($result['player_choice']); ?></div>
          </div>
          <div class="vs">VS</div>
          <div class="logo-box">
            <img id="p2" src="assets/<?php echo strtolower($result['winner']); ?>.svg" alt="<?php echo htmlspecialchars($result['winner']); ?>">
            <div style="margin-top:10px;font-weight:800"><?php echo htmlspecialchars($result['winner']); ?></div>
          </div>
        </div>
      </div>

      <div class="winner-note" style="font-size:18px;margin-top:6px">
        Result: <strong><?php echo htmlspecialchars($result['winner']); ?></strong> wins —
        you lost <?php echo (int)$result['bet']; ?> coins.
        Remaining: <?php echo (int)$result['remaining']; ?>.
      </div>
      <div style="margin-top:14px"><a class="btn" href="index.php">Back to Marketplace</a></div>

      <script>
        const arena = document.getElementById('arena');
        const p1 = document.getElementById('p1');   
        const p2 = document.getElementById('p2');  
        const overlay = document.getElementById('loseOverlay');

        function spark() {
          const r = arena.getBoundingClientRect();
          const s = document.createElement('span');
          s.className = 'spark';
          s.style.left = (r.width/2 - 5) + 'px';
          s.style.top  = (r.height/2 - 5) + 'px';
          arena.appendChild(s);
          setTimeout(()=>s.remove(), 420);
        }
        function flash(){ const f=document.createElement('div'); f.className='flash'; arena.appendChild(f); setTimeout(()=>f.remove(),150); }
        function clean(el){ el.classList.remove('punchL','punchR','hitL','hitR'); }

        function punch(attacker, defender, dir){
          arena.classList.add('shake');
          attacker.classList.add(dir==='L' ? 'punchL' : 'punchR');
          defender.classList.add(dir==='L' ? 'hitR' : 'hitL');
          spark(); flash();
          setTimeout(()=>{
            arena.classList.remove('shake');
            clean(attacker); clean(defender);
          }, 460);
        }

        setTimeout(()=>punch(p1,p2,'L'), 120);
        setTimeout(()=>punch(p2,p1,'R'), 620);
        setTimeout(()=>punch(p1,p2,'L'), 1120);
        setTimeout(()=>punch(p2,p1,'R'), 1620);


        setTimeout(()=>{ if(overlay) overlay.style.display='flex'; }, 2100);
    
        setTimeout(()=>{ if(overlay) overlay.classList.add('hide'); }, 4200);
      </script>
    <?php endif; ?>
  </div>
</div>
</body>
</html>

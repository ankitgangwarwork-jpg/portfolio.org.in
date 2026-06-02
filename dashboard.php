<?php
$password = "ankit123";
session_start();

if (isset($_POST['pwd'])) {
    if ($_POST['pwd'] === $password) {
        $_SESSION['auth'] = true;
    } else {
        $error = "Access Denied!";
    }
}
if (isset($_GET['logout'])) { session_destroy(); header("Location: dashboard.php"); exit; }

if (!isset($_SESSION['auth'])) {
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard Login</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Rajdhani:wght@300;400;600&display=swap');
*{margin:0;padding:0;box-sizing:border-box;}
body{
  background:#050510;
  display:flex;align-items:center;justify-content:center;
  min-height:100vh;
  font-family:'Rajdhani',sans-serif;
  overflow:hidden;
}
.bg{
  position:fixed;inset:0;
  background: radial-gradient(ellipse at 20% 50%, rgba(198,255,0,0.08) 0%, transparent 60%),
              radial-gradient(ellipse at 80% 20%, rgba(0,212,255,0.06) 0%, transparent 50%),
              radial-gradient(ellipse at 60% 80%, rgba(198,255,0,0.05) 0%, transparent 50%);
}
.grid-bg{
  position:fixed;inset:0;
  background-image: linear-gradient(rgba(198,255,0,0.03) 1px, transparent 1px),
                    linear-gradient(90deg, rgba(198,255,0,0.03) 1px, transparent 1px);
  background-size:50px 50px;
}
.login-wrap{
  position:relative;z-index:10;
  width:400px;
  animation: fadeUp 0.8s ease;
}
@keyframes fadeUp{from{opacity:0;transform:translateY(30px);}to{opacity:1;transform:translateY(0);}}
.login-box{
  background: rgba(255,255,255,0.03);
  backdrop-filter: blur(20px);
  border: 1px solid rgba(198,255,0,0.2);
  padding: 50px 40px;
  text-align:center;
  box-shadow: 0 0 60px rgba(198,255,0,0.05), inset 0 1px 0 rgba(198,255,0,0.1);
}
.icon{font-size:2.5rem;margin-bottom:20px;filter:drop-shadow(0 0 20px #c6ff00);}
h2{
  font-family:'Orbitron',monospace;
  font-size:1.4rem;font-weight:900;
  color:#c6ff00;
  letter-spacing:6px;
  margin-bottom:6px;
  text-shadow:0 0 30px rgba(198,255,0,0.5);
}
.sub{color:rgba(255,255,255,0.3);font-size:0.8rem;letter-spacing:3px;margin-bottom:36px;}
input[type=password]{
  width:100%;padding:14px 16px;
  background:rgba(255,255,255,0.05);
  border:1px solid rgba(198,255,0,0.2);
  color:#fff;font-family:'Rajdhani',sans-serif;font-size:1rem;
  outline:none;margin-bottom:16px;
  transition:all 0.3s;letter-spacing:3px;
}
input[type=password]:focus{border-color:#c6ff00;background:rgba(198,255,0,0.05);box-shadow:0 0 20px rgba(198,255,0,0.1);}
button{
  width:100%;padding:14px;
  background:linear-gradient(135deg,#c6ff00,#8bc400);
  color:#050510;border:none;cursor:pointer;
  font-family:'Orbitron',monospace;font-weight:700;
  font-size:0.85rem;letter-spacing:4px;
  transition:all 0.3s;
  box-shadow:0 0 30px rgba(198,255,0,0.3);
}
button:hover{transform:translateY(-2px);box-shadow:0 0 50px rgba(198,255,0,0.5);}
.error{color:#ff4466;font-size:0.8rem;margin-top:14px;letter-spacing:1px;}
.corner{position:absolute;width:20px;height:20px;border-color:#c6ff00;border-style:solid;}
.corner.tl{top:-1px;left:-1px;border-width:2px 0 0 2px;}
.corner.tr{top:-1px;right:-1px;border-width:2px 2px 0 0;}
.corner.bl{bottom:-1px;left:-1px;border-width:0 0 2px 2px;}
.corner.br{bottom:-1px;right:-1px;border-width:0 2px 2px 0;}
</style>
</head>
<body>
<div class="bg"></div>
<div class="grid-bg"></div>
<div class="login-wrap">
  <div class="login-box">
    <div class="corner tl"></div><div class="corner tr"></div>
    <div class="corner bl"></div><div class="corner br"></div>
    <div class="icon">⚡</div>
    <h2>ANALYTICS</h2>
    <p class="sub">ANKIT GANGWAR / PORTFOLIO</p>
    <form method="POST">
      <input type="password" name="pwd" placeholder="ENTER PASSWORD" autofocus>
      <button type="submit">ACCESS DASHBOARD →</button>
      <?php if(isset($error)) echo "<p class='error'>⚠ $error</p>"; ?>
    </form>
  </div>
</div>
</body></html>
<?php exit; }

// ---- DATA ----
$conn = new mysqli("localhost","root","","portfolio_db");
$total      = $conn->query("SELECT COUNT(*) as c FROM visitors")->fetch_assoc()['c'];
$today      = $conn->query("SELECT COUNT(*) as c FROM visitors WHERE DATE(visited_at)=CURDATE()")->fetch_assoc()['c'];
$week       = $conn->query("SELECT COUNT(*) as c FROM visitors WHERE visited_at>=DATE_SUB(NOW(),INTERVAL 7 DAY)")->fetch_assoc()['c'];
$unique     = $conn->query("SELECT COUNT(DISTINCT ip_address) as c FROM visitors")->fetch_assoc()['c'];
$pages_r    = $conn->query("SELECT page,COUNT(*) as cnt FROM visitors GROUP BY page ORDER BY cnt DESC LIMIT 6");
$device_r   = $conn->query("SELECT device,COUNT(*) as cnt FROM visitors GROUP BY device");
$country_r  = $conn->query("SELECT country,COUNT(*) as cnt FROM visitors GROUP BY country ORDER BY cnt DESC LIMIT 5");
$browser_r  = $conn->query("SELECT browser,COUNT(*) as cnt FROM visitors GROUP BY browser ORDER BY cnt DESC");
$daily_r    = $conn->query("SELECT DATE(visited_at) as day,COUNT(*) as cnt FROM visitors WHERE visited_at>=DATE_SUB(NOW(),INTERVAL 7 DAY) GROUP BY DATE(visited_at) ORDER BY day ASC");
$recent_r   = $conn->query("SELECT * FROM visitors ORDER BY visited_at DESC LIMIT 8");

$devices=[]; while($r=$device_r->fetch_assoc()) $devices[]=$r;
$browsers=[]; while($r=$browser_r->fetch_assoc()) $browsers[]=$r;
$daily=[]; while($r=$daily_r->fetch_assoc()) $daily[]=$r;
$dtotal=array_sum(array_column($devices,'cnt'))?:1;
$btotal=array_sum(array_column($browsers,'cnt'))?:1;
$dmax=1; foreach($daily as $d) if($d['cnt']>$dmax) $dmax=$d['cnt'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Analytics — Ankit Gangwar</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@400;600;700;900&family=Rajdhani:wght@300;400;500;600;700&display=swap');

:root{
  --lime:#c6ff00;
  --lime2:#8bc400;
  --cyan:#00d4ff;
  --bg:#050510;
  --card:rgba(255,255,255,0.03);
  --border:rgba(198,255,0,0.15);
  --text:#e8e8f0;
  --muted:rgba(255,255,255,0.35);
}
*{margin:0;padding:0;box-sizing:border-box;}
body{
  background:var(--bg);color:var(--text);
  font-family:'Rajdhani',sans-serif;
  min-height:100vh;overflow-x:hidden;
}

/* BG FX */
body::before{
  content:'';position:fixed;inset:0;z-index:0;
  background:
    radial-gradient(ellipse at 10% 20%,rgba(198,255,0,0.07) 0%,transparent 50%),
    radial-gradient(ellipse at 90% 80%,rgba(0,212,255,0.05) 0%,transparent 50%),
    radial-gradient(ellipse at 50% 50%,rgba(198,255,0,0.03) 0%,transparent 70%);
  pointer-events:none;
}
.grid-lines{
  position:fixed;inset:0;z-index:0;
  background-image:linear-gradient(rgba(198,255,0,0.025) 1px,transparent 1px),
                   linear-gradient(90deg,rgba(198,255,0,0.025) 1px,transparent 1px);
  background-size:60px 60px;
  pointer-events:none;
}

/* HEADER */
header{
  position:sticky;top:0;z-index:100;
  display:flex;align-items:center;justify-content:space-between;
  padding:16px 32px;
  background:rgba(5,5,16,0.85);
  backdrop-filter:blur(20px);
  border-bottom:1px solid var(--border);
  box-shadow:0 4px 30px rgba(0,0,0,0.5);
}
.logo-area{display:flex;align-items:center;gap:16px;}
.pulse-ring{
  width:36px;height:36px;border-radius:50%;
  border:2px solid var(--lime);
  display:flex;align-items:center;justify-content:center;
  position:relative;
}
.pulse-ring::before{
  content:'';position:absolute;
  width:100%;height:100%;border-radius:50%;
  border:2px solid var(--lime);
  animation:ring 2s infinite;
}
@keyframes ring{0%{transform:scale(1);opacity:0.8;}100%{transform:scale(1.8);opacity:0;}}
.pulse-dot{width:10px;height:10px;background:var(--lime);border-radius:50%;box-shadow:0 0 10px var(--lime);}
.logo-text h1{
  font-family:'Orbitron',monospace;
  font-size:0.9rem;font-weight:900;
  color:var(--lime);letter-spacing:5px;
  text-shadow:0 0 20px rgba(198,255,0,0.4);
}
.logo-text p{color:var(--muted);font-size:0.7rem;letter-spacing:3px;margin-top:2px;}
.header-right{display:flex;align-items:center;gap:20px;}
.live-badge{
  display:flex;align-items:center;gap:8px;
  background:rgba(198,255,0,0.08);
  border:1px solid rgba(198,255,0,0.2);
  padding:6px 14px;font-size:0.72rem;
  color:var(--lime);letter-spacing:2px;
}
.live-dot{width:6px;height:6px;background:var(--lime);border-radius:50%;animation:blink 1s infinite;}
@keyframes blink{0%,100%{opacity:1;}50%{opacity:0.2;};}
.logout-btn{
  font-family:'Orbitron',monospace;font-size:0.65rem;
  color:var(--muted);text-decoration:none;letter-spacing:2px;
  border:1px solid rgba(255,255,255,0.1);padding:7px 16px;
  transition:all 0.3s;
}
.logout-btn:hover{color:var(--lime);border-color:var(--lime);box-shadow:0 0 15px rgba(198,255,0,0.2);}

/* MAIN */
main{position:relative;z-index:1;padding:30px 32px;max-width:1300px;margin:0 auto;}

.section-title{
  font-family:'Orbitron',monospace;font-size:0.6rem;
  color:var(--muted);letter-spacing:5px;
  margin-bottom:18px;display:flex;align-items:center;gap:12px;
}
.section-title::after{content:'';flex:1;height:1px;background:linear-gradient(90deg,var(--border),transparent);}

/* STAT CARDS */
.stats-grid{
  display:grid;grid-template-columns:repeat(4,1fr);
  gap:16px;margin-bottom:30px;
}
.stat-card{
  background:var(--card);
  backdrop-filter:blur(10px);
  border:1px solid var(--border);
  padding:28px 24px;
  position:relative;overflow:hidden;
  transition:all 0.3s;
  animation:fadeUp 0.6s ease both;
}
.stat-card:nth-child(1){animation-delay:0.1s;}
.stat-card:nth-child(2){animation-delay:0.2s;}
.stat-card:nth-child(3){animation-delay:0.3s;}
.stat-card:nth-child(4){animation-delay:0.4s;}
@keyframes fadeUp{from{opacity:0;transform:translateY(20px);}to{opacity:1;transform:translateY(0);}}
.stat-card:hover{
  border-color:rgba(198,255,0,0.4);
  transform:translateY(-4px);
  box-shadow:0 20px 60px rgba(0,0,0,0.4),0 0 30px rgba(198,255,0,0.08);
}
.stat-card::before{
  content:'';position:absolute;top:0;left:0;right:0;height:2px;
  background:linear-gradient(90deg,transparent,var(--lime),transparent);
}
.stat-card::after{
  content:'';position:absolute;bottom:0;right:0;
  width:80px;height:80px;
  background:radial-gradient(circle,rgba(198,255,0,0.06),transparent 70%);
}
.stat-icon{font-size:1.4rem;margin-bottom:14px;filter:drop-shadow(0 0 8px var(--lime));}
.stat-label{
  font-size:0.7rem;color:var(--muted);
  letter-spacing:3px;margin-bottom:10px;
}
.stat-value{
  font-family:'Orbitron',monospace;
  font-size:3rem;font-weight:900;
  color:var(--lime);line-height:1;
  text-shadow:0 0 30px rgba(198,255,0,0.4);
  transition:all 0.3s;
}
.stat-sub{font-size:0.72rem;color:var(--muted);margin-top:8px;letter-spacing:1px;}

/* GRID LAYOUTS */
.row-3{display:grid;grid-template-columns:1.2fr 0.9fr 0.9fr;gap:16px;margin-bottom:20px;}
.row-2{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px;}

/* CARDS */
.card{
  background:var(--card);
  backdrop-filter:blur(10px);
  border:1px solid var(--border);
  padding:24px;
  position:relative;overflow:hidden;
  transition:all 0.3s;
  animation:fadeUp 0.7s ease both;
}
.card:hover{border-color:rgba(198,255,0,0.25);box-shadow:0 10px 40px rgba(0,0,0,0.3);}
.card-title{
  font-family:'Orbitron',monospace;font-size:0.6rem;
  color:var(--muted);letter-spacing:4px;
  margin-bottom:20px;display:flex;align-items:center;gap:8px;
}
.card-title span{color:var(--lime);}

/* CHART BARS */
.chart-area{
  display:flex;align-items:flex-end;gap:10px;
  height:100px;padding-bottom:28px;position:relative;
}
.chart-area::after{
  content:'';position:absolute;bottom:24px;left:0;right:0;
  height:1px;background:var(--border);
}
.chart-col{flex:1;display:flex;flex-direction:column;align-items:center;gap:8px;height:100%;}
.chart-col-bar{
  width:100%;border-radius:4px 4px 0 0;
  background:linear-gradient(180deg,var(--lime),var(--lime2));
  box-shadow:0 0 15px rgba(198,255,0,0.3);
  transition:height 1.2s cubic-bezier(0.34,1.56,0.64,1);
  min-height:4px;position:relative;
}
.chart-col-bar::after{
  content:'';position:absolute;top:0;left:0;right:0;height:40%;
  background:rgba(255,255,255,0.2);border-radius:4px 4px 0 0;
}
.chart-label{
  font-family:'Orbitron',monospace;font-size:0.5rem;
  color:var(--muted);letter-spacing:1px;
}
.chart-count{
  font-family:'Orbitron',monospace;font-size:0.55rem;
  color:var(--lime);position:absolute;top:-20px;left:50%;transform:translateX(-50%);
  white-space:nowrap;
}

/* BAR ITEMS */
.bar-item{margin-bottom:14px;}
.bar-top{display:flex;justify-content:space-between;align-items:center;margin-bottom:7px;}
.bar-name{font-size:0.85rem;font-weight:600;letter-spacing:1px;}
.bar-num{
  font-family:'Orbitron',monospace;font-size:0.7rem;
  color:var(--lime);
}
.bar-track{
  height:5px;background:rgba(255,255,255,0.06);
  border-radius:10px;overflow:hidden;
}
.bar-fill{
  height:100%;border-radius:10px;
  background:linear-gradient(90deg,var(--lime),var(--cyan));
  box-shadow:0 0 10px rgba(198,255,0,0.4);
  transition:width 1.2s cubic-bezier(0.34,1.56,0.64,1);
}

/* DEVICE PILLS */
.device-grid{display:flex;flex-direction:column;gap:14px;}
.device-row{
  display:flex;align-items:center;gap:12px;
  padding:12px 14px;
  background:rgba(255,255,255,0.03);
  border:1px solid rgba(255,255,255,0.06);
  transition:all 0.3s;
}
.device-row:hover{border-color:var(--border);background:rgba(198,255,0,0.03);}
.device-emoji{font-size:1.2rem;}
.device-info{flex:1;}
.device-name{font-weight:600;font-size:0.9rem;letter-spacing:1px;}
.device-bar-mini{height:3px;background:rgba(255,255,255,0.06);border-radius:10px;margin-top:5px;}
.device-bar-fill{height:100%;border-radius:10px;transition:width 1.2s ease;}
.device-pct{
  font-family:'Orbitron',monospace;font-size:0.8rem;
  font-weight:700;
}

/* TABLE */
.table-wrap{overflow-x:auto;}
table{width:100%;border-collapse:collapse;}
thead tr{border-bottom:1px solid var(--border);}
th{
  font-family:'Orbitron',monospace;font-size:0.55rem;
  color:var(--muted);letter-spacing:3px;
  padding:10px 14px;text-align:left;font-weight:400;
}
tbody tr{
  border-bottom:1px solid rgba(255,255,255,0.04);
  transition:all 0.2s;
}
tbody tr:hover{background:rgba(198,255,0,0.03);}
td{padding:13px 14px;font-size:0.85rem;font-weight:500;}
.tag{
  display:inline-block;
  background:rgba(198,255,0,0.1);
  color:var(--lime);
  border:1px solid rgba(198,255,0,0.2);
  padding:3px 10px;
  font-family:'Orbitron',monospace;font-size:0.6rem;
  letter-spacing:1px;border-radius:2px;
}
.tag.cyan{background:rgba(0,212,255,0.08);color:var(--cyan);border-color:rgba(0,212,255,0.2);}
.mono{font-family:'Orbitron',monospace;font-size:0.65rem;color:var(--muted);}

/* NO DATA */
.no-data{
  text-align:center;padding:30px;
  color:var(--muted);font-size:0.85rem;letter-spacing:2px;
}

@media(max-width:900px){
  .stats-grid{grid-template-columns:1fr 1fr;}
  .row-3,.row-2{grid-template-columns:1fr;}
  main{padding:16px;}
  header{padding:14px 16px;}
  .stat-value{font-size:2.2rem;}
}
</style>
</head>
<body>
<div class="grid-lines"></div>

<header>
  <div class="logo-area">
    <div class="pulse-ring"><div class="pulse-dot"></div></div>
    <div class="logo-text">
      <h1>ANALYTICS</h1>
      <p>ANKIT GANGWAR · PORTFOLIO TRACKER</p>
    </div>
  </div>
  <div class="header-right">
    <div class="live-badge"><div class="live-dot"></div> LIVE DATA</div>
    <a href="?logout=1" class="logout-btn">LOGOUT →</a>
  </div>
</header>

<main>

  <!-- STATS -->
  <div class="section-title">OVERVIEW</div>
  <div class="stats-grid">
    <div class="stat-card">
      <div class="stat-icon">👁️</div>
      <div class="stat-label">TOTAL VISITS</div>
      <div class="stat-value" data-target="<?=$total?>"><?=$total?></div>
      <div class="stat-sub">All time page views</div>
    </div>
    <div class="stat-card">
      <div class="stat-icon">📅</div>
      <div class="stat-label">TODAY</div>
      <div class="stat-value" data-target="<?=$today?>"><?=$today?></div>
      <div class="stat-sub"><?=date('d M Y')?></div>
    </div>
    <div class="stat-card">
      <div class="stat-icon">📊</div>
      <div class="stat-label">THIS WEEK</div>
      <div class="stat-value" data-target="<?=$week?>"><?=$week?></div>
      <div class="stat-sub">Last 7 days</div>
    </div>
    <div class="stat-card">
      <div class="stat-icon">🌐</div>
      <div class="stat-label">UNIQUE VISITORS</div>
      <div class="stat-value" data-target="<?=$unique?>"><?=$unique?></div>
      <div class="stat-sub">Distinct IPs</div>
    </div>
  </div>

  <!-- ROW 3 -->
  <div class="section-title">BREAKDOWN</div>
  <div class="row-3">

    <!-- Daily Chart -->
    <div class="card">
      <div class="card-title">📈 <span>LAST 7 DAYS</span></div>
      <div class="chart-area">
        <?php if(empty($daily)): ?>
          <div class="no-data">No data yet — visit your portfolio!</div>
        <?php else: foreach($daily as $d):
          $h = round(($d['cnt']/$dmax)*80);
        ?>
        <div class="chart-col">
          <div style="flex:1;display:flex;align-items:flex-end;width:100%;position:relative;">
            <div class="chart-col-bar" style="height:<?=$h?>px;width:100%;">
              <span class="chart-count"><?=$d['cnt']?></span>
            </div>
          </div>
          <div class="chart-label"><?=strtoupper(date('D',strtotime($d['day'])))?></div>
        </div>
        <?php endforeach; endif; ?>
      </div>
    </div>

    <!-- Devices -->
    <div class="card">
      <div class="card-title">📱 <span>DEVICES</span></div>
      <?php
        $dev_icons=['desktop'=>'🖥️','mobile'=>'📱','tablet'=>'📟'];
        $dev_colors=['desktop'=>'#c6ff00','mobile'=>'#00d4ff','tablet'=>'#ff6b6b'];
      ?>
      <div class="device-grid">
        <?php foreach($devices as $d):
          $pct=round(($d['cnt']/$dtotal)*100);
          $icon=$dev_icons[$d['device']]??'💻';
          $color=$dev_colors[$d['device']]??'#c6ff00';
        ?>
        <div class="device-row">
          <div class="device-emoji"><?=$icon?></div>
          <div class="device-info">
            <div class="device-name"><?=ucfirst($d['device'])?></div>
            <div class="device-bar-mini">
              <div class="device-bar-fill" style="width:<?=$pct?>%;background:<?=$color?>;box-shadow:0 0 8px <?=$color?>40;"></div>
            </div>
          </div>
          <div class="device-pct" style="color:<?=$color?>"><?=$pct?>%</div>
        </div>
        <?php endforeach; ?>
        <?php if(empty($devices)): ?><div class="no-data">No device data</div><?php endif; ?>
      </div>
    </div>

    <!-- Browsers -->
    <div class="card">
      <div class="card-title">🌐 <span>BROWSERS</span></div>
      <?php foreach($browsers as $b):
        $pct=round(($b['cnt']/$btotal)*100);
      ?>
      <div class="bar-item">
        <div class="bar-top">
          <span class="bar-name"><?=htmlspecialchars($b['browser'])?></span>
          <span class="bar-num"><?=$b['cnt']?></span>
        </div>
        <div class="bar-track">
          <div class="bar-fill" style="width:<?=$pct?>%"></div>
        </div>
      </div>
      <?php endforeach; ?>
      <?php if(empty($browsers)): ?><div class="no-data">No browser data</div><?php endif; ?>
    </div>
  </div>

  <!-- ROW 2 -->
  <div class="row-2">

    <!-- Top Pages -->
    <div class="card">
      <div class="card-title">📄 <span>TOP PAGES</span></div>
      <?php $ptotal=$total?:1; while($r=$pages_r->fetch_assoc()):
        $pct=round(($r['cnt']/$ptotal)*100);
      ?>
      <div class="bar-item">
        <div class="bar-top">
          <span class="bar-name">/ <?=htmlspecialchars($r['page'])?></span>
          <span class="bar-num"><?=$r['cnt']?> visits</span>
        </div>
        <div class="bar-track">
          <div class="bar-fill" style="width:<?=$pct?>%"></div>
        </div>
      </div>
      <?php endwhile; ?>
    </div>

    <!-- Countries -->
    <div class="card">
      <div class="card-title">🌍 <span>TOP COUNTRIES</span></div>
      <?php $ctotal=$total?:1; while($r=$country_r->fetch_assoc()):
        $pct=round(($r['cnt']/$ctotal)*100);
      ?>
      <div class="bar-item">
        <div class="bar-top">
          <span class="bar-name"><?=htmlspecialchars($r['country'])?></span>
          <span class="bar-num"><?=$r['cnt']?></span>
        </div>
        <div class="bar-track">
          <div class="bar-fill" style="width:<?=$pct?>%;background:linear-gradient(90deg,#00d4ff,#c6ff00);"></div>
        </div>
      </div>
      <?php endwhile; ?>
    </div>
  </div>

  <!-- RECENT TABLE -->
  <div class="section-title">RECENT ACTIVITY</div>
  <div class="card">
    <div class="card-title">⚡ <span>LATEST VISITORS</span></div>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>#</th><th>PAGE</th><th>IP ADDRESS</th>
            <th>COUNTRY</th><th>DEVICE</th><th>BROWSER</th>
            <th>REFERRER</th><th>TIME</th>
          </tr>
        </thead>
        <tbody>
          <?php $i=1; while($r=$recent_r->fetch_assoc()): ?>
          <tr>
            <td class="mono"><?=$i++?></td>
            <td><span class="tag"><?=htmlspecialchars($r['page'])?></span></td>
            <td class="mono"><?=htmlspecialchars($r['ip_address'])?></td>
            <td><?=htmlspecialchars($r['country'])?></td>
            <td><?=ucfirst($r['device'])?></td>
            <td><span class="tag cyan"><?=htmlspecialchars($r['browser'])?></span></td>
            <td class="mono" style="font-size:0.6rem"><?=htmlspecialchars($r['referrer'])?></td>
            <td class="mono"><?=date('d M, H:i',strtotime($r['visited_at']))?></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

</main>

<script>
// Counter animation
document.querySelectorAll('.stat-value').forEach(el => {
  const target = parseInt(el.dataset.target) || 0;
  let current = 0;
  const step = Math.max(1, Math.floor(target / 40));
  const timer = setInterval(() => {
    current = Math.min(current + step, target);
    el.textContent = current;
    if (current >= target) clearInterval(timer);
  }, 30);
});
</script>
</body>
</html>
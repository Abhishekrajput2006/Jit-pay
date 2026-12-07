<?php
require dirname(__DIR__).'/bootstrap.php';
if(($_SESSION['role']??'')==='admin'){ header('Location: dashboard.php'); exit; }
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $token=$_POST['csrf']??'';
  $_SESSION['fails']=$_SESSION['fails']??0;
  if(($_SESSION['lock_until']??0)>time()){ $error='Bahut zyada galat try. Thodi der baad dobara try karein.'; }
  elseif(!hash_equals(csrf(),$token)){ $error='Security check failed. Page refresh karke dobara try karein.'; }
  else{
    $u=trim($_POST['username']??''); $p=$_POST['password']??'';
    $s=$pdo->prepare('SELECT id,password_hash FROM admins WHERE username=?'); $s->execute([$u]); $a=$s->fetch();
    if($a&&password_verify($p,$a['password_hash'])){
      session_regenerate_id(true);
      $_SESSION=['aid'=>(int)$a['id'],'role'=>'admin','csrf'=>bin2hex(random_bytes(32))];
      header('Location: dashboard.php'); exit;
    }
    $_SESSION['fails']++;
    if($_SESSION['fails']>=5){ $_SESSION['lock_until']=time()+300; $_SESSION['fails']=0; }
    $error='Admin username ya password galat hai.';
  }
}
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Jit Pay · Admin Login</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Exo+2:ital,wght@0,600;0,700;0,800;1,800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');
:root{color-scheme:dark;--navy-950:#030a2b;--navy-900:#061243;--navy-800:#0a1d6b;--blue:#1f4fe0;--blue-l:#4d9bff;--gold:#f7b500;--gold-l:#ffd75e;--silver:#e9edf8;--mute:#a9b6e6;
--line:rgba(77,155,255,.22);--card:rgba(12,30,110,.55);--muted:#a9b6e6;--green:#5ff0a0;--red:#ff8a8a;--side:260px;
--f-head:'Exo 2','Segoe UI',system-ui,sans-serif;--f-body:'Plus Jakarta Sans','Segoe UI',system-ui,sans-serif}
*{box-sizing:border-box}
body{margin:0;min-height:100vh;color:var(--silver);font:15px/1.55 var(--f-body);background:var(--navy-950);
background-image:radial-gradient(1100px 600px at 80% -10%,rgba(31,79,224,.45),transparent 60%),radial-gradient(900px 500px at -10% 30%,rgba(247,181,0,.08),transparent 60%);background-attachment:fixed}
h1,h2,h3{font-family:var(--f-head);line-height:1.15;margin:0}
h1{font-size:26px;font-weight:800;font-style:italic;margin:0 0 20px}
h2{font-size:19px;font-weight:700;margin:0 0 12px}
.hidden{display:none!important}
.small{color:var(--muted);font-size:12px}

/* ---------- layout: left sidebar + right content ---------- */
.app{display:grid;grid-template-columns:var(--side) minmax(0,1fr);min-height:100vh}
.side{position:sticky;top:0;height:100vh;display:flex;flex-direction:column;padding:18px 14px;background:rgba(6,18,67,.82);backdrop-filter:blur(16px);-webkit-backdrop-filter:blur(16px);border-right:1px solid var(--line);z-index:50;overflow-y:auto}
.logo{display:flex;align-items:center;gap:10px;padding:4px 8px 18px;font-family:var(--f-head);font-weight:800;font-style:italic;font-size:22px;color:#fff}
.logo img{width:38px;height:auto}
.logo b{background:linear-gradient(180deg,var(--gold-l),var(--gold));-webkit-background-clip:text;background-clip:text;color:transparent}
.nav-label{margin:16px 10px 6px;font-size:11px;letter-spacing:.12em;text-transform:uppercase;color:var(--blue-l);opacity:.8;font-weight:700}
.side nav button{position:relative;display:flex;align-items:center;gap:12px;width:100%;margin:2px 0;padding:11px 12px;border:0;border-radius:12px;background:none;color:var(--silver);font:600 14.5px var(--f-body);text-align:left;cursor:pointer;transition:background .2s,color .2s}
.side nav button svg{width:19px;height:19px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;flex:none;opacity:.85}
.side nav button:hover{background:rgba(77,155,255,.14);color:#fff}
.side nav button.on{background:linear-gradient(135deg,var(--blue),var(--blue-l));color:#fff;box-shadow:0 8px 22px rgba(31,79,224,.45)}
.side nav button.on::before{content:"";position:absolute;left:-14px;top:9px;bottom:9px;width:4px;border-radius:0 4px 4px 0;background:var(--gold)}
.side .foot{margin-top:auto;padding-top:16px}
.logout{display:flex;align-items:center;justify-content:center;gap:8px;width:100%;padding:10px;border-radius:12px;border:1px solid rgba(255,138,138,.4);background:rgba(255,138,138,.08);color:#ffb0b0;font:600 14px var(--f-body);cursor:pointer;text-decoration:none}
.logout:hover{background:rgba(255,138,138,.18)}
.main{min-width:0;display:flex;flex-direction:column}
.top{position:sticky;top:0;z-index:40;display:flex;align-items:center;gap:12px;height:64px;padding:0 28px;background:rgba(3,10,43,.78);backdrop-filter:blur(16px);-webkit-backdrop-filter:blur(16px);border-bottom:1px solid var(--line)}
.burger{display:none;width:40px;height:40px;border-radius:10px;border:1px solid var(--line);background:rgba(255,255,255,.04);color:#fff;cursor:pointer;align-items:center;justify-content:center}
.burger svg{width:20px;height:20px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round}
.crumb{font-family:var(--f-head);font-weight:700;font-size:17px;color:#fff}
.pill{margin-left:auto;background:rgba(95,240,160,.12);color:var(--green);border:1px solid rgba(95,240,160,.3);border-radius:999px;padding:4px 14px;font-size:13px;font-weight:600}
.content{padding:28px;width:min(1180px,100%)}
.overlay{display:none}

/* ---------- cards / stats ---------- */
.stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(230px,1fr));gap:18px;margin-bottom:26px}
.stat{padding:20px 22px;border-radius:20px;background:var(--card);border:1px solid var(--line);position:relative;overflow:hidden}
.stat::after{content:"";position:absolute;right:-30px;top:-30px;width:110px;height:110px;border-radius:50%;background:radial-gradient(circle,rgba(77,155,255,.35),transparent 70%)}
.stat-label{color:var(--mute);font-size:13px;font-weight:600}
.stat-value{font-family:var(--f-head);font-size:34px;font-weight:800;margin-top:4px;color:#fff}
.stat-mark{width:34px;height:3px;border-radius:3px;background:linear-gradient(90deg,var(--gold),var(--gold-l));margin-top:10px}
.quick{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:14px}
.quick button{display:flex;align-items:center;gap:12px;padding:16px;border-radius:16px;border:1px solid var(--line);background:var(--card);color:#fff;font:600 15px var(--f-body);cursor:pointer;text-align:left;transition:transform .2s,border-color .2s}
.quick button:hover{transform:translateY(-3px);border-color:var(--blue-l)}
.quick .ico{width:42px;height:42px;border-radius:12px;display:grid;place-items:center;background:linear-gradient(145deg,var(--blue),var(--blue-l))}
.quick .ico svg{width:21px;height:21px;stroke:#fff;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
.panel{border:1px solid var(--line);background:var(--card);border-radius:20px;padding:22px;margin-top:0}

/* ---------- forms / buttons / tables ---------- */
.row{display:flex;gap:10px;flex-wrap:wrap;margin:14px 0;align-items:center}
input,select,textarea{padding:11px 14px;border-radius:12px;border:1px solid rgba(77,155,255,.3);background:rgba(3,10,43,.7);color:#fff;font:inherit;min-width:190px;max-width:100%}
input::placeholder,textarea::placeholder{color:#7f8dc4}
input:focus,select:focus,textarea:focus{outline:2px solid var(--blue-l);outline-offset:1px;border-color:var(--blue-l)}
.btn{background:rgba(255,255,255,.06);color:#fff;border:1px solid var(--line);border-radius:12px;padding:10px 18px;cursor:pointer;font:700 14px var(--f-body);transition:transform .2s,box-shadow .2s}
.btn:hover{transform:translateY(-2px)}
.btn.primary{background:linear-gradient(135deg,var(--blue),var(--blue-l));border-color:transparent;box-shadow:0 8px 22px rgba(31,79,224,.4)}
.btn.danger{background:linear-gradient(135deg,#b3261e,#e5484d);border-color:transparent;box-shadow:0 8px 22px rgba(229,72,77,.3)}
.scroll{overflow:auto;border-radius:14px}
table{width:100%;border-collapse:collapse;min-width:820px}
th,td{text-align:left;padding:12px 12px;border-bottom:1px solid rgba(77,155,255,.14);vertical-align:top}
th{color:var(--blue-l);font-size:12px;letter-spacing:.06em;text-transform:uppercase;background:rgba(31,79,224,.14);font-weight:700}
td{font-size:14px}
tbody tr:hover{background:rgba(77,155,255,.07)}
.msg{padding:12px 15px;margin:0 0 16px;background:rgba(95,240,160,.1);border:1px solid rgba(95,240,160,.35);border-radius:12px;color:#c9f9de}
.msg.err{background:rgba(255,138,138,.1);border-color:rgba(255,138,138,.4);color:#ffc0c0}
.action{padding:7px 12px;border:1px solid var(--line);border-radius:10px;margin:2px;cursor:pointer;background:rgba(255,255,255,.06);color:#fff;font:600 13px var(--f-body)}
.ok{border-color:rgba(95,240,160,.5);color:var(--green)}.ok:hover{background:rgba(95,240,160,.15)}
.no{border-color:rgba(255,138,138,.5);color:var(--red)}.no:hover{background:rgba(255,138,138,.15)}
.st{font-weight:700}.st-Processing,.st-Pending{color:var(--gold-l)}.st-Approved{color:var(--blue-l)}.st-Completed,.st-admin_credit,.st-withdrawal_refund{color:var(--green)}.st-Rejected,.st-admin_debit,.st-withdrawal_hold{color:var(--red)}
.form{max-width:520px}.form label{display:block;color:var(--mute);font-size:13px;font-weight:600;margin:14px 0 6px}.form input,.form textarea{width:100%}
.pick{display:flex;gap:10px;align-items:flex-start;padding:11px 13px;border:1px solid var(--line);border-radius:12px;margin:7px 0;cursor:pointer;background:rgba(3,10,43,.4)}
.pick:has(input:checked){border-color:var(--blue-l);background:rgba(31,79,224,.25)}
.pick input{min-width:0;width:auto;margin-top:4px}

/* ---------- login ---------- */
.login{min-height:100vh;display:grid;place-items:center;padding:16px}
.box{width:min(100%,420px);padding:30px 26px;border:1px solid var(--line);border-radius:24px;background:rgba(6,18,67,.8);backdrop-filter:blur(16px);box-shadow:0 30px 80px rgba(0,0,0,.5)}
.box .top2{display:flex;justify-content:space-between;align-items:center;margin-bottom:20px}
.box h1{font-size:25px;margin:0 0 18px}
.box label{display:block;color:var(--mute);font-size:13px;font-weight:600;margin-bottom:6px}
.box input{width:100%;margin-bottom:16px}
.box .btn{width:100%;padding:13px;font-size:15px}
.box .pill{margin-left:0}
.box a.back2{display:block;text-align:center;margin-top:14px;color:var(--mute);font-size:13px;text-decoration:none}

/* ---------- mobile ---------- */
@media(max-width:900px){
 .app{grid-template-columns:1fr}
 .side{position:fixed;left:0;top:0;bottom:0;width:272px;transform:translateX(-102%);transition:transform .3s;background:rgba(6,18,67,.97)}
 body.navopen .side{transform:none}
 body.navopen .overlay{display:block;position:fixed;inset:0;background:rgba(0,0,0,.55);z-index:45}
 .burger{display:flex}.top{padding:0 14px}.content{padding:18px 14px}
 .panel{padding:14px}h1{font-size:22px}
}

</style></head><body><div class="login">
<form class="box" method="post" autocomplete="on">
  <div class="top2"><div class="logo" style="padding:0"><img src="../../img/logo-sm.png" alt=""><span>JIT <b>PAY</b></span></div><div class="pill">● Admin</div></div>
  <h1>Admin Login</h1>
  <?php if($error):?><div class="msg err"><?=htmlspecialchars($error)?></div><?php endif;?>
  <input type="hidden" name="csrf" value="<?=htmlspecialchars(csrf())?>">
  <label>Username</label><input name="username" required autocomplete="username">
  <label>Password</label><input type="password" name="password" required autocomplete="current-password">
  <button class="btn primary">Login</button>
  <a class="back2" href="../../index.html">← Back to website</a>
</form></div></body></html>

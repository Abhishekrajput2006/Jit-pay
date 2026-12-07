<?php
require dirname(__DIR__).'/bootstrap.php';
// Login check: bina admin login ke yeh page kabhi nahi khulega
if(($_SESSION['role']??'')!=='admin'||empty($_SESSION['aid'])){header('Location: index.php');exit;}
// 30 min idle hone par auto logout
if(isset($_SESSION['last'])&&time()-$_SESSION['last']>1800){$_SESSION=[];session_regenerate_id(true);header('Location: index.php');exit;}
$_SESSION['last']=time();
$csrf=csrf();
$counts=$pdo->query("SELECT (SELECT COUNT(*) FROM users) users,(SELECT COUNT(*) FROM withdrawals WHERE status IN ('Pending','Processing')) pending")->fetch();
?>
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title>Jit Pay · Admin Dashboard</title>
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

</style></head><body><div class="app" id="app">
<aside class="side">
 <div class="logo"><img src="../../img/logo-sm.png" alt=""><span>JIT <b>PAY</b></span></div>
 <nav>
  <button data-go="home"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg><span>Dashboard</span></button>
  <div class="nav-label">Withdrawals</div>
  <button data-go="withdrawals"><svg viewBox="0 0 24 24"><path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/></svg><span>Withdrawal Requests</span></button>
  <button data-go="processing"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg><span>Processing Withdrawals</span></button>
  <button data-go="review"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/></svg><span>Approve / Reject</span></button>
  <div class="nav-label">Funds</div>
  <button data-go="add"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 8v8M8 12h8"/></svg><span>Add Funds</span></button>
  <button data-go="deduct"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M8 12h8"/></svg><span>Deduct Funds</span></button>
  <div class="nav-label">Records</div>
  <button data-go="transactions"><svg viewBox="0 0 24 24"><path d="M7 4 3 8l4 4M3 8h14M17 20l4-4-4-4M21 16H7"/></svg><span>Transaction History</span></button>
  <button data-go="users"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg><span>User Account Search</span></button>
 </nav>
 <div class="foot"><a class="logout" href="logout.php"><svg viewBox="0 0 24 24" width="18" height="18" style="stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></svg> Logout</a></div>
</aside>
<div class="overlay" id="overlay"></div>
<div class="main">
 <div class="top"><button class="burger" id="burger" aria-label="Menu"><svg viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></svg></button><div class="crumb" id="crumb">Dashboard</div><div class="pill">● Admin</div></div>
 <main class="content">
<section id="v-home">
 <h1>Admin Dashboard</h1>
 <div class="stats">
  <div class="stat"><div class="stat-label">Pending Withdrawals</div><div class="stat-value" id="pendingCount"><?=number_format((int)$counts['pending'])?></div><div class="stat-mark"></div></div>
  <div class="stat"><div class="stat-label">Total Users</div><div class="stat-value" id="userCount"><?=number_format((int)$counts['users'])?></div><div class="stat-mark"></div></div>
 </div>

 <h2>Quick actions</h2>
 <div class="quick">
  <button data-go="review"><span class="ico"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/></svg></span>Approve / Reject</button>
  <button data-go="add"><span class="ico"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 8v8M8 12h8"/></svg></span>Add Funds</button>
  <button data-go="deduct"><span class="ico"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M8 12h8"/></svg></span>Deduct Funds</button>
  <button data-go="users"><span class="ico"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg></span>Find User</button>
 </div>
</section>

<div id="msg" class="msg hidden"></div>

<!-- ============ WITHDRAWALS (3 modes) ============ -->
<section id="v-withdrawals" class="hidden">
  <div class="panel"><h2 id="wtitle" style="margin-top:0">Withdrawal Requests</h2>
  <div class="small" id="wnote"></div>
  <div class="row"><input id="wfilter" placeholder="Search user / ID / mobile"><select id="wstatus"><option value="all">All statuses</option><option>Processing</option><option>Approved</option><option>Rejected</option><option>Completed</option></select><button class="btn primary" id="wrefresh">Refresh</button></div>
  <div class="scroll"><table><thead><tr><th>Request / Date</th><th>User</th><th>Amount</th><th>Payout details</th><th>Status</th><th>Admin action</th></tr></thead><tbody id="wrows"></tbody></table></div>
 </div>
</section>

<!-- ============ ADD / DEDUCT FUNDS ============ -->
<section id="v-funds" class="hidden">
  <div class="panel"><h2 id="ftitle" style="margin-top:0">Add Funds</h2>
  <div class="row"><input id="fq" placeholder="User ID (JPxxxx), mobile ya name"><button class="btn primary" id="fsearch">Find user</button></div>
  <div id="fusers"></div>
  <div class="form">
   <label>Amount (INR)</label><input id="famount" type="number" min="1" step="0.01" placeholder="e.g. 500">
   <label>Reason (audit ke liye zaroori)</label><textarea id="freason" rows="2" placeholder="Reason likho"></textarea>
   <div class="row"><button class="btn primary" id="fsubmit">Confirm</button></div>
  </div>
 </div>
</section>

<!-- ============ TRANSACTIONS ============ -->
<section id="v-transactions" class="hidden">
  <div class="panel"><h2 style="margin-top:0">Transaction History</h2>
  <div class="row"><input id="tfilter" placeholder="Search user / reason / type"><button class="btn primary" id="trefresh">Refresh</button></div>
  <div class="scroll"><table><thead><tr><th>Date</th><th>User</th><th>Type</th><th>Amount</th><th>Balance after</th><th>Admin</th><th>Reason</th></tr></thead><tbody id="trows"></tbody></table></div>
 </div>
</section>

<!-- ============ USER SEARCH ============ -->
<section id="v-users" class="hidden">
  <div class="panel"><h2 style="margin-top:0">User Account Search</h2>
  <div class="row"><input id="uq" placeholder="User ID, mobile ya name (khali = sab users)"><button class="btn primary" id="usearch">Search</button></div>
  <div class="scroll"><table><thead><tr><th>User</th><th>Mobile</th><th>Balance</th><th>Joined</th><th>Funds</th></tr></thead><tbody id="urows"></tbody></table></div>
 </div>
</section>
</main>
</div>
</div>
<script>
const CSRF=<?=json_encode($csrf)?>,api='../api/admin.php';
const $=s=>document.querySelector(s);
const money=n=>'₹'+Number(n).toLocaleString('en-IN',{minimumFractionDigits:2});
const esc=s=>String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
async function call(data){
  const r=await fetch(api,{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-Token':CSRF},body:JSON.stringify(data)});
  let j={};try{j=await r.json()}catch(e){}
  if(r.status===401){location.href='index.php';throw Error('Session expire ho gaya, dobara login karein.')}
  if(!r.ok)throw Error(j.error||'Request failed');return j;
}
function msg(t,err){const m=$('#msg');m.textContent=t;m.classList.toggle('err',!!err);m.classList.remove('hidden')}
const views=['home','withdrawals','funds','transactions','users'];
let mode='withdrawals',fdir='credit',picked=null;
function show(v){views.forEach(x=>$('#v-'+x).classList.toggle('hidden',x!==v));$('#msg').classList.add('hidden');window.scrollTo(0,0)}
function go(name){
  document.querySelectorAll('.side nav [data-go]').forEach(b=>b.classList.toggle('on',b.dataset.go===name));const cb=document.querySelector('.side nav [data-go="'+name+'"] span');if(cb)document.getElementById('crumb').textContent=cb.textContent;document.body.classList.remove('navopen');
  if(name==='home'){show('home');refreshStats();return}
  if(['withdrawals','processing','review'].includes(name)){
    mode=name;show('withdrawals');
    const t={withdrawals:'Withdrawal Requests',processing:'Processing Withdrawals',review:'Approve / Reject'};
    $('#wtitle').textContent=t[name];
    $('#wnote').textContent=name==='review'?'Pending requests ke payout details check karke Approve ya Reject karein. Reject par amount user ko wapas mil jayega.':name==='processing'?'Sirf Processing status wali requests.':'Saari requests.';
    $('#wstatus').value=name==='withdrawals'?'all':'Processing';$('#wstatus').classList.toggle('hidden',name!=='withdrawals');
    loadWithdrawals();return;
  }
  if(name==='add'||name==='deduct'){
    fdir=name==='add'?'credit':'debit';picked=null;show('funds');
    $('#ftitle').textContent=name==='add'?'Add Funds':'Deduct Funds';
    $('#fsubmit').textContent=name==='add'?'Add funds':'Deduct funds';$('#fsubmit').className='btn '+(name==='add'?'primary':'danger');
    $('#fusers').innerHTML='';$('#fq').value='';$('#famount').value='';$('#freason').value='';return;
  }
  if(name==='transactions'){show('transactions');loadTransactions();return}
  if(name==='users'){show('users');findUsers()}
}
document.addEventListener('click',e=>{const b=e.target.closest('[data-go]');if(b)go(b.dataset.go)});
async function refreshStats(){try{const j=await call({action:'withdrawals'});$('#pendingCount').textContent=j.rows.filter(w=>['Processing','Pending'].includes(w.status)).length.toLocaleString('en-IN')}catch(e){}}

async function loadWithdrawals(){
  try{
    const j=await call({action:'withdrawals'});
    const q=$('#wfilter').value.toLowerCase(),st=$('#wstatus').value;
    $('#pendingCount').textContent=j.rows.filter(w=>['Processing','Pending'].includes(w.status)).length.toLocaleString('en-IN');
    const rows=j.rows.filter(w=>(mode==='withdrawals'?(st==='all'||w.status===st):mode==='review'?['Processing','Pending','Approved'].includes(w.status):['Processing','Pending'].includes(w.status))&&[w.request_code,w.user_code,w.full_name,w.mobile,w.status].join(' ').toLowerCase().includes(q));
    $('#wrows').innerHTML=rows.map(w=>{
      const open=['Processing','Pending'].includes(w.status);
      return `<tr><td>${esc(w.request_code)}<br><span class="small">${esc(w.created_at)}</span></td><td>${esc(w.user_code)}<br>${esc(w.full_name)}<br>${esc(w.mobile)}</td><td>${money(w.amount)}</td><td>${esc(w.payout_name)}<br>${esc(w.payout_details)}</td><td class="st st-${esc(w.status)}">${esc(w.status)}${w.admin_note?'<br><span class="small">'+esc(w.admin_note)+'</span>':''}</td><td>${open?`<button class="action ok" onclick="setStatus(${w.id},'Approved')">Approve</button><button class="action no" onclick="setStatus(${w.id},'Rejected')">Reject</button>`:''}${w.status==='Approved'?`<button class="action ok" onclick="setStatus(${w.id},'Completed')">Mark completed</button>`:''}</td></tr>`}).join('')||'<tr><td colspan="6">Koi request nahi mili.</td></tr>';
  }catch(e){msg(e.message,true)}
}
$('#wfilter').addEventListener('input',loadWithdrawals);$('#wstatus').addEventListener('change',loadWithdrawals);$('#wrefresh').onclick=loadWithdrawals;
async function setStatus(id,status){
  if(!confirm('Withdrawal ko '+status+' karna hai?'))return;
  const note=prompt('Optional admin note:')??'';
  try{await call({action:'set_status',id,status,note});msg('Withdrawal '+status+' ho gaya.');loadWithdrawals()}catch(e){msg(e.message,true)}
}

async function userList(q){const j=await call({action:'users',q});return j.rows}
$('#fsearch').onclick=async()=>{
  try{const rows=await userList($('#fq').value.trim());picked=null;
    $('#fusers').innerHTML=rows.slice(0,15).map(u=>`<label class="pick"><input type="radio" name="pu" value="${u.id}" data-name="${esc(u.full_name)} (${esc(u.user_code)})"><span>${esc(u.user_code)} · ${esc(u.full_name)}<br><span class="small">${esc(u.mobile)} · Balance ${money(u.balance)}</span></span></label>`).join('')||'<p class="small">Koi user nahi mila.</p>';
    document.querySelectorAll('input[name=pu]').forEach(r=>r.onchange=()=>picked={id:+r.value,name:r.dataset.name});
  }catch(e){msg(e.message,true)}
};
$('#fsubmit').onclick=async()=>{
  const amount=$('#famount').value,reason=$('#freason').value.trim();
  if(!picked)return msg('Pehle user select karein.',true);
  if(!(+amount>0))return msg('Sahi amount daalein.',true);
  if(reason.length<3)return msg('Reason likhna zaroori hai.',true);
  if(!confirm((fdir==='credit'?'Add ':'Deduct ')+money(amount)+(fdir==='credit'?' to ':' from ')+picked.name+'?'))return;
  try{const j=await call({action:'adjust',user_id:picked.id,direction:fdir,amount,reason});
    msg('Wallet update ho gaya. New balance: '+money(j.balance));$('#famount').value='';$('#freason').value='';$('#fsearch').click();picked=null;
  }catch(e){msg(e.message,true)}
};

async function findUsers(){
  try{const rows=await userList($('#uq').value.trim());
    $('#urows').innerHTML=rows.map(u=>`<tr><td>${esc(u.user_code)}<br>${esc(u.full_name)}</td><td>${esc(u.mobile)}</td><td>${money(u.balance)}</td><td class="small">${esc(u.created_at)}</td><td><button class="action ok" onclick="quick('add','${esc(u.user_code)}')">Add</button><button class="action no" onclick="quick('deduct','${esc(u.user_code)}')">Deduct</button></td></tr>`).join('')||'<tr><td colspan="5">Koi user nahi mila.</td></tr>';
  }catch(e){msg(e.message,true)}
}
$('#usearch').onclick=findUsers;$('#uq').addEventListener('keydown',e=>{if(e.key==='Enter')findUsers()});
function quick(kind,code){go(kind);$('#fq').value=code;$('#fsearch').click()}

async function loadTransactions(){
  try{const j=await call({action:'transactions'});const q=$('#tfilter').value.toLowerCase();
    $('#trows').innerHTML=j.rows.filter(t=>[t.user_code,t.full_name,t.type,t.reason].join(' ').toLowerCase().includes(q)).map(t=>`<tr><td class="small">${esc(t.created_at)}</td><td>${esc(t.user_code)}<br>${esc(t.full_name)}</td><td class="st st-${esc(t.type)}">${esc(t.type.replace('_',' '))}</td><td>${money(t.amount)}</td><td>${money(t.balance_after)}</td><td>${esc(t.admin_name||'System')}</td><td>${esc(t.reason)}</td></tr>`).join('')||'<tr><td colspan="7">Koi transaction nahi mila.</td></tr>';
  }catch(e){msg(e.message,true)}
}
$('#trefresh').onclick=loadTransactions;$('#tfilter').addEventListener('input',loadTransactions);
document.getElementById('burger').onclick=()=>document.body.classList.toggle('navopen');document.getElementById('overlay').onclick=()=>document.body.classList.remove('navopen');
</script></body></html>

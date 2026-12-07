import os
P={
'home':('index.html','Home','M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z'),
'payouts':('payouts.html','Payouts','<rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2.5"/><path d="M6 12h.01M18 12h.01"/>'),
'rewards':('rewards.html','Rewards','<rect x="3" y="8" width="18" height="4" rx="1"/><path d="M12 8v13M19 12v9H5v-9M7.5 8a2.5 2.5 0 0 1 0-5C11 3 12 8 12 8s1-5 4.5-5a2.5 2.5 0 0 1 0 5"/>'),
'download':('download.html','Download','<path d="M12 3v12m0 0 4-4m-4 4-4-4M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/>'),
'help':('help-center.html','Help Center','<circle cx="12" cy="12" r="9"/><path d="M9.1 9a3 3 0 0 1 5.8 1c0 2-3 2.5-3 4M12 17.5h.01"/>'),
'register':('register.html','Register','<path d="M15 20v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M8.5 10a4 4 0 1 0 0-8 4 4 0 0 0 0 8M19 8v6M22 11h-6"/>'),
}
I={
'shield':'<path d="M12 3 4 6v6c0 5 3.5 8 8 9 4.5-1 8-4 8-9V6z"/><path d="m9 12 2 2 4-4"/>',
'zap':'<path d="M13 2 4 14h7l-1 8 9-12h-7z"/>',
'globe':'<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/>',
'lock':'<rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/>',
'phone':'<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8.1 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"/>',
'mail':'<rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/>',
'search':'<circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/>',
'chev':'<path d="m6 9 6 6 6-6"/>',
'check':'<path d="M20 6 9 17l-5-5"/>',
'crown':'<path d="m3 7 4 4 5-7 5 7 4-4-2 12H5z"/>',
'arrow':'<path d="M5 12h14m-6-6 6 6-6 6"/>',
'users':'<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8M22 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8"/>',
'clock':'<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
'phone2':'<rect x="6" y="2" width="12" height="20" rx="3"/><path d="M11 18h2"/>',
'wallet':'<rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2.5"/>',
'card':'<rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/>',
'headset':'<path d="M3 14v-2a9 9 0 0 1 18 0v2"/><rect x="2" y="14" width="5" height="7" rx="2"/><rect x="17" y="14" width="5" height="7" rx="2"/>',
}
WA='M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z'
TG='M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z'
def ic(n,c=''): return f'<svg class="ic {c}" viewBox="0 0 24 24" aria-hidden="true">{I[n]}</svg>'
def pic(k,c=''):
    d=P[k][2]; d=d if d.startswith('<') else f'<path d="{d}"/>'
    return f'<svg class="ic {c}" viewBox="0 0 24 24" aria-hidden="true">{d}</svg>'
WAI=f'<svg class="ic f" viewBox="0 0 24 24" aria-hidden="true"><path d="{WA}"/></svg>'
TGI=f'<svg class="ic f" viewBox="0 0 24 24" aria-hidden="true"><path d="{TG}"/></svg>'
NAV=['home','payouts','rewards','download','help']
BAR=['home','payouts','rewards','help','register']

def page(key,title,desc,body):
    nav=''.join(f'<a href="{P[k][0]}" class="{"on" if k==key else ""}">{pic(k)}{P[k][1]}</a>' for k in NAV)
    bar=''.join(f'<a href="{P[k][0]}" class="{"on" if k==key else ""}{" reg" if k=="register" else ""}">{pic(k)}<span>{P[k][1]}</span></a>' for k in BAR)
    return f'''<!doctype html><html lang="en"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<title>{title} | Jit Pay 吉特支付</title><meta name="description" content="{desc}">
<meta name="theme-color" content="#061243"><link rel="icon" href="img/favicon.png">
<meta property="og:title" content="{title} | Jit Pay"><meta property="og:image" content="img/logo.png">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Exo+2:ital,wght@0,600;0,700;0,800;1,700;1,800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css"></head><body>
<header class="hdr"><div class="wrap">
<a class="brand" href="index.html" aria-label="Jit Pay home"><img src="img/logo-sm.png" alt="Jit Pay logo"><span><span class="silver">JIT</span><span class="gold">PAY</span></span></a>
<nav class="nav" aria-label="Main">{nav}</nav>
<div class="hdr-cta"><a class="btn btn-gold reg-d" href="register.html">{pic('register')}Register</a><a class="btn btn-line dl-mini" href="download.html" style="padding:8px 16px;font-size:.85rem">{pic('download')}App</a></div>
</div></header>
<main>{body}</main>
<footer><div class="wrap"><div class="fgrid">
<div><a class="brand" href="index.html"><img src="img/logo-sm.png" alt="Jit Pay"><span><span class="silver">JIT</span><span class="gold">PAY</span></span></a>
<p style="margin-top:14px;max-width:360px">India's fast &amp; trusted OTC desk. Sell USDT, get INR in your UPI or bank within minutes. <b class="gold">吉特支付</b></p>
<div class="soc"><a href="{{TG}}" target="_blank" rel="noopener" aria-label="Telegram" style="background:#229ED9">{TGI}</a><a href="https://wa.me/918099240413" target="_blank" rel="noopener" aria-label="WhatsApp" style="background:#25D366">{WAI}</a><a href="mailto:crovellapvtlmt@gmail.com" aria-label="Email" style="background:var(--blue)">{ic('mail')}</a></div></div>
<div><h4>Quick links</h4><ul>{''.join(f'<li><a href="{P[k][0]}">{P[k][1]}</a></li>' for k in P)}</ul></div>
<div><h4>Contact</h4><ul><li><a href="tel:+918099240413">{ic('phone')}+91 80992 40413</a></li><li><a href="mailto:crovellapvtlmt@gmail.com" style="word-break:break-all">{ic('mail')}crovellapvtlmt@gmail.com</a></li><li><a href="{{TG}}" target="_blank" rel="noopener">{TGI}Telegram channel</a></li></ul></div>
</div><div class="copy">© 2026 Jit Pay. All rights reserved.<p>Crypto assets carry market risk. You are responsible for following the laws and tax rules that apply to you.</p></div></div></footer>
<nav class="bar" aria-label="Mobile">{bar}</nav>
<div class="fab"><a class="tg" href="{{TG}}" target="_blank" rel="noopener" aria-label="Telegram">{TGI}</a><a class="wa" href="https://wa.me/918099240413?text=Hi%20Jit%20Pay" target="_blank" rel="noopener" aria-label="Chat on WhatsApp">{WAI}</a></div>
<script src="js/data.js"></script><script src="js/main.js"></script></body></html>'''.replace('{TG}','https://t.me/+7p9t-6fi8Cs0NTRl')

def head(h,p): return f'<section class="phead"><div class="wrap"><h1 class="rv">{h}</h1><p class="rv">{p}</p></div></section>'
def feat(i,t,d): return f'<div class="card rv"><div class="ico">{ic(i)}</div><h3>{t}</h3><p>{d}</p></div>'
def tick(t): return f'<li>{ic("check")}<span>{t}</span></li>'
def faq(c,q,a): return f'<details data-cat="{c}"><summary>{q}{ic("chev")}</summary><div class="ans">{a}</div></details>'
TBL='<div class="tbl-wrap"><table><thead><tr><th>User</th><th>Sold</th><th>Received</th><th>Method</th><th>Time</th><th>Status</th></tr></thead><tbody id="board-body"></tbody></table></div>'

# ---------- HOME ----------
home=f'''
<section class="hero"><div class="wrap">
<div><h1 class="rv"><span class="silver">Sell USDT.</span><br><span class="gold">Get INR in minutes.</span></h1>
<p class="lead rv">India's fast &amp; trusted OTC desk. Send USDT on TRC20 and receive INR in your UPI or bank account. 吉特支付 — Jit Payment.</p>
<div class="cta-row rv"><a class="btn btn-gold" href="register.html">{pic('register')}Register free</a><a class="btn btn-line" href="payouts.html">{pic('payouts')}View payout board</a></div>
<div class="chips rv"><span class="chip">{ic('shield')}Secure Payment</span><span class="chip">{ic('zap')}Fast Transfer</span><span class="chip">{ic('globe')}Global Service</span></div></div>
<div class="orbit rv"><div class="glow"></div><img class="main" src="img/logo.png" alt="Jit Pay – Secure Payment, Fast Transfer, Global Service" width="720" height="623">
<span class="float-tag t1">{ic('wallet')}UPI</span><span class="float-tag t2">{ic('zap')}IMPS</span><span class="float-tag t3">{ic('card')}Bank</span></div>
</div></section>

<div class="ticker" aria-label="Recent payouts"><div class="ticker-track" id="ticker-track"></div></div>

<section><div class="wrap"><div class="sec-head"><h2 class="rv">Why people choose <span class="gold">Jit Pay</span></h2><p class="rv">Everything you need to turn USDT into INR without the hassle.</p></div>
<div class="grid g4">{feat('shield','Secure Payment','Verified TRC20 deposits and a protected payout flow from start to finish.')}{feat('zap','Fast Transfer','INR is sent to your UPI or bank account within minutes of confirmation.')}{feat('globe','Global Service','Built for users anywhere who want to cash out into Indian rupees.')}{feat('headset','Human Support','Real people on WhatsApp and Telegram when you need help.')}</div></div></section>

<section style="background:linear-gradient(180deg,transparent,rgba(31,79,224,.14),transparent)"><div class="wrap"><div class="sec-head"><h2 class="rv">Three steps to your money</h2><p class="rv">No long forms. No waiting around.</p></div>
<div class="grid g3 steps">
<div class="card step rv"><div class="num">1</div><h3>Register</h3><p>Create your free account with your name and mobile number. It takes under a minute.</p></div>
<div class="card step rv"><div class="num">2</div><h3>Send USDT</h3><p>Send USDT on the TRC20 network to the deposit address we share with you.</p></div>
<div class="card step rv"><div class="num">3</div><h3>Receive INR</h3><p>Get INR in your UPI or bank account. Track every payout on the payout board.</p></div></div></div></section>

<section><div class="wrap split">
<div class="media rv"><img src="img/hero.webp" alt="USDT converting to INR on a phone" loading="lazy"><span class="badge">{ic('zap')}USDT → INR</span></div>
<div><h2 class="rv">Know what you get <span class="gold">before you sell</span></h2><p class="rv" style="margin-bottom:22px">Enter your USDT amount to see an estimate in rupees. Final rate is confirmed with our team before you send.</p>
<div class="calc rv"><div class="field"><label for="c-usdt">You sell (USDT)</label><input id="c-usdt" type="number" inputmode="decimal" min="1" value="500"></div>
<div class="result"><span>You get (approx.)</span><strong id="c-inr">₹0</strong></div>
<p class="note" style="margin-bottom:16px">Estimate at ₹<span class="rate"></span> per USDT. Actual rate may change.</p>
<a class="btn btn-gold" style="width:100%" href="register.html">Start selling {ic('arrow')}</a></div></div></div></section>

<section><div class="wrap split rev">
<div class="media rv"><img src="img/user.webp" alt="Customer receiving INR credit on phone" loading="lazy"><span class="badge">{ic('check')}₹5,000 credited</span></div>
<div><h2 class="rv">Paid straight to your <span class="gold">UPI or bank</span></h2><p class="rv">Choose the way you like to be paid. You get a bank notification and a reference for every payout.</p>
<ul class="ticks rv">{tick('UPI, IMPS and NEFT payouts')}{tick('Every payout listed on a live payout board')}{tick('Reference number for each transfer')}{tick('Simple, clear steps from deposit to payout')}</ul>
<a class="btn btn-line rv" href="payouts.html">See recent payouts {ic('arrow')}</a></div></div></section>

<section><div class="wrap split">
<div class="media rv"><img src="img/app.webp" alt="Jit Pay mobile app screens" loading="lazy"><span class="badge">{ic('phone2')}Jit Pay app</span></div>
<div><h2 class="rv">Take Jit Pay <span class="gold">in your pocket</span></h2><p class="rv">Check your orders, track payouts and chat with support from one app on your phone.</p>
<ul class="ticks rv">{tick('Track every order in real time')}{tick('One-tap support on WhatsApp')}{tick('Works on all Android and iPhone screens')}</ul>
<a class="btn btn-gold rv" href="download.html">{pic('download')}Get the app</a></div></div></section>

<section><div class="wrap split rev">
<div class="media rv"><img src="img/support.webp" alt="Jit Pay support team" loading="lazy"><span class="badge">{ic('headset')}Here to help</span></div>
<div><h2 class="rv">Stuck? Our team <span class="gold">is one chat away</span></h2><p class="rv" style="margin-bottom:22px">Browse answers in the Help Center or message us directly. We reply on WhatsApp and Telegram.</p>
<div class="cta-row rv"><a class="btn btn-wa" href="https://wa.me/918099240413?text=Hi%20Jit%20Pay">{WAI}WhatsApp us</a><a class="btn btn-line" href="help-center.html">Open Help Center</a></div></div></div></section>

<section><div class="wrap" style="max-width:820px"><div class="sec-head"><h2 class="rv">Quick answers</h2></div><div id="home-faq" class="rv">
{faq('x','Which network do I send USDT on?','Jit Pay accepts USDT on the TRC20 (Tron) network. Always send on the network we confirm for your order.')}
{faq('x','How do I get paid?','You can receive INR by UPI or bank transfer (IMPS / NEFT) to an account in your own name.')}
{faq('x','How fast is the payout?','Payouts usually reach you within minutes after your deposit is confirmed.')}
{faq('x','Do I need an account?','Yes. Register with your name and mobile number so we can set up your orders and support.')}</div>
<p style="text-align:center;margin-top:18px"><a class="btn btn-line" href="help-center.html">More in Help Center</a></p></div></section>

<section><div class="wrap"><div class="card nt rv" style="text-align:center;padding:48px 24px;border-color:var(--gold);background:linear-gradient(135deg,rgba(31,79,224,.55),rgba(6,18,67,.9))">
<h2><span class="silver">Ready to cash out with</span> <span class="gold">Jit Pay?</span></h2><p style="margin:14px auto 26px;max-width:480px">Join today and get your first INR payout fast.</p>
<a class="btn btn-gold" href="register.html">{pic('register')}Create free account</a></div></div></section>'''

# ---------- PAYOUTS ----------
payouts=head('Payout <span class="gold">Board</span>','Every recent payout, listed as it happens. Names are masked to protect privacy.')+f'''
<section style="padding-top:20px"><div class="wrap">
<div class="mini-stats"><div class="card rv"><strong>UPI · IMPS · NEFT</strong>Payout methods</div><div class="card rv"><strong>TRC20</strong>USDT network</div><div class="card rv"><strong>Minutes</strong>Typical payout time</div></div>
<div class="board rv"><div class="board-top"><span class="live"><i></i>Live payout board<span class="demo demo-chip">Demo data</span></span><span class="note">Updates automatically</span></div>{TBL}</div>
<p class="note" style="text-align:center;margin-top:18px">Want to see your own payout here? <a href="register.html" class="gold"><b>Register now</b></a></p></div></section>'''

# ---------- REWARDS ----------
def tier(c,ic_,n,items,sub): return f'<div class="card tier {c} rv"><div class="crown">{ic("crown")}</div><h3>{n}</h3><p>{sub}</p><ul>{"".join(tick(i) for i in items)}</ul></div>'
rewards=head('Jit Pay <span class="gold">Rewards</span>','The more you trade with us, the more you unlock. Ask support for current offers.')+f'''
<section style="padding-top:20px"><div class="wrap"><div class="grid g3">
{tier('s','','Silver',['Priority chat support','Payout tracking','Access to Help Center'],'Everyone starts here.')}
{tier('g','','Gold',['Everything in Silver','Faster support replies','Special rate offers'],'For regular sellers.')}
{tier('d','','Diamond',['Everything in Gold','Dedicated account manager','Custom large-order handling'],'For high-volume partners.')}
</div></div></section>
<section><div class="wrap split"><div class="media rv"><img src="img/hero.webp" alt="Rewards coins" loading="lazy"><span class="badge">{ic('users')}Refer &amp; earn</span></div>
<div><h2 class="rv">Invite friends, <span class="gold">earn together</span></h2><p class="rv">Share your referral code when a friend registers. Both of you can qualify for special offers.</p>
<ul class="ticks rv">{tick('Friend enters your code on the Register page')}{tick('Our team confirms the referral')}{tick('Rewards are shared on WhatsApp')}</ul>
<a class="btn btn-gold rv" href="register.html">Get my referral code</a></div></div></section>'''

# ---------- DOWNLOAD ----------
download=head('Download the <span class="gold">Jit Pay app</span>','Track orders and chat with support from your phone.')+f'''
<section style="padding-top:20px"><div class="wrap split">
<div><div class="phone rv"><img src="img/app.webp" alt="Jit Pay app" loading="lazy" style="object-position:center"></div></div>
<div><h2 class="rv">Get it on <span class="gold">your phone</span></h2><p class="rv" style="margin-bottom:22px">Install in a few taps. Works on every screen size.</p>
<div class="cta-row rv"><a class="btn btn-gold" href="#" data-apk>{pic('download')}Download for Android</a><a class="btn btn-line" href="#ios">{ic('phone2')}iPhone steps</a></div>
<div class="grid" style="margin-top:30px;gap:14px">
<div class="card rv" style="padding:20px"><h3>Android</h3><p>Tap Download, open the file, and allow install from this source if your phone asks.</p></div>
<div class="card rv" id="ios" style="padding:20px"><h3>iPhone</h3><p>Open this site in Safari, tap Share, then choose Add to Home Screen.</p></div></div></div></div></section>'''

# ---------- HELP ----------
cats=[('all','All'),('start','Getting started'),('deposit','Deposits'),('payout','Payouts'),('account','Account'),('safe','Security')]
F=[('start','How does Jit Pay work?','Register, send USDT on TRC20 to the deposit address we confirm, and receive INR in your UPI or bank account.'),
('start','Is registration free?','Yes. Creating an account on Jit Pay is free.'),
('start','What do I need to register?','Your name and a 10 digit mobile number. Email and referral code are optional.'),
('deposit','Which network should I use for USDT?','Use TRC20 (Tron). Sending on a different network can cause permanent loss, so always confirm the address and network with support before you send.'),
('deposit','I sent USDT but nothing shows yet.','Blockchain confirmations can take a few minutes. If it still shows nothing, message us on WhatsApp with your transaction hash (TXID).'),
('deposit','Can I send a small test amount first?','Yes, and we recommend it for your first order.'),
('payout','How will I receive INR?','By UPI or bank transfer (IMPS / NEFT) to an account in your own name.'),
('payout','How long does a payout take?','Usually within minutes after your deposit is confirmed. Bank delays can occasionally add some time.'),
('payout','Where can I see my payout?','On the Payout Board, and in your bank or UPI app with the reference number we share.'),
('account','I entered the wrong mobile number.','Contact support on WhatsApp and we will help you update it.'),
('account','How do I use a referral code?','Enter it in the Referral field on the Register page.'),
('safe','Does Jit Pay ask for my password or OTP?','Never. Do not share your OTP, PIN or wallet seed phrase with anyone, including people claiming to be from Jit Pay.'),
('safe','How do I know a message is really from Jit Pay?','Only trust messages from the WhatsApp number, Telegram channel and email listed on this website.')]
help_=head('Help <span class="gold">Center</span>','Search for an answer or talk to our team.')+f'''
<section style="padding-top:0"><div class="wrap" style="max-width:900px">
<div class="search rv">{ic('search')}<input id="faq-q" type="search" placeholder="Search: payout, TRC20, referral..." aria-label="Search help"></div>
<div class="cats rv">{''.join(f'<button class="cat{" on" if k=="all" else ""}" data-cat="{k}">{n}</button>' for k,n in cats)}</div>
<div id="faq-list" class="rv">{''.join(faq(*f) for f in F)}</div><p class="empty" id="faq-empty" style="display:none">No answer found. Message us below and we will help.</p></div></section>
<section style="padding-top:20px"><div class="wrap"><div class="sec-head"><h2 class="rv">Still need help?</h2></div>
<div class="grid g3">
<a class="card cc rv" data-wa="Hi Jit Pay, I need help"><div class="ico" style="background:#25D366;color:#fff">{WAI}</div><div><h3>WhatsApp</h3><p>+91 80992 40413</p></div></a>
<a class="card cc rv" href="https://t.me/+7p9t-6fi8Cs0NTRl" target="_blank" rel="noopener"><div class="ico" style="background:#229ED9;color:#fff">{TGI}</div><div><h3>Telegram</h3><p>Join our channel</p></div></a>
<a class="card cc rv" href="mailto:crovellapvtlmt@gmail.com"><div class="ico">{ic('mail')}</div><div><h3>Email</h3><p style="word-break:break-all">crovellapvtlmt@gmail.com</p></div></a></div>
<div class="formcard rv" style="margin-top:36px"><div><h3 style="margin-bottom:16px">Send us your question</h3>
<form data-form="help" novalidate>
<div class="field"><label>Your name</label><input name="name" data-v="name" autocomplete="name"><span class="err"></span></div>
<div class="field"><label>Mobile number</label><input name="phone" data-v="phone" inputmode="numeric" maxlength="10" autocomplete="tel"><span class="err"></span></div>
<div class="field"><label>Topic</label><select name="topic"><option>Deposit</option><option>Payout</option><option>Account</option><option>Other</option></select></div>
<div class="field"><label>Your issue</label><textarea name="msg" data-v="msg" rows="4"></textarea><span class="err"></span></div>
<button class="btn btn-gold" style="width:100%" type="submit">{WAI}Send to support</button></form></div>
<div class="success"><div class="tick">{ic('check')}</div><h3>Ready to send</h3><p style="margin:10px 0 20px">Tap below to send your question to our team on WhatsApp.</p><a class="btn btn-wa" href="#" target="_blank" rel="noopener">{WAI}Open WhatsApp</a></div></div></div></section>'''

# ---------- REGISTER ----------
register=head('Create your <span class="gold">free account</span>','Join Jit Pay and start turning USDT into INR.')+f'''
<section style="padding-top:10px"><div class="wrap"><div class="formcard rv"><div>
<form data-form="register" novalidate>
<div class="field"><label>Full name</label><input name="name" data-v="name" autocomplete="name" placeholder="As on your bank account"><span class="err"></span></div>
<div class="field"><label>Mobile number</label><input name="phone" data-v="phone" inputmode="numeric" maxlength="10" autocomplete="tel" placeholder="10 digit mobile"><span class="err"></span></div>
<div class="field"><label>Email (optional)</label><input name="email" data-v="email" type="email" autocomplete="email"><span class="err"></span></div>
<div class="field"><label>Referral code (optional)</label><input name="ref"></div>
<label class="chk"><input type="checkbox"><span>I agree to the terms and confirm I follow the laws that apply to me.</span></label>
<button class="btn btn-gold" style="width:100%" type="submit">{pic('register')}Register now</button></form></div>
<div class="success"><div class="tick">{ic('check')}</div><h3>You're almost in!</h3><p style="margin:10px 0 20px">Confirm your registration with our team on WhatsApp to activate your account.</p><a class="btn btn-wa" href="#" target="_blank" rel="noopener">{WAI}Confirm on WhatsApp</a></div></div>
<div class="grid g3" style="margin-top:44px">{feat('lock','Private','We only ask for what we need.')}{feat('zap','Quick','Takes under a minute.')}{feat('headset','Supported','Help on WhatsApp anytime.')}</div></div></section>'''

pages=[('home','index.html','Home','Sell USDT, get INR in minutes. India\'s fast and trusted OTC desk.',home),
('payouts','payouts.html','Payout Board','Live Jit Pay payout board.',payouts),
('rewards','rewards.html','Rewards','Jit Pay rewards and referral program.',rewards),
('download','download.html','Download App','Download the Jit Pay app.',download),
('help','help-center.html','Help Center','Answers and support for Jit Pay users.',help_),
('register','register.html','Register','Create your free Jit Pay account.',register)]
for k,f,t,d,b in pages: open(f,'w',encoding='utf8').write(page(k,t,d,b))
print('built')

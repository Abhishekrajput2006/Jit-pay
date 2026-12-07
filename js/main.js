(function(){
const J=window.JIT,$=(s,r=document)=>r.querySelector(s),$$=(s,r=document)=>[...r.querySelectorAll(s)];
const fmt=n=>Number(n).toLocaleString('en-IN');
function toast(t){let e=$('.toast');if(!e){e=document.createElement('div');e.className='toast';document.body.appendChild(e)}e.textContent=t;e.classList.add('show');clearTimeout(e._t);e._t=setTimeout(()=>e.classList.remove('show'),3200)}
const wa=t=>`https://t.me/share/url?url=${encodeURIComponent(J.telegram)}&text=${encodeURIComponent(t)}`;
$$('[data-wa]').forEach(a=>a.href=wa(a.dataset.wa));

/* reveal */
const io=new IntersectionObserver(es=>es.forEach(e=>{if(e.isIntersecting){e.target.classList.add('in');io.unobserve(e.target)}}),{threshold:.12});
$$('.rv').forEach((el,i)=>{el.style.setProperty('--d',(i%4)*.08+'s');io.observe(el)});

/* card spotlight + tilt */
$$('.card').forEach(c=>{c.addEventListener('pointermove',e=>{const r=c.getBoundingClientRect(),x=e.clientX-r.left,y=e.clientY-r.top;c.style.setProperty('--mx',x+'px');c.style.setProperty('--my',y+'px');if(e.pointerType==='mouse'&&!c.classList.contains('nt'))c.style.transform=`perspective(800px) rotateX(${(y/r.height-.5)*-6}deg) rotateY(${(x/r.width-.5)*6}deg) translateY(-4px)`});c.addEventListener('pointerleave',()=>c.style.transform='')});

/* sparks */
$$('.hero').forEach(h=>{for(let i=0;i<22;i++){const s=document.createElement('span');s.className='spark';s.style.cssText=`left:${Math.random()*100}%;bottom:${Math.random()*40}%;animation-duration:${5+Math.random()*7}s;animation-delay:${Math.random()*6}s`;h.appendChild(s)}});

/* payouts */
const names=['ra','sa','am','vi','pr','ni','ku','de','mo','ar','sh','ro'],tail=['***'];
const mk=(ago)=>{const u=[100,150,250,300,500,800,1000,1500,2000][Math.floor(Math.random()*9)];return{id:names[Math.floor(Math.random()*names.length)]+names[Math.floor(Math.random()*names.length)]+'***'+(10+Math.floor(Math.random()*89)),usdt:u,inr:Math.round(u*J.rate),method:['UPI','IMPS','UPI','NEFT'][Math.floor(Math.random()*4)],time:ago}};
let rows=J.demoPayouts?Array.from({length:10},(_,i)=>mk(i===0?'Just now':(i*2+1)+' min ago')):J.payouts.slice();
const rowHTML=(r,n)=>`<tr${n?' class="new"':''}><td>${r.id}</td><td>${fmt(r.usdt)} USDT</td><td class="inr">₹${fmt(r.inr)}</td><td><span class="mtd">${r.method}</span></td><td>${r.time}</td><td><span class="pill">✓ Paid</span></td></tr>`;
const tb=$('#board-body');
if(tb){tb.innerHTML=rows.map(r=>rowHTML(r)).join('');
  if(J.demoPayouts){setInterval(()=>{const r=mk('Just now');tb.insertAdjacentHTML('afterbegin',rowHTML(r,1));if(tb.children.length>12)tb.lastElementChild.remove()},6000)}
  $$('.demo-chip').forEach(c=>c.style.display=J.demoPayouts?'':'none')}
const tk=$('#ticker-track');
if(tk&&rows.length){const h=rows.slice(0,8).map(r=>`<div class="tk"><span class="dot"></span>${r.id} received <b>₹${fmt(r.inr)}</b> via ${r.method}</div>`).join('');tk.innerHTML=h+h}
$$('.demo-chip').forEach(c=>c.style.display=J.demoPayouts?'':'none');

/* calculator */
const cu=$('#c-usdt');
if(cu){const out=$('#c-inr'),upd=()=>{out.textContent='₹'+fmt(Math.floor((parseFloat(cu.value)||0)*J.rate))};cu.addEventListener('input',upd);upd();$$('.rate').forEach(e=>e.textContent=J.rate)}

/* contact links */
$$('[data-phone]').forEach(a=>{a.href='tel:'+J.phone.replace(/\s/g,'');});

/* download */
$$('[data-apk]').forEach(a=>a.addEventListener('click',e=>{if(J.apkUrl==='#'){e.preventDefault();toast('App link jald aa raha hai — abhi Telegram par maangein');}else{a.href=J.apkUrl}}));

/* Help Center: Contact / Raise Ticket tabs */
const helpTabs=$$('[data-help-tab]'),helpPanels=$$('[data-help-panel]');
if(helpTabs.length&&helpPanels.length){
 const activateHelpTab=(name)=>{
  helpTabs.forEach(b=>{const active=b.dataset.helpTab===name;b.classList.toggle('active',active);b.setAttribute('aria-selected',active?'true':'false')});
  helpPanels.forEach(p=>{const active=p.dataset.helpPanel===name;p.hidden=!active;p.classList.toggle('active',active)});
 };
 helpTabs.forEach(b=>b.addEventListener('click',()=>activateHelpTab(b.dataset.helpTab)));
 const syncHelpHash=()=>{if(location.hash==='#raise-ticket')activateHelpTab('ticket');else if(location.hash==='#contact-support')activateHelpTab('contact')};
 window.addEventListener('hashchange',syncHelpHash);
 syncHelpHash();
 if(!location.hash)activateHelpTab('contact');
}

/* help center */
const faqs=$$('#faq-list details');
if(faqs.length){let cat='all',q='';const run=()=>{let n=0;faqs.forEach(d=>{const ok=(cat==='all'||d.dataset.cat===cat)&&d.textContent.toLowerCase().includes(q);d.style.display=ok?'':'none';if(ok)n++});$('#faq-empty').style.display=n?'none':'block'};
  $$('.cat').forEach(b=>b.addEventListener('click',()=>{$$('.cat').forEach(x=>x.classList.remove('on'));b.classList.add('on');cat=b.dataset.cat;run()}));
  $('#faq-q').addEventListener('input',e=>{q=e.target.value.toLowerCase().trim();run()})}

/* forms */
function validate(f){let ok=true;$$('[data-v]',f).forEach(i=>{const v=i.value.trim(),t=i.dataset.v;let m='';
  if(t==='name'&&v.length<2)m='Please enter your full name';
  if(t==='phone'&&!/^[6-9]\d{9}$/.test(v))m='Enter a valid 10 digit mobile number';
  if(t==='email'&&v&&!/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(v))m='Enter a valid email address';
  if(t==='msg'&&v.length<(f.dataset.form==='ticket'?10:5))m=f.dataset.form==='ticket'?'Please enter at least 10 characters':'Please describe your issue';
  i.classList.toggle('bad',!!m);const e=i.parentElement.querySelector('.err');if(e)e.textContent=m;if(m)ok=false});return ok}
$$('form[data-form]').forEach(f=>f.addEventListener('submit',async e=>{e.preventDefault();if(!validate(f))return;
  const chk=$('input[type=checkbox]',f);if(chk&&!chk.checked){toast('Please accept the terms to continue');return}
  const d=Object.fromEntries(new FormData(f));const kind=f.dataset.form;
  let msg='';
  if(kind==='register')msg=`Hi Jit Pay, I want to register.\nName: ${d.name}\nMobile: ${d.phone}\nEmail: ${d.email||'-'}\nReferral: ${d.ref||'-'}`;
  else if(kind==='ticket')msg=`Hi Jit Pay Support, I would like to raise a support ticket.\nCategory: ${d.category}\nSubject: ${d.subject||'-'}\nOrder number: ${d.order||'-'}\nContact email: ${d.email||'-'}\nName: ${d.name}\nMobile: ${d.phone}\nMessage: ${d.msg}`;
  else msg=`Hi Jit Pay, I need support.\nName: ${d.name}\nMobile: ${d.phone}\nTopic: ${d.topic||'General'}\nMessage: ${d.msg}`;
  if(J.registerEndpoint){try{await fetch(J.registerEndpoint,{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({kind,...d})})}catch(_){}}
  try{localStorage.setItem('jit_last_'+kind,JSON.stringify({name:d.name,t:Date.now()}))}catch(_){}
  const card=f.closest('.formcard'),success=card&&$('.success',card),link=success&&$('.btn-tg',success);
  if(link)link.href=wa(msg);
  f.style.display='none';
  if(success)success.classList.add('show');
  if(card)card.scrollIntoView({behavior:'smooth',block:'center'});
}));
})();


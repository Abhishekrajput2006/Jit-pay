/* JitPay GitHub Pages demo auth. Data is stored only in this browser's localStorage. */
(()=>{
 const USERS='jitpay_static_users_v1', SESSION='jitpay_static_session_v1';
 const read=()=>{try{return JSON.parse(localStorage.getItem(USERS)||'[]')}catch(_){return[]}};
 const write=a=>localStorage.setItem(USERS,JSON.stringify(a));
 const clean=s=>String(s||'').trim();
 const code=()=> 'JP'+Math.random().toString(36).slice(2,8).toUpperCase();
 const current=()=>{const id=localStorage.getItem(SESSION);return read().find(u=>u.id===id)||null};
 const saveSession=u=>localStorage.setItem(SESSION,u.id);
 const linkFor=u=>location.origin+location.pathname.replace(/(?:register|account|wallet)\.html$/,'')+'register.html?ref='+encodeURIComponent(u.referralCode);
 const esc=s=>String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
 const api={read,current,linkFor,esc,logout(){localStorage.removeItem(SESSION);location.href='account.html'},register(data){let users=read(),name=clean(data.name),mobile=clean(data.mobile),email=clean(data.email).toLowerCase(),password=String(data.password||''),ref=clean(data.ref).toUpperCase();if(name.length<2)throw Error('Enter your full name.');if(!/^[6-9]\d{9}$/.test(mobile))throw Error('Enter a valid 10-digit Indian mobile number.');if(password.length<10)throw Error('Password must be at least 10 characters.');if(users.some(u=>u.mobile===mobile))throw Error('This mobile number is already registered. Please sign in.');if(email&&users.some(u=>u.email===email))throw Error('This email is already registered.');let inviter=ref?users.find(u=>u.referralCode===ref):null;if(ref&&!inviter)throw Error('Referral code is invalid.');let u={id:'JP'+Date.now().toString(36).toUpperCase(),name,mobile,email,password,referralCode:code(),referredBy:inviter?inviter.id:null,referredByCode:inviter?inviter.referralCode:'',createdAt:new Date().toISOString()};users.push(u);write(users);saveSession(u);return u},login(mobile,password){let u=read().find(x=>x.mobile===clean(mobile)&&x.password===String(password||''));if(!u)throw Error('Mobile number or password is incorrect.');saveSession(u);return u}};
 window.JitPayAuth=api;
})();

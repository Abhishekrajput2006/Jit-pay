(()=>{
 const $=s=>document.querySelector(s),fmt=n=>'₹'+Number(n||0).toLocaleString('en-IN',{minimumFractionDigits:2,maximumFractionDigits:2});
 const u=window.JitPayAuth?.current();
 if(!u){$('#wallet-auth').hidden=false;$('#wallet-panel').hidden=true;$('#withdraw-history').hidden=true;$('#my-referrals').hidden=true;return;}
 $('#wallet-auth').hidden=true;$('#wallet-panel').hidden=false;$('#withdraw-history').hidden=true;$('#my-referrals').hidden=false;
 $('#wallet-balance').textContent=fmt(0);$('#wallet-user').textContent=u.name;$('#wallet-code').textContent=u.id;
 const link=JitPayAuth.linkFor(u);$('#my-ref-code').textContent=u.referralCode;$('#my-ref-link').value=link;
 const invited=JitPayAuth.read().filter(x=>x.referredBy===u.id);$('#my-ref-list').innerHTML=invited.length?invited.map(x=>`<div style="padding:10px 0;border-bottom:1px solid #52649a"><b>${JitPayAuth.esc(x.name)}</b> · ${JitPayAuth.esc(x.id)}<br><small>Joined: ${new Date(x.createdAt).toLocaleString()}</small></div>`).join(''):'<p>No referrals yet. Share your link to invite friends.</p>';
 $('#copy-ref-link').onclick=async()=>{try{await navigator.clipboard.writeText(link);$('#ref-copy-message').textContent='Referral link copied!'}catch(_){$('#my-ref-link').select();$('#ref-copy-message').textContent='Select and copy your link.'}};
 $('#share-ref-link').onclick=async()=>{try{if(navigator.share)await navigator.share({title:'Join Jit Pay',text:'Register using my referral link',url:link});else{await navigator.clipboard.writeText(link);$('#ref-copy-message').textContent='Referral link copied!'}}catch(e){if(e.name!=='AbortError')$('#ref-copy-message').textContent='Please copy the referral link.'}};
 const msg=$('#wallet-message');if(msg)msg.textContent='Frontend demo: wallet balance and withdrawals require a secure backend.';
 const btn=$('#withdraw-submit');if(btn)btn.onclick=()=>{if(msg)msg.textContent='Withdrawals are disabled in this frontend-only version.'};
})();

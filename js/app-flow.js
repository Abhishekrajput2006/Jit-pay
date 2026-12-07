(function(){
const rates={game:107,stock:115,mix:126,hacker:140};
const labels={game:"PURE GAME FUND",stock:"PURE STOCK FUND",mix:"MIX FUND",hacker:"HACKER FUND"};
const $=s=>document.querySelector(s), $$=s=>[...document.querySelectorAll(s)];
const fmt=n=>Number(n||0).toLocaleString("en-IN",{minimumFractionDigits:2,maximumFractionDigits:2});
let fund="game";
const amount=$("#sell-amount");
const depositAddresses={TRC20:{title:"USDT (TRC20)",address:"TCsmwg7pQCFAUmSa2MhZujr34AJ8A95EdH",qr:"img/trc20-qr.webp",warning:"Only send USDT on the TRON (TRC20) network to this address. Sending other assets or using another network may result in permanent loss."},BEP20:{title:"USDT (BEP20)",address:"0xA1270DF018B5d7207F8F49675497F222Fdb78414",qr:"img/bep20-qr.webp",warning:"Only send USDT on the BNB Smart Chain (BEP20) network to this address. Sending other assets or using another network may result in permanent loss."}};
function updateDeposit(){const n=$("#network");if(!n)return;const d=depositAddresses[n.value]||depositAddresses.TRC20;$("#deposit-network-title").textContent=d.title;$("#deposit-address").textContent=d.address;$("#deposit-qr").src=d.qr;$("#deposit-qr").alt=d.title+" deposit QR code";$("#deposit-warning").textContent=d.warning;}
const networkSelect=$("#network");if(networkSelect){networkSelect.addEventListener("change",updateDeposit);updateDeposit();}
const copyDeposit=$("#copy-deposit-address");if(copyDeposit){copyDeposit.addEventListener("click",async()=>{try{await navigator.clipboard.writeText($("#deposit-address").textContent);copyDeposit.textContent="Copied";setTimeout(()=>copyDeposit.textContent="Copy",1600)}catch(_){alert("Please select and copy the address manually.")}})}

function update(){
 if(!amount)return;
 let n=Math.max(0,Number(amount.value)||0),rate=rates[fund];
 $("#selected-fund-label").textContent=labels[fund];
 $("#selected-rate").textContent=rate;
 $("#receive-amount").textContent="₹"+fmt(n*rate);
 $$(".quick-amounts button").forEach(b=>b.classList.toggle("selected",Number(b.dataset.amount)===n));
}
if(amount){
 const params=new URLSearchParams(location.search),requested=params.get("fund");
 if(rates[requested])fund=requested;
 $$(".tier").forEach(b=>{b.classList.toggle("selected",b.dataset.fund===fund);b.addEventListener("click",()=>{fund=b.dataset.fund;$$(".tier").forEach(x=>x.classList.toggle("selected",x===b));update()})});
 amount.addEventListener("input",update);
 $$(".quick-amounts button").forEach(b=>b.addEventListener("click",()=>{amount.value=b.dataset.amount;update()}));
 update();
 const show=(n)=>{["#quote-card","#transfer-card","#proof-card"].forEach((s,i)=>$(s).classList.toggle("hidden",i!==n));$$(".step").forEach((e,i)=>e.classList.toggle("active",i<=n));$("#step-label").textContent=`Step ${n+1} of 3 · ${["Quote","Transfer","Proof"][n]}`;window.scrollTo({top:0,behavior:"smooth"})};
 $("#continue-transfer").addEventListener("click",()=>{let v=Number(amount.value);if(v<100||v>50000){alert("Enter an amount between 100 and 50000 USDT.");return}$("#transfer-quote").textContent=v+" USDT · "+labels[fund];$("#transfer-inr").textContent="₹"+fmt(v*rates[fund]);show(1)});
 $("#back-quote").addEventListener("click",()=>show(0));
 $("#continue-proof").addEventListener("click",()=>{if(!$("#txid").value.trim()){alert("Please enter your transaction reference.");return}show(2)});
 $("#back-transfer").addEventListener("click",()=>show(1));
 $("#submit-proof").addEventListener("click",()=>{let name=$("#proof-name").value.trim(),phone=$("#proof-phone").value.trim(),tx=$("#txid").value.trim();if(!name||!/^[6-9]\d{9}$/.test(phone)){alert("Enter your name and valid 10-digit mobile number.");return}
 const msg=`Hi Jit Pay, please verify my USDT selling request.\\nName: ${name}\\nMobile: ${phone}\\nFund: ${labels[fund]}\\nAmount: ${amount.value} USDT\\nRate: ₹${rates[fund]}\\nEstimated INR: ₹${fmt(Number(amount.value)*rates[fund])}\\nNetwork: ${$("#network").value}\\nTx reference: ${tx}\\nNote: ${$("#transfer-note").value||"-"}`;
 location.href="https://t.me/share/url?url="+encodeURIComponent("https://t.me/+7p9t-6fi8Cs0NTRl")+"&text="+encodeURIComponent(msg);
 });
}
// Wallet: local demo account form only; no real withdrawal is initiated.
const add=$("#add-account");
if(add){add.addEventListener("click",()=>$("#account-form").classList.toggle("hidden"));
 $("#save-account").addEventListener("click",()=>{let h=$("#account-holder").value.trim(),u=$("#account-upi").value.trim();if(!h||!u){alert("Enter account holder and UPI/bank details.");return}$("#account-list").innerHTML=`<span class="account-chip">▣ ${h} · ${u} · Default</span>`;$("#account-form").classList.add("hidden")});
 $("#withdraw-submit").addEventListener("click",()=>{let n=Number($("#withdraw-amount").value);if(n<10000||n>1000000){alert("Withdrawal amount must be between ₹10,000 and ₹10,00,000.");return}if(!$("#account-list .account-chip")){alert("Please add a payout account first.");return}alert("This is a demo screen. Connect a verified backend before enabling withdrawals.");});
}
})();
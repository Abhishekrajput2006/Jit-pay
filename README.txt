JIT PAY WEBSITE - kaise use kare
1. Saari files kisi bhi hosting par upload karo (index.html root me).
2. Settings badalne ke liye js/data.js kholo: rate, APK link, payout data, register endpoint.
3. Real payouts lagane ke baad demoPayouts: false kar do.
4. Page badalne ho to build.py edit karke "python3 build.py" chalao.

5. Updated build includes four additional responsive content sections on each HTML page.
6. Help Center has separate Contact Support and Raise a Ticket forms. Form submissions prepare a WhatsApp message; configure a backend endpoint if you need server-side ticket storage.
7. Existing navigation links and page routes are preserved.

8. Selling flow added: sell.html includes four selectable fund tiers, amount presets, INR estimate, quote/transfer/proof steps, and WhatsApp handoff for manual verification.
9. Wallet and app navigation added: wallet.html, orders.html, and me.html. Wallet/account/withdrawal screens are front-end demo UI only.
10. IMPORTANT: Before accepting real USDT or processing INR withdrawals, connect a secure backend, verified wallet/address generation, transaction verification, KYC/compliance checks, payout provider, and admin approval. Never treat the front-end demo as a live payment system.
11. Fund rates shown in the sample UI (₹107/₹115/₹126/₹140) are illustrative. Update them only after confirming your actual business rates and terms.


Selling flow pages: sell.html, wallet.html, orders.html, me.html. Shared desktop header and mobile round sticky navigation match the original navy-and-gold Jit Pay theme.

JIT PAY - SECURE WALLET & ADMIN BACKEND (PHP + MySQL)
=====================================================

IMPORTANT
- This package adds a server-side wallet and withdrawal workflow. It does NOT connect to a bank, UPI payout provider, or blockchain custodian.
- Admin approval/status changes are internal records. A human must verify and send the payout through a regulated/appropriate payout provider, then mark it Completed.
- Do not load real customer funds until your legal, KYC/AML, tax, custody, payout-provider and security requirements have been reviewed and implemented.
- Never host this on a static-only service (GitHub Pages/Netlify static). It needs PHP 8.1+ and MySQL 8+/MariaDB with PDO MySQL.

LOCAL SETUP (WINDOWS)
1. Install XAMPP (Apache + PHP + MySQL/MariaDB).
2. Extract the entire ZIP into C:\xampp\htdocs\jitpay (keep backend/, css/, img/, js/ together).
3. Start Apache and MySQL from XAMPP Control Panel.
4. Open http://localhost/phpmyadmin and create a database named jitpay using utf8mb4_unicode_ci.
5. Select the jitpay database, choose Import, and import backend/schema.sql.
6. Open backend/config.php. Set db_host=127.0.0.1, db_name=jitpay, db_user and db_pass to your local MySQL credentials.
7. (EASY) phpMyAdmin me jitpay DB select karo -> Import -> backend/admin_seed.sql. Isse admin 'jitadmin' ban jayega (CLI ki zarurat nahi).
   (Optional/CLI) Open Command Prompt in C:\xampp\htdocs\jitpay and run:
      C:\xampp\php\php.exe backend\create_admin.php
   Enter an admin username and a unique password of at least 14 characters. This is CLI-only; the script refuses browser access.
8. Visit http://localhost/jitpay/ and register a test user.
9. Admin login: http://localhost/jitpay/backend/admin/
   Customer wallet: http://localhost/jitpay/wallet.html

HOSTING LATER
1. Choose a hosting plan that explicitly supports PHP 8.1+ and MySQL/MariaDB. Upload the whole website folder.
2. Create a database and database user in hosting control panel. Import backend/schema.sql.
3. Set credentials in backend/config.php (prefer environment variables where available). Set session_secure=true / JITPAY_HTTPS=1 after HTTPS is active.
4. Ensure backend/config.php, backend/schema.sql, and admin tools are not publicly downloadable. Recommended: configure the web server to deny direct access to backend/*.sql and config files; keep config.php outside public web root if your hosting permits and adjust bootstrap.php.
5. Run create_admin.php using hosting SSH/terminal. Delete/disable any setup utilities after creating the admin.
6. Test with low-value test accounts before launch. Enforce HTTPS, backups, strong unique passwords, least-privilege DB credentials, rate limiting/WAF, monitoring and access logs.

FEATURES INCLUDED
- Customer registration with password_hash(), sign-in and PHP server sessions.
- Unique generated User ID (JPxxxxxxxx), server-side wallet balance.
- Withdrawal requests begin as Processing. Amount is reserved immediately and deducted from available balance in a DB transaction.
- Admin can view all requests and customer identity/payout destination; Processing -> Approved or Rejected; Approved -> Completed.
- Rejecting a request refunds the reserved amount exactly once. Completed withdrawals are terminal.
- Admin credit/debit by user ID/mobile/name search; debit cannot make balance negative.
- Immutable transaction ledger records amount, resulting balance, admin, date/time and reason.
- PDO prepared statements, password hashing, CSRF token, session regeneration, role checks and row-level locks.

STATUS RULES
Processing: user submitted; amount held from available balance.
Approved: admin checked and approved; payout still needs to be sent externally.
Rejected: request declined; held amount is refunded to wallet.
Completed: payout has been sent and manually confirmed by admin.

NOT INCLUDED / REQUIRED BEFORE REAL PAYMENTS
- Automatic bank/UPI payout API, blockchain deposit verification, real-time chain monitoring, KYC/AML workflow, 2FA, email/SMS OTP, dispute/fraud controls, rate limiting and compliance review.
- Existing USDT deposit addresses/QRs must be verified as belonging to the business before being displayed for real deposits.
- Current sell flow still hands off transaction proof to Telegram; it does not automatically credit wallet balances.

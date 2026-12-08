JIT PAY WEBSITE PACKAGE

Referral features included in this package:
- Every registered account receives a unique referral code from the PHP/MySQL backend.
- Each user gets a personal invite URL and Copy / Share controls on the Wallet page.
- Links in the form account.html?ref=CODE automatically fill and lock the referral field.
- The backend permanently stores the referrer relationship in users.referred_by.
- Users see their invited users on Wallet.
- Admin > Referral Tracking lists referred user details, referrer details, the code used, each user's own code/invite link, registration date, and direct referral totals.
- Admin links open the real server-side admin login.

IMPORTANT: These are server-backed features, not browser-only demo data. The website requires PHP 8.1+ with PDO MySQL and mbstring extensions, plus MySQL/MariaDB. It cannot create shared accounts or show all users to an admin when opened as a local HTML file or hosted on a static-only service. For a real public website, the package must be uploaded to a PHP/MySQL web host and backend/config.php must contain that host's database credentials. Database tables and referral columns are created automatically when the backend can access the database; no manual SQL import is required.

Admin account: create it using the CLI tool backend/create_admin.php after the PHP/MySQL environment is running. Do not use the old browser-only admin page.

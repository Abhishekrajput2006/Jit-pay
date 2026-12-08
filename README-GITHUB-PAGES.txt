JIT PAY — GITHUB PAGES FRONTEND VERSION

This build is static HTML/CSS/JavaScript for GitHub Pages. No PHP, MySQL, XAMPP, or server setup is used.

PAGES
- register.html: create a demo account; ?ref=CODE auto-fills the inviter's code.
- account.html: sign in or create an account.
- wallet.html: shows the signed-in user's referral code, invite link, and invited users.
- admin.html: local referral overview and CSV export.

DEMO ADMIN KEY: JITPAY-DEMO-ADMIN

IMPORTANT LIMITATIONS
This is FRONTEND-ONLY. Accounts and referral records are stored in localStorage in the visitor's own browser. The admin page can only see accounts created in that same browser/profile on that same device. Other visitors' browsers do not share data with it. Clearing browser data removes the demo accounts. This is not secure authentication and must not be used for real money, wallet balances, identity documents, or production user data. The withdrawal form is disabled in this build.

PUBLISH
Upload the contents of this folder (including css/, js/, and img/) to the root of your GitHub Pages repository. Keep index.html at the repository root. In GitHub: Settings > Pages > Deploy from a branch > select your branch and /(root). Wait for the Pages deployment to finish, then open the published site URL.

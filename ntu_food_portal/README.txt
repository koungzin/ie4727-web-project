NTU Food Portal — Base Version (HTML/CSS/JS/PHP/MySQL)
====================================================
Quick Start (XAMPP / MAMP / WAMP):
1) Copy the 'ntu_food_portal' folder into your web root (e.g., htdocs).
2) Create the database:
   - In phpMyAdmin, run schema.sql
3) Configure db.php with your MySQL credentials.
4) Open http://localhost/ntu_food_portal/index.html

Pages (within the 5–10 page requirement):
- index.html            (Home)
- menu.html             (Menu with required <table>)
- order.html            (Order form: >=4 fields, client validation)
- order_confirm.php     (Server-side processing; inserts into DB; generates confirmation page; email stub)
- order_status.php      (Server-side generated status page using SELECT)
- feedback.html         (Feedback form)
- feedback_submit.php   (Server-side insert of feedback)
- admin_update.php      (Admin status update page; uses UPDATE)

DB Transactions:
- SELECT, INSERT, UPDATE are implemented (see *.php).

Email:
- The PHP mail() call is present but commented out by default (local servers may not be configured).
  Uncomment in order_confirm.php and adjust 'From' / recipient to your own local test account.

No frameworks or disallowed features were used (no Bootstrap, no jQuery, no AJAX, no iframes).

Accessibility:
- Labels paired with inputs; proper headings and semantic markup.

Security notes (basic):
- Server-side validation/sanitization, prepared statements (PDO) for SQL.

Modern Enhancement ideas (do only after Base Version is complete):
- Swap CSS to Tailwind; move backend to Node/Express; or use Firebase auth/DB, etc.

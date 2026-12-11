CLOTHINGSYSTEM - INTEGRATED STOREFRONT

WHAT IS INCLUDED
- Frontend: HTML, CSS and JavaScript storefront pages.
- Backend: PHP API endpoints in the api/ folder, plus legacy PHP pages.
- Database: clothing_system.sql.
- Product search: searches product names and descriptions loaded from the database.
- Currency: EGP.

RUN WITH XAMPP
1. Start Apache and MySQL in XAMPP Control Panel.
2. Make sure the database named clothing_system already exists and contains the supplied tables.
   If you are setting up a brand-new database, import clothing_system.sql once through phpMyAdmin.
   Do NOT re-import over an existing database containing real/test orders you want to keep.
3. Copy this whole ClothingSystem_Integrated folder into C:\xampp\htdocs\.
4. Open this address in your browser:
   http://localhost/ClothingSystem_Integrated/
   The folder homepage now opens the actual frontend storefront automatically.
5. Use Products to browse/filter/search, Login / Register for accounts, Cart to review items,
   and Checkout to submit an order.

DATABASE CONNECTION
The db.php file uses standard XAMPP defaults:
- Host: localhost
- Username: root
- Password: blank
- Database: clothing_system
If your MySQL root account has a password, update db.php.

IMPORTANT NOTES
- Always open the site through localhost, not by double-clicking HTML files.
- Keep all project files and the api/ folder together at the same folder level.
- Cart contents are stored in browser localStorage. Checkout sends product IDs and quantities
  to the server. The API reads current product names/prices from the database, recalculates
  totals, checks stock, and saves the order and order items in a database transaction.
- Product images use database paths when available and frontend fallback images otherwise.
- A successful PHP/JavaScript syntax check does not replace testing on your own XAMPP + database.

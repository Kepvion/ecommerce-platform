# Client Handover Guide & Deployment Manual
**Project**: ApexStore — Full-Stack E-Commerce & Admin Management System  
**Framework**: PHP 8.2+ / Laravel 12 / MySQL (MariaDB) / Tailwind CSS / Razorpay SDK  

---

## 📑 Table of Contents
1. [Why Did the Website Stop When Closed?](#1-why-did-the-website-stop-when-closed)
2. [How to Run the Website Anytime (1-Click & Terminal)](#2-how-to-run-the-website-anytime)
3. [How to Package & Hand Over the Project to Your Client](#3-how-to-package--hand-over-the-project-to-your-client)
4. [Deployment Guides (cPanel / Shared Hosting vs VPS)](#4-deployment-guides)
5. [What to Inform the Client (Key Settings to Configure)](#5-what-to-inform-the-client)
6. [Ready-to-Copy Client Message / Email Template](#6-ready-to-copy-client-message--email-template)

---

## 1. Why Did the Website Stop When Closed?

A full-stack Laravel + MySQL web application requires two running processes:
1. **MySQL / MariaDB Server**: Stores your products, orders, customers, and settings.
2. **PHP Web Server (`artisan serve`)**: Processes web requests and serves the pages.

When you closed the terminal or command window, Windows automatically terminated those background processes. Without them running, visiting `http://localhost:8000` resulted in a "Connection refused" or "Site can't be reached" error.

---

## 2. How to Run the Website Anytime

### Method A: One-Click Launcher (Easiest)
In your project folder `C:\Users\LENOVO\.gemini\antigravity\scratch\ecommerce-platform\`:
1. Double-click **`START_WEBSITE.bat`**.
2. It automatically checks and starts MySQL, starts the Laravel web server, and opens both the **Storefront** and **Admin Panel** in your default browser.
3. To shut down when you are finished, simply double-click **`STOP_WEBSITE.bat`**.

### Method B: Via Terminal / PowerShell
If you prefer running commands manually:
1. **Start MySQL Server**:
   ```powershell
   & "C:\xampp\mysql\bin\mysqld.exe" --defaults-file="C:\xampp\mysql\bin\my.ini" --console
   ```
2. **In a second terminal, start the Laravel server**:
   ```powershell
   cd C:\Users\LENOVO\.gemini\antigravity\scratch\ecommerce-platform
   & "C:\xampp\php\php.exe" artisan serve --port=8000
   ```
3. Open your browser to:
   - **Storefront**: [http://127.0.0.1:8000](http://127.0.0.1:8000)
   - **Admin Console**: [http://127.0.0.1:8000/admin/login](http://127.0.0.1:8000/admin/login)

---

## 3. How to Package & Hand Over the Project to Your Client

### What Files to Send the Client
You can send the client a single `.zip` file containing:
1. The full project code (`ecommerce-platform/`)
2. The pre-exported database SQL file: **`ecommerce_db_backup.sql`** (already generated in the project root!)
3. The `.env.example` file (with placeholders for production)
4. The `README.md` and `CLIENT_HANDOVER_GUIDE.md`

> [!TIP]
> **Pro Tip on Zipping**: You can exclude the `vendor/` and `node_modules/` folders to keep the ZIP file small (~15 MB). The client's developer can simply run `composer install` on their server. If the client does not have technical skills, include the `vendor/` directory so the zip is 100% plug-and-play.

---

## 4. Deployment Guides

### Option A: Deployment to Shared Hosting / cPanel (Hostinger, Bluehost, Namecheap, GoDaddy)
1. **Upload Files**: Upload the project ZIP into `public_html` (or a subfolder) via cPanel File Manager and extract it.
2. **Point Document Root**: Ensure your domain's Document Root points to the `public/` directory inside the project (e.g., `public_html/public` or `/home/user/ecommerce-platform/public`).
3. **Import Database**:
   - Go to cPanel -> **MySQL Databases** -> Create a new database and user.
   - Open **phpMyAdmin** -> Select the new database -> Click **Import** -> Upload `ecommerce_db_backup.sql`.
4. **Configure `.env`**:
   - Edit `.env` in File Manager:
     ```env
     APP_ENV=production
     APP_DEBUG=false
     APP_URL=https://yourclientdomain.com

     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=your_cpanel_db_name
     DB_USERNAME=your_cpanel_db_user
     DB_PASSWORD=your_cpanel_db_password
     ```
5. **Run Storage Link**: If SSH is available, run `php artisan storage:link`. On shared hosting without SSH, you can create a simple route or symlink in cPanel.

### Option B: Deployment to Cloud VPS (DigitalOcean, AWS EC2, Linode, Ubuntu 22.04/24.04)
1. Install PHP 8.2+, Nginx, MySQL, and Composer:
   ```bash
   sudo apt update && sudo apt install -y php8.2-fpm php8.2-mysql php8.2-curl php8.2-mbstring php8.2-xml php8.2-zip nginx mysql-server composer
   ```
2. Clone/Upload project to `/var/www/ecommerce-platform`.
3. Set permissions:
   ```bash
   sudo chown -R www-data:www-data /var/www/ecommerce-platform/storage /var/www/ecommerce-platform/bootstrap/cache
   sudo chmod -R 775 /var/www/ecommerce-platform/storage /var/www/ecommerce-platform/bootstrap/cache
   ```
4. Create MySQL database and import `ecommerce_db_backup.sql`:
   ```bash
   mysql -u root -p -e "CREATE DATABASE ecommerce_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   mysql -u root -p ecommerce_db < ecommerce_db_backup.sql
   ```
5. Configure Nginx root to `/var/www/ecommerce-platform/public`.
6. Run `php artisan config:cache && php artisan route:cache && php artisan view:cache`.

---

## 5. What to Inform the Client

When handing over the project, inform the client about these 5 key action items:

1. **Change Super Admin Password**:
   - Immediately log in at `/admin/login` and go to **Account Settings** to change the default password (`Admin@12345`) to their own private password.
2. **Configure Razorpay Live Keys**:
   - Go to **Admin Panel -> Settings -> Payment Settings**.
   - Change mode from `Test` to `Live`.
   - Paste their Razorpay Key ID (`rzp_live_...`) and Secret from their Razorpay Dashboard ([dashboard.razorpay.com](https://dashboard.razorpay.com)).
3. **Configure Store Identity & Contact Details**:
   - Go to **Admin Panel -> Settings -> Site Settings**.
   - Set their official Store Name, Support Phone, Email, Physical Address, and Social Media links.
4. **Set Up Delivery & Shipping Rules**:
   - Go to **Admin Panel -> Settings -> Delivery Settings**.
   - Set standard delivery fee (e.g. ₹99), free delivery threshold (e.g. ₹999), and estimated delivery turnaround time.
5. **Configure Email / SMTP for Customer Receipts**:
   - Go to **Admin Panel -> Settings -> Email Settings** or edit `.env` with their SMTP credentials (SendGrid, Mailgun, Amazon SES, or cPanel Webmail) so order confirmation emails are dispatched automatically.

---

## 6. Ready-to-Copy Client Message / Email Template

You can copy and paste the message below directly to your client:

```markdown
Dear [Client Name / Company],

We are pleased to announce that your custom E-Commerce Website and Administrative Management System has been fully developed, rigorously tested, and is ready for deployment.

Here are the complete access details and operational guidelines for your platform:

=======================================================
1. APPLICATION ACCESS & URLS
=======================================================
• Customer Storefront: https://[your-domain.com] (Local: http://127.0.0.1:8000)
• Administrative Portal: https://[your-domain.com]/admin/login (Local: http://127.0.0.1:8000/admin/login)

=======================================================
2. ADMINISTRATIVE ACCESS CREDENTIALS
=======================================================
• Super Admin Email: admin@ecommerce.test (or client's email)
• Initial Password:   Admin@12345
• Role:               Super Administrator (Full System Access)

Demo Customer Account (for testing checkout and orders):
• Customer Email:    customer@ecommerce.test
• Password:          Customer@12345

Active Test Promo Codes:
• "WELCOME10" (10% off cart subtotal)
• "FLAT500" (Flat ₹500 off orders over ₹2,000)

=======================================================
3. DELIVERED FEATURES & CAPABILITIES
=======================================================
✔ Responsive Customer Storefront: Hero slider banners, top categories, curated carousels (Featured, New Arrivals, Best Sellers), multi-faceted catalog filters, and variant selectors.
✔ Razorpay Online Payments & COD: Official Razorpay SDK integration (Cards, UPI, Net Banking) with instant verification and Cash on Delivery with inventory deduction.
✔ Order Management & Tax Invoices: Complete order dispatch workflow with print-ready commercial GST Tax Invoices.
✔ Stock Ledger & Low-Stock Alerts: Automated inventory tracking with audit logs for every stock adjustment.
✔ Catalog Ingestion & Product Migration Tool: Built-in catalog scraper, WooCommerce & Shopify API importers, image repair tools, and live migration logs.
✔ Content Management Suite (CMS): Dynamic banner sliders, editorial blog with rich formatting, customer review moderation, and static legal pages (Privacy, Terms, Returns).
✔ Database Backups: One-click SQL backup generator and download directly from the admin panel.

=======================================================
4. NEXT STEPS FOR GOING LIVE
=======================================================
1. Log into your Admin Console at /admin/login.
2. Go to Account Settings and update your password.
3. Under Settings -> Payment Settings, enter your live Razorpay Key ID & Secret to start accepting real customer payments.
4. Review your Store Information and Delivery Charges under Settings -> Site Settings.

The complete database dump ("ecommerce_db_backup.sql") and technical documentation have been provided in your package.

Please let us know if you have any questions or require assistance during your server setup.

Best regards,
[Your Name / Development Team]
```

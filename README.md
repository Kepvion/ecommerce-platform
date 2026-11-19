# ApexStore — Enterprise E-Commerce & Admin Management System

A full-stack, enterprise-grade e-commerce platform and administrative back-office system built with **PHP 8.2+**, **Laravel 12**, **MySQL (MariaDB)**, **Tailwind CSS**, and the official **Razorpay SDK**.

---

## 💻 Tech Stack & Architecture

- **Backend Framework**: Laravel 12 (MVC Architecture, Service Layer, Eloquent ORM)
- **Database**: MySQL / MariaDB (23 tables, relational schemas with foreign keys and cascade rules)
- **Frontend Stack**: Tailwind CSS, Alpine.js, FontAwesome 6, Chart.js
- **Payment Processing**: Official Razorpay PHP SDK (`razorpay/razorpay` v2.9.3) + Cash on Delivery (COD)
- **Session & Security**: Multi-Guard Authentication (`web` for customers, `admin` for administrative staff), CSRF protection, and audit logging.

---

## ⚡ Quick Start & Setup Instructions

### Prerequisites
- PHP 8.2 or higher (with `pdo_mysql`, `curl`, `mbstring`, `fileinfo`, `openssl` extensions enabled)
- MySQL / MariaDB (Port 3306)
- Composer 2.x

### Installation Steps

1. **Navigate to Project Directory**:
   ```bash
   cd C:\Users\LENOVO\.gemini\antigravity\scratch\ecommerce-platform
   ```

2. **Environment Configuration**:
   Verify or configure `.env`:
   ```env
   APP_NAME="ApexStore"
   APP_ENV=local
   APP_KEY=base64:...
   APP_DEBUG=true
   APP_URL=http://127.0.0.1:8000

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=ecommerce_db
   DB_USERNAME=root
   DB_PASSWORD=

   RAZORPAY_KEY_ID=rzp_test_51K9vQ4mZ8Qwer
   RAZORPAY_KEY_SECRET=9a8b7c6d5e4f3a2b1c0d9e8f
   ```

3. **Database Migration & Seeding**:
   ```bash
   php artisan migrate:fresh --seed
   ```

4. **Storage Link Setup**:
   ```bash
   php artisan storage:link
   ```

5. **Start Application Server**:
   ```bash
   php artisan serve --port=8000
   ```

---

## 🔐 System Logins & Credentials

| Role | Email | Password | Guard / Purpose |
| :--- | :--- | :--- | :--- |
| **Super Admin** | `admin@ecommerce.test` | `Admin@12345` | Full administrative control at `/admin/login` |
| **Staff Member** | `staff@ecommerce.test` | `Staff@12345` | Catalog & order management |
| **Customer** | `customer@ecommerce.test` | `Customer@12345` | Storefront shopping & customer portal at `/login` |
| **Customer 2** | `priya.patel@ecommerce.test` | `Customer@12345` | Secondary customer profile |

### Active Promotional Coupons
- `WELCOME10`: 10% discount on order subtotal (Min spend: ₹500, Max discount: ₹1,000)
- `FLAT500`: Flat ₹500 discount on orders over ₹2,000

---

## 🧭 System Route Directory

### Customer Storefront
- **Home**: `GET /`
- **Shop Catalog**: `GET /shop` (supports `?category=`, `?brand=`, `?sort=`, `?q=`, `?min_price=`, `?max_price=`)
- **Product Detail**: `GET /product/{slug}`
- **Cart**: `GET /cart`, `POST /cart/add`, `POST /cart/update`, `POST /cart/remove`, `POST /cart/coupon/apply`
- **Checkout**: `GET /checkout`, `POST /checkout/process`, `POST /checkout/razorpay/verify`, `GET /checkout/order-success/{orderNumber}`
- **Customer Account**: `GET /account/dashboard`, `GET /account/orders`, `GET /account/orders/{orderNumber}`, `GET /account/orders/{orderNumber}/invoice`, `GET /account/addresses`

### Admin Management Portal
- **Login**: `GET /admin/login`, `POST /admin/login`
- **Dashboard**: `GET /admin` (Analytics, Revenue metrics, Top products)
- **Product Migration Engine**: `GET /admin/product-migration` (Web Scraper, WooCommerce API, Shopify API)
- **Catalog Management**:
  - Products: `GET /admin/products`, `GET /admin/products/create`, `GET /admin/products/{id}/edit`
  - Categories: `GET /admin/categories`, `GET /admin/categories/create`
  - Brands: `GET /admin/brands`, `GET /admin/brands/create`
  - Inventory Stock Ledger: `GET /admin/inventory`, `GET /admin/inventory/history`
- **Sales & Orders**:
  - Orders: `GET /admin/orders`, `GET /admin/orders/{orderNumber}`, `GET /admin/orders/{orderNumber}/invoice`
  - Customers: `GET /admin/customers`, `GET /admin/customers/{id}`
  - Coupons: `GET /admin/coupons`, `GET /admin/coupons/create`
  - Financial Reports: `GET /admin/reports`, `GET /admin/reports/export-sales` (CSV Export)
- **Content CMS**:
  - Banners Slider: `GET /admin/content/banner-slider`
  - Promo Banners: `GET /admin/content/promo-banners`
  - Curation: `GET /admin/content/featured-products`, `GET /admin/content/new-arrivals`, `GET /admin/content/best-sellers`
  - Blog: `GET /admin/content/blog-posts`
  - Static Pages: `GET /admin/content/static-pages`
  - Reviews Moderation: `GET /admin/content/reviews`
- **Media & System**:
  - Media Library: `GET /admin/media` (Uploads & WebP Conversion)
  - Settings: `GET /admin/settings/site-settings`, `GET /admin/settings/payment-settings`, `GET /admin/settings/delivery-settings`, `GET /admin/settings/backup-restore`

---

## 💳 Razorpay Payment Gateway Integration

1. In the Admin Portal, navigate to **Settings -> Payment Settings**.
2. Set **Razorpay Mode** to `Test` or `Live`.
3. Provide your **Razorpay Key ID** and **Razorpay Key Secret**.
4. Both Credit/Debit Cards, UPI (GPay, PhonePe, Paytm), Net Banking, and Wallets are handled via the checkout window.
5. Signatures are verified using cryptographic `HMAC-SHA256` matching `razorpay_order_id` and `razorpay_payment_id`.
6. Cash on Delivery (COD) is natively supported with automated stock allocation.

---

## 🛠️ Maintenance & Database Backups

- **Stock Audit Logs**: Every stock adjustment generates an audit log row recording previous quantity, new quantity, and adjustment reason.
- **SQL Backups**: Admins can generate and download raw SQL database dumps directly from `/admin/settings/backup-restore`.
- **Media Optimization**: Images can be uploaded and losslessly converted to modern WebP assets from the Media Library.

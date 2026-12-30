# Multi-Vendor Online Grocery Management System (MVOGMS)

A full-featured PHP 8.2 multi-vendor online grocery e-commerce and management platform backed by **Cloudflare D1 (SQLite)** over its REST API, containerized with **Docker (Apache + PHP 8.2)**, and ready for deployment on **Render**.

---

## Features

- **Storefront (Clients)**
  - Browse featured and catalog grocery products (`/?page=products`) with keyword search, vendor filter, and category filter
  - Product detail view with real-time cart additions
  - Client registration (`/register.php`), login (`/login.php`), and profile management (`/?page=manage_account`)
  - Shopping cart grouped by vendor (`/?page=orders/cart`), checkout (`/?page=orders/checkout`), order tracking, and cancellation for pending orders (`/?page=orders/my_orders`)
- **Vendor Portal (`/vendor/`)**
  - Vendor registration (`/vendor/register.php`) and login (`/vendor/login.php`)
  - Vendor dashboard with category, product, and order metrics
  - Vendor-scoped Category CRUD, Product CRUD (with image upload), Order fulfillment & status updates, and Monthly Order Reports
- **Admin Portal (`/admin/`)**
  - Admin & Staff login (`/admin/login.php`) with role-based permissions (`type = 1` Administrator vs `type = 2` Staff)
  - Manage Vendors, Clients, Shop Types, System Users, Products, Orders, Monthly Reports, and System Settings/Branding
- **Cloudflare D1 & Security**
  - Parameterized `?` queries and atomic `batch()` operations via `includes/D1Client.php` (cURL + TLS stream fallback)
  - Bcrypt password hashing (`password_hash` / `password_verify`)
  - Role-based authorization on all portals and AJAX endpoints (`classes/Login.php`, `classes/Users.php`, `classes/Master.php`, `classes/SystemSettings.php`)
  - Strict `?page=` allowlist against LFI, HTML output escaping, validated image uploads, `HttpOnly`/`SameSite=Lax`/proxy-aware HTTPS session cookies, and Apache `.htaccess` hardening
  - Health endpoint (`/health.php`) verifying live D1 database connectivity

---

## Project Structure

```text
├── admin/                  # Admin & Staff portal
├── vendor/                 # Vendor portal (categories, products, orders, reports)
├── products/               # Public storefront catalog & product detail
├── orders/                 # Client cart, checkout, order history
├── classes/                # DBConnection, Login, Master, SystemSettings, Users
├── includes/               # env.php, D1Client.php, security.php
├── inc/                    # Shared storefront header, navbar, footer
├── dist/ & plugins/        # AdminLTE & bundled frontend assets
├── uploads/                # Uploaded & seeded images
├── schema.sql              # Cloudflare D1 (SQLite) schema & seed data
├── health.php              # Database health check endpoint
├── Dockerfile              # PHP 8.2 Apache container for Render
├── render.yaml             # Render Blueprint configuration
├── .htaccess               # Apache security & sensitive file protection
└── .env.example            # Environment variable template
```

---

## Seeded Demo Accounts

> Change all default passwords in production after initial login.

| Role | Portal URL | Username / Email | Password |
| :--- | :--- | :--- | :--- |
| **Administrator** | `/admin/` | `admin` | `admin123` |
| **Staff** | `/admin/` | `cblake` | `staff123` |
| **Vendor 1 (FreshMart Grocery)** | `/vendor/` | `shop101` | `vendor123` |
| **Vendor 2 (GreenLeaf Organics)** | `/vendor/` | `shop102` | `vendor123` |
| **Client (John Smith)** | `/login.php` | `jsmith@sample.com` | `jsmith123` |

---

## Local Development Setup

1. **Configure Environment Variables**
   Copy `.env.example` to `.env` and fill in your Cloudflare D1 credentials:
   ```env
   CF_ACCOUNT_ID=your_cloudflare_account_id
   CF_API_TOKEN=your_cloudflare_api_token
   CF_D1_DATABASE_ID=your_cloudflare_d1_database_id
   APP_ENV=development
   APP_TIMEZONE=Asia/Manila
   ```
   *(Both `CF_*` and `CLOUDFLARE_*` prefixes are supported.)*

2. **Initialize the D1 Database**
   Execute `schema.sql` against your Cloudflare D1 database (via Wrangler CLI `wrangler d1 execute <db-name> --remote --file=schema.sql` or via the Cloudflare D1 `/query` API).

3. **Run Locally**
   ```bash
   php -S localhost:8000
   ```
   Verify health at `http://localhost:8000/health.php`.

---

## Deploying to Render (Docker)

1. Push this repository to GitHub (`main` branch).
2. In the Render Dashboard, click **New + -> Web Service** (or **Blueprint** using `render.yaml`).
3. Connect your GitHub repository and confirm **Runtime: Docker** and **Health Check Path: `/health.php`**.
4. Under **Environment**, add your Cloudflare D1 variables (`CF_ACCOUNT_ID`, `CF_API_TOKEN`, `CF_D1_DATABASE_ID`).
5. Deploy and verify `https://<your-service>.onrender.com/health.php` returns `{"status":"ok","database":"connected"}`.

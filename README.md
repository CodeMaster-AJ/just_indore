# Just Indore v1.0

A professional local business directory and lead generation platform built for **Indore, India**. Native PHP 8.2, MySQL, mobile-first responsive design.

## Overview

Just Indore helps users discover local businesses across 8+ categories and send inquiries directly via WhatsApp. Business owners can list their services, manage their profile, and receive leads — all without any framework or third-party API.

## Features

### Public
- **Browse & Search** — Search by keyword, category, or area; filterable results
- **Business Profiles** — Logo, cover, gallery, contact info, map address
- **Inquiry System** — In-app inquiry form + WhatsApp redirect with professional message template
- **Category Filtering** — 8 curated categories with SVG icons
- **SEO Ready** — JSON-LD schemas (WebSite, LocalBusiness), OG/Twitter tags, sitemap.xml, robots.txt, canonical URLs
- **Responsive** — Mobile-first with auto-hiding nav bar

### Auth
- **Role-based** — `customer`, `explorer`, `owner`, `admin`
- **Registration** — Register as explorer (browse & inquire) or owner (list business)
- **Session Management** — Secure PHP sessions, bcrypt passwords

### Owner Dashboard
- Manage your businesses (add, edit, delete with ownership check)
- Upload logo, cover, and gallery images
- View incoming inquiries per listing
- Profile settings

### Admin Panel
- **Dashboard** — Stats overview (total businesses, pending, featured, inquiries, users)
- **Businesses** — Filterable table, approve/reject, feature/unfeature, edit, delete
- **Categories** — Add/edit/delete categories
- **Users** — Manage all users with role badges
- **Inquiries** — View all inquiries across listings
- **Settings** — Site-wide configuration

### Performance & Security
- **CSRF Protection** — Token validation on all POST requests
- **Prepared Statements** — PDO with bound params (no SQL injection)
- **Image Validation** — Server-side MIME + extension check, 5MB max, JPG/PNG/WebP only
- **Caching Headers** — `.htaccess` leverage browser caching, gzip compression
- **Clean URLs** — Apache mod_rewrite routing

## Categories

Doctors, Electricians, Gyms, Lawyers, Plumbers, Restaurants, Salons, Schools

## Tech Stack

| Component | Technology |
|-----------|------------|
| Language | PHP 8.2 (native, no frameworks) |
| Database | MySQL (PDO) |
| Frontend | Tailwind CSS 3 (CDN) |
| Fonts | Plus Jakarta Sans, Inter (Google Fonts) |
| Icons | SVG inline (custom category icons) |
| Images | Local upload (logos/, covers/, gallery/) |
| Server | Apache (`.htaccess` rewrite) |

## Requirements

- PHP 8.0+
- MySQL 5.7+
- Apache with mod_rewrite
- XAMPP / cPanel / LAMP stack

## Installation

### Quick Start (XAMPP)

```bash
# 1. Clone into htdocs
git clone https://github.com/your-username/just-indore.git /path/to/htdocs/draft

# 2. Create database
mysql -u root -e "CREATE DATABASE just_indore CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 3. Import schema
mysql -u root just_indore < /path/to/htdocs/draft/schema.sql

# 4. Configure connection
# Edit config.php:
#   DB_HOST = localhost
#   DB_USER = root
#   DB_PASS = (your password)
#   SITE_URL = http://localhost/draft

# 5. Set upload permissions
chmod -R 777 /path/to/htdocs/draft/uploads/

# 6. Visit http://localhost/draft
```

### Default Admin Login

| Email | Password | Role |
|-------|----------|------|
| admin@justindore.com | admin123 | admin |

> **Important:** Change the default password immediately after first login.

## File Structure

```
draft/
├── .htaccess                    # URL rewrite, security, caching
├── config.php                   # Database & site configuration
├── favicon.svg                  # Brand favicon (white pin on navy)
├── robots.txt                   # SEO crawl rules
├── sitemap.xml                  # Dynamic XML sitemap
├── schema.sql                   # Database schema (documentation)
├── index.php                    # Homepage
├── business.php                 # Business detail + inquiry form
├── category.php                 # Category listing
├── search.php                   # Search with filters
├── login.php                    # Login page
├── register.php                 # Registration page
├── logout.php                   # Logout handler
├── about.php                    # About us
├── privacy.php                  # Privacy policy
├── 404.php                      # Not found page
├── 500.php                      # Server error page
├── includes/
│   ├── db.php                   # PDO connection
│   ├── functions.php            # All helper functions
│   ├── auth.php                 # CSRF & auth system
│   ├── header.php               # Public layout header
│   └── footer.php               # Public layout footer
├── admin/
│   ├── header.php / footer.php  # Admin sidebar layout
│   ├── index.php                # Admin dashboard stats
│   ├── businesses.php           # Manage businesses
│   ├── categories.php           # Manage categories
│   ├── users.php                # Manage users
│   ├── inquiries.php            # View inquiries
│   ├── settings.php             # Site settings
│   ├── edit-business.php        # Edit business form
│   ├── approve.php              # Approve business
│   ├── reject.php               # Reject business
│   └── feature.php              # Toggle featured
├── dashboard/
│   ├── header.php / footer.php  # Dashboard sidebar layout
│   ├── index.php                # Owner dashboard
│   ├── businesses.php           # My businesses
│   ├── add-business.php         # Add new listing
│   ├── edit-business.php        # Edit listing
│   ├── inquiries.php            # My inquiries
│   └── profile.php              # Profile settings
└── uploads/
    ├── logos/                   # Business logos
    ├── covers/                  # Business banners
    └── gallery/                 # Gallery images
```

## Database

6 tables: `users`, `categories`, `businesses`, `business_images`, `inquiries`, `settings`

Key schema details:
- **users** — id, name, email, password (bcrypt), phone, role ENUM(customer,owner,admin,explorer), created_at
- **categories** — id, name, slug, icon, created_at
- **businesses** — id, user_id (FK), category_id (FK), name, slug, description, address, area, phone, email, website, logo, cover, status ENUM(pending,approved,rejected), featured, created_at
- **business_images** — id, business_id (FK), image, created_at
- **inquiries** — id, business_id (FK), name, email, phone, message, created_at
- **settings** — id, key, value

## Design System

| Token | Value |
|-------|-------|
| Primary | `#E85D04` (brand-orange) |
| Secondary | `#1B2B5E` (brand-navy) |
| Font heading | Plus Jakarta Sans |
| Font body | Inter |
| Border radius | `rounded-xl` (12px) |
| Cards | White bg, shadow-sm, hover:shadow-md transition |
| Nav | Glass effect (backdrop-blur), auto-hide on scroll |

## Usage Flow

1. **Visitor** browses categories or searches → views business profiles → sends inquiry
2. **Explorer** registers → browses → sends inquiry → redirected to WhatsApp with pre-filled message
3. **Owner** registers → adds business listing → manages from dashboard → receives inquiries
4. **Admin** approves/rejects listings → manages categories/users → views all inquiries

## Credits

Developed by **Anomalyco** — a full-service digital agency specializing in web development, design, hosting, and SEO solutions.

- **Email:** admin@justindore.com
- **Location:** Indore, Madhya Pradesh, India

## License

Proprietary — All rights reserved.

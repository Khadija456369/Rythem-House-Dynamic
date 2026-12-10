# AURUM - PHP Website Setup Guide
## Luxe Cosmetics & Jewelry

---

## 📁 Project Structure

```
aurum_php/
├── index.php              ← Main Website (Homepage)
├── setup.php              ← First-time setup (DELETE after use)
├── database.sql           ← Database schema + sample data
├── includes/
│   └── db_config.php      ← Database credentials (EDIT THIS)
├── assets/
│   ├── css/style.css      ← All styles
│   ├── js/script.js       ← Cart & page JS
│   └── images/logo1.png   ← Logo
└── admin/
    ├── index.php          ← Admin Login
    ├── dashboard.php      ← Admin Dashboard
    ├── products.php       ← Product List
    ├── add_product.php    ← Add New Product
    ├── edit_product.php   ← Edit Product
    ├── orders.php         ← View & Manage Orders
    ├── messages.php       ← Contact Messages
    ├── logout.php         ← Logout
    └── header.php         ← Sidebar include
```

---

## 🚀 Setup Steps

### Step 1: Database Setup
1. Open **phpMyAdmin** (ya MySQL client)
2. `database.sql` file import karo
3. Yeh automatically `aurum_db` database banayega aur sample products add karega thk hai 

### Step 2: Database Config
`includes/db_config.php` file kholien aur apni details likhein thk h:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');     
define('DB_PASS', '');         
define('DB_NAME', 'aurum_db');
```

### Step 3: Website Access
- **Main Website:** `http://localhost/aurum_php/`
- **Admin Panel:** `http://localhost/aurum_php/admin/`

---

## 🔑 Admin Panel Features

| Feature | Description |
|---------|-------------|
| **Dashboard** | Stats, recent orders, quick actions |
| **Products List** | Sab products dekho, search/filter karo |
| **Add Product** | Naya product add karo (name, price, category, image URL, stock) |
| **Edit Product** | Kisi bhi product ki details update karo |
| **Delete Product** | Product ko soft-delete karo (website se hata do) |
| **Orders** | Sab orders dekho, status update karo |
| **Order Details** | Customer info, order items, total amount |
| **Messages** | Contact form messages dekho, reply karo, delete karo |

---

## 🌐 Website Features

| Feature | Description |
|---------|-------------|
| **Home Page** | Hero carousel, featured categories, our story |
| **Shop** | Products DB se dynamically load hote hain |
| **Filter** | Makeup / Jewelry / All filter |
| **Search** | Product naam se search |
| **Cart** | LocalStorage mein save hota hai |
| **Product Modal** | Click "View Details" to see product info |
| **Checkout** | PHP form → database mein order save |
| **Contact** | PHP form → database mein message save |
| **About** | Signature products dynamically show hote hain |

---

## ⚙️ Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- XAMPP / WAMP / LAMP / any PHP server
- mod_rewrite (optional)


admin ka pass hai 
username : admin
password: admin123
**AURUM** © 2026 — Developed with ❤️

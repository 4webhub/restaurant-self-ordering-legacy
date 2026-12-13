# Legacy Restaurant Self-Ordering System

An early self-service table ordering system built for real restaurant table operations—the foundation that later evolved over year into **Smart Dining OS**.

> **Important:** **Composer** and the **Stripe PHP SDK (`stripe/stripe-php`)** must be installed in the project if you use card checkout (`api.php` / Stripe Checkout), so `vendor/autoload.php` can load the Stripe library[cite: 3].

Free to use, inspect, and adapt for learning or small restaurant setups.

---

## Links & Ecosystem

* **4webHUB:** [https://4webhub.com](https://4webhub.com)
* **TOMIK Restaurant:** [https://tomikrestaurant.com](https://tomikrestaurant.com)
* **Smart Dining OS & Payment Suite:** [https://stripesuite.4webhub.com/](https://stripesuite.4webhub.com/)

---

## What This Early Version Includes

* **Table Self-Ordering UI (`index.html`):** Category navigation, dish cards, live cart with quantity controls, subtotal/tip/total calculation, breakfast & daily-deal checks, and SweetAlert2 dialogs. Dish items are defined in `menuData` (JavaScript) inside `index.html`[cite: 3].
* **Order & Payment Flow (`api.php`):** Handles pending table orders (`place_order`), table order lookups, tip selection, cash vs. card checkout routing, and Stripe Checkout integration.
* **Kitchen / Bar Admin View (`admin.php` & `admin_login.php`):** Order status updates (`pending`, `paid`, `processed`, `cancelled`) and database overview.
* **Database Schema (`ordering_db.sql`):** Tables for `admins`, `categories`, `menu`, `orders`, `order_items`, and `products` (which also stores dish records alongside the JavaScript menu in `index.html`)[cite: 2, 3].

---

## Requirements & Setup Notes

* **PHP & Database:** PHP 8.2+ (PDO MySQL) and MariaDB/MySQL[cite: 2].
* **Composer & Stripe PHP SDK (Required for Stripe Checkout):** Install [Composer](https://getcomposer.org/) and `stripe/stripe-php` in the project directory:
  ```bash
  composer require stripe/stripe-php

## License

Free to use—add an `MIT` `LICENSE` file in the repository root if you want standard permissive open-source terms.

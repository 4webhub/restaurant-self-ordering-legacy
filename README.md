# Legacy Restaurant Self-Ordering System

An early self-service table ordering system built for real restaurant table operations—the foundation that later evolved over year into **Smart Dining OS**.

Free to use, inspect, and adapt for learning or small restaurant setups.

---

## Links & Ecosystem

* **4webHUB:** [https://4webhub.com](https://4webhub.com)
* **TOMIK Restaurant:** [https://tomikrestaurant.com](https://tomikrestaurant.com)
* **Smart Dining OS & Payment Suite:** [https://stripesuite.4webhub.com/](https://stripesuite.4webhub.com/)

---

## What This Early Version Includes

* **Table Self-Ordering UI (`index.html`):** Category navigation, dish cards, live cart with quantity controls, subtotal/tip/total calculation, breakfast & daily-deal checks, and SweetAlert2 dialogs.
* **Order & Payment Flow (`api.php`):** Handles pending table orders (`place_order`), table order lookups, tip selection, cash vs. card checkout routing, and Stripe Checkout integration.
* **Kitchen / Bar Admin View (`admin.php` & `admin_login.php`):** Order status updates (`pending`, `paid`, `processed`, `cancelled`) and database overview.
* **Database Schema (`ordering_db.sql`):** Tables for `admins`, `categories`, `menu`, `orders`, `order_items`, and `products`.

---

## Setup Notes

1. Copy the project files into your PHP web server root (for example XAMPP/LAMPP on `localhost` or a Linux web server).
2. Create a MariaDB/MySQL database and import `ordering_db.sql`.
3. Configure your database connection (and Stripe keys if testing card checkout) in `config.php`.
4. Note that this is an **early legacy build**—for multi-language workflows, QR digital waiter, WhatsApp takeaway, digital wallets, HACCP modules, and full payment/invoice tooling, see **Smart Dining OS** and **Stripe Payment Suite**.

---

## License

Free to use—add an `MIT` `LICENSE` file in the repository root if you want standard permissive open-source terms.

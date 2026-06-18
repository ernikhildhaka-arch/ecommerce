# Abhinandan — Premium E-Commerce Platform

Abhinandan is a modern, high-fidelity Laravel-based e-commerce platform designed for selling premium teas, organic spices, and cold-pressed seed oils. The application features a stunning customer-facing catalog, an interactive shopping cart, a secure checkout process with Razorpay integration, a complete customer dashboard, an internal Support Ticket messaging system, and a comprehensive Admin Panel with sales analytics.

---

## 🌟 Key Features

### 🛒 Frontend Shopping Experience
*   **Dynamic Catalog:** Browse featured items and filter by category or subcategory.
*   **Product Detail View:** Detailed product info, SKU, stock status, weight, and description.
*   **AJAX Wishlist System:** Customers can toggle items to their wishlist with instant responsive visual feedback using Tabler Icons (`ti-heart` and `ti-heart-filled`).
*   **Shopping Cart:** Real-time item additions, quantity updates, and dynamic price calculations.
*   **Secure Checkout:** Integrates checkout forms, validations, coupon applications, and Razorpay payment processing.
*   **General Inquiry Form:** Interactive Contact Us form storing user queries directly in the database.

### 👤 Customer Portal
*   **Dashboard Overview:** Track orders, view active notifications, and manage profile configurations.
*   **Address Book:** Manage multiple shipping and billing addresses (CRUD).
*   **Order History:** View past orders, payment statuses, and shipment updates.
*   **Support Ticket Center:** Open support tickets, track status, view admin replies, and submit conversational responses.
*   **Account Settings:** Change password or request secure account deletion.

### 🛡️ Admin Dashboard
*   **Visual Analytics:** Interactive dashboard metrics showing total sales, order status counts, and sales trends visualized using **Chart.js**.
*   **Catalog Control:** Complete CRUD management for Categories, Subcategories, Brands, and Products (with file uploads, slug auto-generation, and status toggles).
*   **Coupon & Banners:** Create/delete promotional coupon discounts and promotional homepage banners.
*   **Order Management:** Track customer purchases, view billing details, and update shipping/delivery states.
*   **Customer Directory:** Monitor customer registers, review shopping statistics, and manage profiles.
*   **Support Tickets Console:** Reply to customer queries, update ticket status, and automatically trigger mail notifications utilizing Laravel Mailables.

---

## 💻 Tech Stack

*   **Backend:** Laravel Framework (PHP 8.2+)
*   **Database:** MySQL
*   **Frontend Template Engine:** Blade
*   **Styling & Icons:** Vanilla CSS (Custom Brand Guidelines: Forest Green `#1e4d2b` & Warm Gold `#d4af37`), Tabler Icons Font
*   **JavaScript:** Vanilla ES6 Javascript (featuring capturing-phase event delegation and custom confirmation overlays)
*   **Charting:** Chart.js
*   **Payment Gateway:** Razorpay API Integration

---

## 📂 Core Project Directory Structure

```text
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/             # Admin CRUD and Support Controllers
│   │   │   └── Frontend/          # Customer Portal and Shop Controllers
│   │   └── Middleware/            # Authentication & Role enforcement (Admin/Customer)
│   ├── Mail/                      # TicketReplyMail.php notification class
│   └── Models/                    # Cleaned, lightweight Eloquent database models
├── config/                        # Standard Laravel Configuration files
├── database/
│   ├── migrations/                # Database table schemas
│   └── seeders/                   # Seeding default settings, users, and categories
├── public/
│   └── admin/
│       ├── css/style.css          # Admin panel style sheet
│       └── js/app.js              # Admin interactive behaviors (delete confirmation modal, toast system)
├── resources/
│   ├── css/                       # Frontend layouts and styles
│   └── views/
│       ├── admin/                 # Admin blades (Products, Brands, Orders, Support etc.)
│       ├── emails/                # Email notification layouts
│       ├── frontend/              # Shop blades (Home, Cart, Checkout, Customer Dashboard)
│       └── auth/                  # User login, registration, and password recovery
├── routes/
│   ├── auth.php                   # Authentication routes
│   └── web.php                    # Core web routes (Public, Customer Group, Admin Group)
└── tests/                         # Automated feature and unit tests
```

---

## 🗄️ Database Architecture

Below are the main database tables and key Eloquent relationships:

```mermaid
erDiagram
    USERS ||--o{ ORDERS : places
    USERS ||--o{ ADDRESSES : owns
    USERS ||--o{ SUPPORT_TICKETS : creates
    
    ORDERS ||--|{ ORDER_ITEMS : contains
    PRODUCTS ||--o{ ORDER_ITEMS : ordered-in
    
    CATEGORIES ||--o{ SUB_CATEGORIES : contains
    CATEGORIES ||--o{ PRODUCTS : categorizes
    SUB_CATEGORIES ||--o{ PRODUCTS : subcategorizes
    BRANDS ||--o{ PRODUCTS : manufactures
    
    SUPPORT_TICKETS ||--o{ TICKET_REPLIES : receives
```

*   **Users:** Stores account credentials and profile details. Admin accounts are marked via the `role = 'admin'` column.
*   **Brands:** Contains brand name, slug, description, and logo `image` path.
*   **Products:** Contains pricing details, SKU, stock count, weight, categories/subcategories/brand relations, and status toggles.
*   **Orders & OrderItems:** Captures transactions, prices, shipping address details, and status updates.
*   **SupportTickets & TicketReplies:** Supports the conversational ticket system. A ticket belongs to a user and has many replies (sender types: `'admin'` or `'customer'`).
*   **ContactMessages:** Captures guest queries from the Contact page.
*   **Coupons:** Manages discount rates, coupon codes, and validation conditions.

---

## 🚀 Installation & Local Setup

Follow these steps to run the project locally on your system:

### Prerequisites
*   PHP 8.2 or higher
*   Composer
*   Node.js & NPM
*   MySQL or MariaDB

### Steps

1.  **Clone the Repository:**
    ```bash
    git clone https://github.com/your-username/abhinandan-ecommerce.git
    cd abhinandan-ecommerce
    ```

2.  **Install PHP Dependencies:**
    ```bash
    composer install
    ```

3.  **Install & Build Frontend Assets:**
    ```bash
    npm install
    npm run build
    ```

4.  **Configure Environment Variables:**
    Copy the example file and modify your database, mail, and payment gateway configuration inside `.env`:
    ```bash
    cp .env.example .env
    ```

5.  **Generate Application Encryption Key:**
    ```bash
    php artisan key:generate
    ```

6.  **Create Database & Run Migrations:**
    Create a database named `abhinandan` in MySQL, then execute:
    ```bash
    php artisan migrate --seed
    ```

7.  **Link Storage for Uploads:**
    Create a symlink from `public/storage` to `storage/app/public` so product/brand images can render correctly:
    ```bash
    php artisan storage:link
    ```

8.  **Run Dev Server:**
    ```bash
    php artisan serve
    ```
    Open `http://localhost:8000` in your web browser.

---

## 🧪 Running Automated Tests

A comprehensive test suite is included in the project to verify models, controllers, checkout flows, and permission boundaries:

To run all automated feature and unit tests, use:
```bash
php artisan test
```

---

## 🛡️ Key Security Measures

1.  **Role Protection:** Admin panels and customer portals are strictly segregated via custom Laravel middlewares (`admin` and `customer`), preventing unauthorized route-access.
2.  **CSRF Protections:** Forms in the application utilize Laravel `@csrf` tokens.
3.  **Delete Confirmation Safety:** Admin deletions (e.g. products, customers, coupons) intercept form submissions during the capturing phase, prompting the user with a custom modal. Programmatic submission is safely triggered only after explicit user confirmation, preventing accidental data purge.
4.  **Form Input Validation:** All input forms are heavily validated on the server side using Laravel request validation rules.

---

## 📄 License
This project is open-source software licensed under the [MIT License](https://opensource.org/licenses/MIT).

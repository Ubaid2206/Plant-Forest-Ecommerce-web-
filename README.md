# 🌿 Plant Forest

**Plant Forest** is a full-featured e-commerce web application built with **Laravel 10** for buying and selling plants and plant accessories online. It includes a customer-facing storefront, user authentication, cart & wishlist functionality, checkout with order management, and a complete admin dashboard.

---

## 🚀 Features

### 👤 Customer Side
- Browse plants and accessories by category
- Search for plants in real time (AJAX-powered)
- Add items to **Cart** (session-based) and manage quantities
- **Wishlist** functionality to save favourite plants
- **Checkout** with full address and order details form
- Submit **Contact Us** messages and **Feedback**
- Leave **Reviews** on products
- User registration, login, and profile management

### 🛠️ Admin Dashboard
- Protected by `isadmin` middleware
- **CRUD** operations for Plants, Accessories, and Categories
- View and delete Contact messages and Feedback submissions
- View and manage all product Reviews
- Order status management (Pending → Processing → Delivered)
- Live search inside the admin panel (AJAX)

---

## 🧰 Tech Stack

| Layer | Technology |
|---|---|
| Framework | Laravel 10 |
| Language | PHP 8.1+ |
| Frontend | Blade Templates, Bootstrap |
| Authentication | Laravel UI (Auth Scaffolding) |
| Alerts | SweetAlert2 via `realrashid/sweet-alert` |
| Database | MySQL |
| Session | Laravel Session (for Cart & Wishlist) |

---

## 📁 Project Structure

```
Plant-Forest/
├── app/
│   ├── Http/
│   │   ├── Controllers/        # All feature controllers
│   │   └── Middleware/         # isadmin middleware
│   ├── Models/                 # Eloquent models (Plants, Accessory, order, etc.)
│   └── Providers/
├── database/
│   └── migrations/             # All DB table migrations
├── resources/
│   └── views/                  # Blade templates (storefront + dashboard)
├── routes/
│   └── web.php                 # All web routes
└── public/
    └── upload/                 # Uploaded product images
```

---

## ⚙️ Installation & Setup

### Prerequisites
- PHP >= 8.1
- Composer
- MySQL
- Node.js & npm (for frontend assets)

### Steps

1. **Clone the repository**
   ```bash
   git clone https://github.com/your-username/plant-forest.git
   cd plant-forest
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Copy and configure the environment file**
   ```bash
   cp .env.example .env
   ```
   Then open `.env` and set your database credentials:
   ```env
   DB_DATABASE=plant_forest
   DB_USERNAME=your_db_user
   DB_PASSWORD=your_db_password
   ```

4. **Generate the application key**
   ```bash
   php artisan key:generate
   ```

5. **Run database migrations**
   ```bash
   php artisan migrate
   ```

6. **Create the storage symlink** (for uploaded images)
   ```bash
   php artisan storage:link
   ```

7. **Install frontend dependencies and compile assets**
   ```bash
   npm install && npm run dev
   ```

8. **Start the development server**
   ```bash
   php artisan serve
   ```

   The app will be available at `http://127.0.0.1:8000`

---

## 🔐 Admin Access

To access the admin dashboard, the logged-in user must pass the `isadmin` middleware check. You can manually set the admin flag in the database or seed an admin user.

Admin routes are protected under `/Dashboard` and its sub-routes.

---

## 🗄️ Database Tables

| Table | Description |
|---|---|
| `users` | Registered users |
| `plants` | Plant products |
| `accessories` | Accessory products |
| `categories` | Product categories |
| `orders` | Customer orders |
| `wishlists` | Saved wishlist items |
| `reviews` | Product reviews |
| `feedback` | User feedback submissions |
| `contacts` | Contact form messages |
| `checkouts` | Checkout/address records |

---

## 📦 Key Packages

- [`laravel/ui`](https://github.com/laravel/ui) — Auth scaffolding
- [`realrashid/sweet-alert`](https://github.com/realrashid/sweet-alert) — Beautiful alert messages
- [`guzzlehttp/guzzle`](https://github.com/guzzle/guzzle) — HTTP client

---

## 📄 License

This project is open-source and available under the [MIT License](LICENSE).

---

## 🙌 Contributing

Pull requests are welcome! For major changes, please open an issue first to discuss what you would like to change.

# 📦 ProductVault — Laravel CRUD Application

A fully functional **Product Management CRUD** application built with **Laravel** and a premium **dark glassmorphism UI**.

## ✨ Features

- 🟢 **Create** — Add products with validated form inputs
- 🔵 **Read** — View all products in a sleek data table
- 🟡 **Update** — Edit product details with pre-filled forms
- 🔴 **Delete** — Remove products with confirmation popup
- 🔍 **Search** — Filter products by name in real-time
- 📄 **Pagination** — Paginated product listing
- ✅ **Validation** — Server-side validation with inline error messages
- 💬 **Flash Messages** — Success notifications for all operations

## 🛠️ Tech Stack

| Technology | Usage |
|---|---|
| Laravel (latest) | Backend Framework |
| Eloquent ORM | Database Queries |
| Blade Templates | Server-side Views |
| Bootstrap 5 | Responsive Grid |
| Custom CSS | Dark Glassmorphism Theme |
| SQLite | Database |

## 📁 Project Structure

```
app/
├── Http/Controllers/ProductController.php   ← CRUD logic
└── Models/Product.php                       ← Eloquent model

database/migrations/
└── create_products_table.php                ← Schema definition

resources/views/products/
├── index.blade.php                          ← Product list + search
├── create.blade.php                         ← Add product form
└── edit.blade.php                           ← Edit product form

routes/
└── web.php                                  ← Resource routing
```

## 🚀 Getting Started

```bash
# 1. Clone the repository
git clone https://github.com/YOUR_USERNAME/product-crud.git
cd product-crud

# 2. Install dependencies
composer install

# 3. Copy environment file
cp .env.example .env

# 4. Generate app key
php artisan key:generate

# 5. Run migrations
php artisan migrate

# 6. Start the server
php artisan serve
```

Open **http://localhost:8000** in your browser.

## 📸 Screenshots

| Product List | Add Product | Edit Product |
|---|---|---|
| Dark themed table with search | Glassmorphism form | Amber accent edit form |

## 📝 License

Open source for academic purposes (ALA-2 Assignment).

# Coffee Shop API (`cafe-api`)

A RESTful API built with **Laravel** and **PostgreSQL** for managing coffee shop categories, menu items, and orders.

## Tech Stack
- PHP & Laravel
- PostgreSQL
- Postman (API testing)

## Installation & Setup

1. **Copy the environment file**
   ```bash
   cp .env.example .env
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Generate application key**
   ```bash
   php artisan key:generate
   ```

4. **Configure PostgreSQL in `.env`**
   Update your database credentials in `.env` (for example, database `coffee_shop`):
   ```env
   DB_CONNECTION=pgsql
   DB_HOST=127.0.0.1
   DB_PORT=5432
   DB_DATABASE=coffee_shop
   DB_USERNAME=postgres
   DB_PASSWORD=your_password
   ```

5. **Run migrations and seed sample data**
   ```bash
   php artisan migrate --seed
   ```

6. **Start the development server**
   ```bash
   php artisan serve
   ```
   The API will be available at `http://127.0.0.1:8000`.

## API Endpoints Overview
- `GET /api/categories` — List all categories
- `GET /api/menu-items` — List all menu items
- `GET /api/menu-items/{id}` — Get a single menu item
- `POST /api/menu-items` — Create a new menu item
- `PUT /api/menu-items/{id}` — Update a menu item
- `DELETE /api/menu-items/{id}` — Delete a menu item
- `POST /api/orders` — Create a new order
- `PUT /api/orders/{id}/status` — Update order status
- `GET /api/orders` — List all orders
---

## Brew Café mobile app API

Base URL `/api`. Auth is Laravel Sanctum: send `Authorization: Bearer <token>` (JSON requests, `Accept: application/json`).

After pulling these changes run `php artisan migrate:fresh --seed` (the `orders` table is rebuilt as `orders` + `order_items`, so old orders are dropped).
Seeded logins (password `password`): `maya.lin@brewcafe.co` (customer), `admin@brewcafe.co` (admin).

| Screen | Method & path | Notes |
|---|---|---|
| Auth | `POST /register`, `POST /login`, `POST /logout` | register needs `name,email,password,password_confirmation`; returns `{user, token}` |
| Menu | `GET /categories` | tabs (the "All" tab is client-side) |
| Menu | `GET /menu-items?category=Coffee&search=latte&popular=1` | `category` = id or name; `popular=1` = "Popular today" (only Caramel Oat Latte is seeded as popular, as in the design) |
| Product detail | `GET /menu-items/{id}` | includes `sizes[{name,price}]`, `milk_options[]`, `rating`, `is_favorite` |
| Product detail | `POST /menu-items/{id}/favorite` | heart toggle → `{is_favorite}` |
| Product detail / Menu "Add" | `POST /cart` | `{menu_item_id, size?, milk?, quantity?}`; same item+size+milk increments quantity |
| Your Order | `GET /cart` | `{items, items_count, subtotal, delivery_fee, total}` (items_count = header badge) |
| Your Order | `PUT /cart/{id}` `{quantity}` · `DELETE /cart/{id}` · `DELETE /cart` | `+`/`-` (quantity 0 removes) · trash · clear |
| Order info | `POST /orders` | `{fulfillment_type: delivery\|pickup, customer_name, phone, address (delivery only), notes?}`; checks out the cart, pickup = no delivery fee ($2.00 for delivery), payment = cash on delivery |
| Profile | `GET /me`, `PUT /me` | name, email, phone, address, favourites, orders_count |
| Profile → My Orders | `GET /orders`, `GET /orders/{id}`, `POST /orders/{id}/cancel` | cancel only while `pending` |
| Profile → Favorites | `GET /favorites` | |
| Admin | `POST/PUT/DELETE /categories`, `POST/PUT/DELETE /menu-items`, `PUT /orders/{id}/status`, `GET /orders?all=1` | `is_admin` users only; status: pending, preparing, ready, completed, cancelled |

Tests: `php artisan test`.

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
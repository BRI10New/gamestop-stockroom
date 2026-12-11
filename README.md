 GameStop Stockroom Management System

A Laravel-based inventory and trade-in management application inspired by GameStop.

 Project Overview:

GameStop sells new and pre-owned video games, consoles, accessories, and collectibles. Managing product quantities and tracking customer trade-ins are important parts of keeping inventory organized.

This project is a portfolio prototype designed to demonstrate how a simple stockroom management system could help organize products, monitor stock levels, and record trade-in transactions.

Features:

- **Dashboard:** View inventory statistics and recent trade-in activity.
- **Product Management:** Add, view, edit, and delete products.
- **Inventory Tracking:** Track product quantities and minimum stock levels.
- **Low-Stock Indicators:** Identify products that need restocking.
- **Trade-In Management:** Record customer trade-ins and update product quantities.
- **Database Relationships:** Connect trade-in records to their associated products.

Technologies Used:

- PHP 8.6
- Laravel 13
- MySQL
- Blade Templates
- HTML and CSS

Installation and Setup

Requirements

- PHP 8.6 or compatible version meeting Laravel's requirements
- Composer
- MySQL
- Git

1. Clone the repository

```bash
git clone https://github.com/BRI10New/gamestop-stockroom
cd gamestop-stockroom
```

2. Install dependencies

```bash
composer install
```

3. Configure the environment

Copy `.env.example` and rename the copy to `.env`.

Update the database settings in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gamestop_project
DB_USERNAME=root
DB_PASSWORD=your_password
```

Replace `your_password` with your local MySQL password.

4. Generate the application key

```bash
php artisan key:generate
```

5. Create the database

Create a MySQL database named `gamestop_project`.

6. Run migrations and sample data

```bash
php artisan migrate --seed
```

7. Start the application

```bash
php artisan serve
```

Open the local address shown in your terminal, usually:

`http://127.0.0.1:8000`

Project Purpose:

This project was developed as a college portfolio project to demonstrate practical programming skills, including Laravel development, database design, CRUD operations, relationships between database tables, and inventory management.

**Note:** This is an independent educational prototype and is not an official GameStop application.
# 📦 Smart Inventory Replenishment System

A Laravel-based inventory management system designed to help businesses monitor stock levels, manage inventory transactions, and automatically generate replenishment recommendations based on minimum stock thresholds.

---

## 📖 About Project

The Smart Inventory Replenishment System is a web-based application developed using Laravel. It provides an efficient way to manage inventory by recording stock movements, organizing products, suppliers, and categories, while helping users identify items that need to be reordered.

This project was developed as a personal portfolio project to demonstrate backend development skills, database design, and Laravel best practices.

---

## ✨ Features

### Authentication
- Login
- Register
- Profile Management

### Dashboard
- Inventory Summary
- Low Stock Products
- Pending Replenishment
- Inventory Value
- Charts & Statistics

### Product Management
- CRUD Products
- Product Categories
- Supplier Assignment

### Category Management
- CRUD Categories

### Supplier Management
- CRUD Suppliers

### Inventory Transactions
- Stock In
- Stock Out

### Smart Replenishment
- Detect Low Stock
- Generate Recommended Reorder Quantity
- Replenishment Status Tracking

### Reports
- Inventory Report
- Stock Movement Report
- Product Summary

---

## 🛠 Tech Stack

| Technology | Version |
|------------|----------|
| Laravel | 12 |
| PHP | 8.4 |
| MySQL | 8.x |
| Bootstrap | 5 |
| Blade | Laravel Template Engine |
| Chart.js | Latest |
| Git | Version Control |
| GitHub | Repository |

---

## 🗄 Database Design

Database consists of:

- Users
- Categories
- Suppliers
- Products
- Stock In
- Stock Out
- Replenishment Logs

---

## 📐 ERD

> ERD will be added here after implementation.

```
docs/erd.png
```

---

## 🎨 Wireframes

> Wireframes created using Figma.

```
docs/wireframe/
```

Dashboard

Products

Categories

Suppliers

Stock In

Stock Out

Replenishment

Reports

Profile

---

## 📂 Project Structure

```
app/
bootstrap/
config/
database/
docs/
public/
resources/
routes/
storage/
```

---

## 🚀 Installation

Clone Repository

```bash
git clone https://github.com/YOUR_USERNAME/smart-inventory-replenishment.git
```

Go to project

```bash
cd smart-inventory-replenishment
```

Install Composer

```bash
composer install
```

Install NPM

```bash
npm install
```

Copy Environment

```bash
cp .env.example .env
```

Generate Key

```bash
php artisan key:generate
```

Run Migration

```bash
php artisan migrate
```

Start Server

```bash
php artisan serve
```

Compile Assets

```bash
npm run dev
```


---

## 🎯 Future Improvements

- Barcode Scanner
- Purchase Order Module
- Email Notification
- Export PDF & Excel
- Forecast-based Replenishment
- Multi Warehouse Support

---


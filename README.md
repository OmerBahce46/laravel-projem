# 🎓 UNIVERSITY GRADUATION PROJECT

### 👤 Student Information
* **Name & Surname:** Ömer Bahçe
* **Student ID:** 20222022417
* **Department:** Software Engineering
* **Instructor:** Dr. Yüksel Çelik

---

# 🎮 DIGITAL GAME STORE PLATFORM

A modern, secure, and professional E-Commerce platform built with **Laravel 12** and **Tailwind CSS**, tailored specifically for selling digital game codes and wallet vouchers.

## 🛠️ Tech Stack & Architecture
* **Backend Framework:** Laravel 12.x (PHP 8.2+)
* **Frontend Framework:** Tailwind CSS 4.0 (Via CDN)
* **Database Engine:** Relational Database Architecture (SQLite / SQL Server)
* **Authentication:** Fully secured Laravel Session-Based Auth

## 🌟 Key Features
* **Client Dashboard:** Users can securely track their profile details and view their purchased dynamic digital game keys (`XXXX-XXXX-XXXX`).
* **Advanced Cart System:** Seamless session-based shopping cart handling product logic, quantities, and price accumulation.
* **Database Stock Management:** Automatic inventory deduction via backend logic preventing stock drops below zero.
* **Admin Guard Protection:** Secure structural checkpoints (`admin@test.com`) guarding critical routes against unauthorized requests.
* **Full English Localization:** Clean, enterprise-grade English naming conventions across all models, views, controllers, and notifications.

## 🚀 Installation & Local Setup
To run this project locally on your machine, follow these step-by-step instructions:

1. Clone the Repository:
git clone [Your-GitHub-Repository-Link]
cd LaravelProject

2. Install Dependencies:
composer install

3. Environment Setup:
 * Copy the .env.example file and rename it to .env
 * Generate the application secure key:
php artisan key:generate

4. Database Migration & Seeding:
 * Run the fresh migration with seeders to load all the sample categories and products equipped with valid image URLs:
php artisan migrate:fresh --seed

5. Launch the Local Server:
php artisan serve

 * Open your browser and navigate to: [http://127.0.0.1:8000](http://127.0.0.1:8000)

---
This project is submitted as an academic software engineering assignment.
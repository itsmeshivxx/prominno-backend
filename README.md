📦 Prominno Backend Assignment

Laravel + MySQL backend application with Admin & Seller roles, token-based authentication, product & brand management, PDF generation, and secure APIs.

🛠 Tech Stack

Framework: Laravel 12+

Database: MySQL

Authentication: Laravel Sanctum (API Tokens)

PDF: barryvdh/laravel-dompdf

UI (Admin Panel): Blade + Bootstrap

API Format: JSON (REST)

🔐 Authentication & Roles

The system supports two roles:

Admin

Seller

Authentication is handled using Laravel Sanctum and returns an access token with role on login.

✅ Features Implemented (As Per Task)
👨‍💼 Admin Side APIs

Admin Login API

Returns access token + role

Create Seller API

Fields: Name, Email, Mobile, Country, State, Skills, Password

Validation & exception handling included

List Sellers API

Paginated seller listing

🧑‍💻 Seller Side APIs

Seller Login API

Uses credentials created by Admin

Returns access token + role

Add Product API

Authenticated seller only

Supports multiple brands per product

Brand fields:

Brand Name

Brand Detail

Brand Image

Price

Product Listing API

Seller-specific product listing

Pagination supported

Delete Product API

Ownership check enforced (seller can delete only their products)

📄 PDF Feature

View Product PDF

Displays:

Product Name

Product Description

Brand Name

Brand Image

Brand Price

Total Price calculated automatically

🛡 Security & Quality

Role-based access control (Admin / Seller)

Ownership checks for seller actions

Proper HTTP status codes

Global API exception handling

Clean JSON response format

📂 Project Setup (Local)
1️⃣ Clone Repository
git clone https://github.com/itsmeshivxx/prominno-backend.git
cd prominno-backend

2️⃣ Install Dependencies
composer install

3️⃣ Environment Setup
cp .env.example .env
php artisan key:generate


Update .env with your database credentials.

4️⃣ Run Migrations
php artisan migrate

5️⃣ Storage Link (For Images)
php artisan storage:link

6️⃣ Run Server
php artisan serve


Server will run at:

http://127.0.0.1:8000

🔑 API Authentication (Sanctum)

Login APIs return Bearer Token

Pass token in headers:

Authorization: Bearer YOUR_ACCESS_TOKEN
Accept: application/json

🧪 Testing APIs

APIs tested using:

Browser

curl

Laravel Tinker

No starter kits or Postman used

📁 Folder Structure (Important)
app/
 ├── Http/
 │   ├── Controllers/
 │   │   ├── Admin/
 │   │   ├── Seller/
 │   │   └── Api/
 │   ├── Middleware/
 ├── Models/
routes/
 ├── web.php
 └── api.php
resources/
 ├── views/
database/

🧠 Notes

.env, vendor/, and node_modules/ are excluded using .gitignore

Code follows Laravel best practices

Clear separation between Admin Panel and API logic

👤 Author

Shivam Yadav
Backend Developer (PHP / Laravel)

<div align="center">

# 🏨 StayEase API

### RESTful Backend for StayEase Hotel Booking System

Built with **Laravel 12**, **PHP 8.2**, **MySQL**, and **Laravel Sanctum**

<br>

<img src="https://img.shields.io/badge/Laravel-12-FF2D20?style=for-the-badge&logo=laravel&logoColor=white">
<img src="https://img.shields.io/badge/PHP-8.2-777BB4?style=for-the-badge&logo=php&logoColor=white">
<img src="https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white">
<img src="https://img.shields.io/badge/Laravel_Sanctum-red?style=for-the-badge">

<br>

<img src="https://img.shields.io/github/license/raply075/stayease-api?style=flat-square">
<img src="https://img.shields.io/github/stars/raply075/stayease-api?style=flat-square">
<img src="https://img.shields.io/github/forks/raply075/stayease-api?style=flat-square">

</div>

---

# 📖 About

StayEase API is the backend service for the StayEase Hotel Booking application.

It provides secure RESTful APIs for authentication, hotel management, booking, reviews, favorites, user profiles, and administrator features. The API is built using Laravel 12 following REST architecture and uses Laravel Sanctum for authentication.

---

# 🚀 Features

## 🔐 Authentication

- User Login
- User Register
- Logout
- Laravel Sanctum Authentication
- Role Based Access Control

---

## 🏨 Hotel Management

- Get Hotel List
- Hotel Detail
- Create Hotel
- Update Hotel
- Delete Hotel
- Upload Hotel Image

---

## 📅 Booking

- Create Booking
- Booking History
- Booking Detail
- Booking Status

---

## ⭐ Review

- Create Review
- Review List
- Average Rating

---

## ❤️ Favorite

- Add Favorite
- Remove Favorite
- Favorite List

---

## 👤 User

- User Profile
- Update Profile
- Change Password
- Delete Account

---

## 👨‍💼 Admin

- Dashboard Statistics
- Hotel CRUD
- Manage Users
- Manage Bookings

---

# 🛠 Tech Stack

| Category | Technology |
|-----------|------------|
| Framework | Laravel 12 |
| Language | PHP 8.2 |
| Database | MySQL |
| Authentication | Laravel Sanctum |
| ORM | Eloquent ORM |
| API | RESTful API |
| Dependency Manager | Composer |

---

# 📂 Project Structure

```text
app
│
├── Http
│   ├── Controllers
│   ├── Middleware
│   └── Requests
│
├── Models
│
bootstrap
config
database
│
├── factories
├── migrations
└── seeders
│
public
resources
routes
storage
tests
```

---

# 📌 API Endpoints

## Authentication

| Method | Endpoint |
|----------|-----------|
| POST | /api/register |
| POST | /api/login |
| POST | /api/logout |

---

## Hotels

| Method | Endpoint |
|----------|-----------|
| GET | /api/hotels |
| GET | /api/hotels/{id} |
| POST | /api/hotels |
| PUT | /api/hotels/{id} |
| DELETE | /api/hotels/{id} |

---

## Booking

| Method | Endpoint |
|----------|-----------|
| GET | /api/bookings |
| POST | /api/bookings |
| GET | /api/bookings/{id} |

---

## Favorite

| Method | Endpoint |
|----------|-----------|
| GET | /api/favorites |
| POST | /api/favorites |
| DELETE | /api/favorites/{id} |

---

## Review

| Method | Endpoint |
|----------|-----------|
| GET | /api/reviews |
| POST | /api/reviews |

---

## Profile

| Method | Endpoint |
|----------|-----------|
| GET | /api/profile |
| PUT | /api/profile |
| PUT | /api/change-password |
| DELETE | /api/delete-account |

---

# ⚙️ Installation

### Clone Repository

```bash
git clone https://github.com/raply075/stayease-api.git
```

---

### Enter Project

```bash
cd stayease-api
```

---

### Install Dependency

```bash
composer install
```

---

### Copy Environment

```bash
cp .env.example .env
```

---

### Generate Key

```bash
php artisan key:generate
```

---

### Configure Database

Edit your `.env`

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=stayease
DB_USERNAME=root
DB_PASSWORD=
```

---

### Run Migration

```bash
php artisan migrate
```

---

### Storage Link

```bash
php artisan storage:link
```

---

### Start Server

```bash
php artisan serve
```

---

# 📦 Packages

- Laravel Sanctum
- Laravel Breeze
- Laravel Eloquent ORM
- Faker PHP

---

# 🔒 Authentication

This project uses **Laravel Sanctum** for secure API authentication.

Every protected endpoint requires:

```
Authorization: Bearer YOUR_TOKEN
```

---

# 🌐 Frontend Repository

👉 https://github.com/raply075/stayease-frontend

---

# 🔮 Future Improvements

- Email Verification
- Forgot Password
- Payment Gateway
- QR Booking
- Notification API
- Hotel Recommendation
- Multi Image Upload
- API Documentation (Swagger)
- Unit Testing
- Docker Support

---

# 👨‍💻 Author

**Raply Fediansyah**

Undergraduate Student

Faculty of Computer Science

Universitas Duta Bangsa Surakarta

GitHub

https://github.com/raply075

---

<div align="center">

### ⭐ If you like this project, please give it a Star ⭐

Made with ❤️ using Laravel

</div>

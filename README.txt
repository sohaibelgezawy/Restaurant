# 🍽️ TASTY RECIPES
### Discover • Cook • Enjoy

<p align="center">
  A modern and responsive recipe management website built with PHP, MySQL, Bootstrap, HTML, and CSS.
</p>

---

## 🌟 About The Project

**TASTY RECIPES** is a dynamic food and recipe website designed to help users discover delicious recipes, explore different food categories, and view detailed cooking instructions.

The project also includes a powerful Admin Dashboard that allows administrators to manage recipes and categories through an easy-to-use interface.

## ✨ Features

### 👨‍🍳 Public Website
- Modern and responsive homepage.
- Browse recipes by category.
- View detailed recipe information.
- Display ingredients and cooking instructions.
- Responsive design for different screen sizes.

### 🔐 Admin Dashboard
- Secure admin login and logout.
- Admin dashboard.
- Add, edit, and delete recipes.
- Add and delete categories.
- Session-based authentication.
- Secure password hashing and verification.

### 🛡️ Security
- PDO prepared statements.
- Password hashing using `password_hash()`.
- Password verification using `password_verify()`.
- Session regeneration after login.
- Database operations using PDO.

## 🛠️ Technologies Used

| Technology | Purpose |
|---|---|
| HTML5 | Website Structure |
| CSS3 | Styling |
| Bootstrap | Responsive Design |
| PHP | Backend Development |
| MySQL | Database Management |
| PDO | Secure Database Operations |
| JavaScript | Interactive Elements |

## 📸 Project Screenshots

Add your project screenshots here:

### 🏠 Homepage
`![Homepage](screenshots/homepage.png)`

### 🍕 Recipes Page
`![Recipes](screenshots/recipes.png)`

### 🔑 Admin Login
`![Admin Login](screenshots/admin-login.png)`

### 📊 Admin Dashboard
`![Admin Dashboard](screenshots/dashboard.png)`

## ⚙️ Installation & Setup

Follow these steps to run the project locally.

### 1. Requirements
- XAMPP
- PHP
- MySQL
- Web Browser

### 2. Clone the Repository

```bash
git clone YOUR_GITHUB_REPOSITORY_URL
```

### 3. Move Project Files

Move the project folder into:

```text
C:\xampp\htdocs\
```

### 4. Import Database

1. Start Apache and MySQL from XAMPP.
2. Open phpMyAdmin:

   http://localhost/phpmyadmin

3. Import the `database.sql` file.
4. Make sure the database is imported successfully.

### 5. Run The Project

Open the website:

```text
http://localhost/G3-Restarant-SohaibElgezawy/
```

## 🔑 Admin Login

Access the admin panel:

```text
http://localhost/G3-Restarant-SohaibElgezawy/admin/login.php
```

**Initial Credentials:**

| Field | Value |
|---|---|
| Username | `admin` |
| Password | `ChangeMe123!` |

> ⚠️ Security Note: Change the default admin password after your first login.

## 📁 Project Structure

```text
TASTY-RECIPES/
│
├── admin/
│   ├── login.php
│   ├── index.php
│   ├── recipes/
│   └── categories/
│
├── config/
│   ├── database.php
│   └── helpers.php
│
├── css/
├── js/
├── images/
│
├── index.php
├── category.php
├── recipe.php
├── database.sql
└── README.md
```

*Note: The structure above is a general overview; adjust it to match your actual project files.*

## 🎯 Project Goals

- Build a dynamic recipe website.
- Practice PHP and MySQL integration.
- Apply CRUD operations.
- Understand secure authentication.
- Build a responsive user interface.
- Improve backend development skills.

## 🚀 Future Improvements

- User registration and login.
- Recipe search functionality.
- Favorite recipes system.
- User ratings and reviews.
- Advanced filtering options.

## 👨‍💻 Developer

**Sohaib Elgezawy**

Web Development Student | PHP & MySQL Developer

---

<p align="center">
  ⭐ If you like this project, don't forget to give it a star!
</p>

<p align="center">
  Made with ❤️ and passion for cooking.
</p>
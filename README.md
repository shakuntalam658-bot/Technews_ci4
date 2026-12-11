#  TechNews – News Management System

##  About the Project

TechNews is a web-based News Management System developed using PHP, CodeIgniter 4 and MySQL.

The application allows users to register, log in, browse news articles, view news by category, and manage articles through CRUD (Create, Read, Update and Delete) operations.

The project provides a simple platform for managing and displaying news content dynamically.

##  Features

-  Home page
-  Display news articles
-  Browse news by category
-  User registration
-  User login and logout
-  User dashboard
-  Add new articles
-  Edit existing articles
-  Delete articles
-  MySQL database integration
-  Password hashing using PHP

## Technologies Used

| Technology | Purpose |
|---|---|
| PHP | Backend development |
| CodeIgniter 4 | PHP framework |
| MySQL | Database management |
| HTML5 | Page structure |
| CSS3 | Styling |
| Bootstrap | Responsive UI, where used |
| XAMPP | Local server |
| Composer | PHP dependency management |

##  Project Structure

```text
technews/
│
├── app/
│   ├── Config/
│   ├── Controllers/
│   │   ├── Home.php
│   │   ├── articlecontroller.php
│   │   └── authcontroller.php
│   │
│   ├── Models/
│   │   ├── articlemodel.php
│   │   └── UserModel.php
│   │
│   └── Views/
│       ├── articles.php
│       ├── category.php
│       ├── add_article.php
│       ├── edit_article.php
│       ├── login.php
│       ├── signup.php
│       └── dashboard.php
│
├── public/
│   └── index.php
│
├── tests/
├── vendor/
├── writable/
├── .env
├── composer.json
├── spark
├── technews.sql
└── README.md
```

## Installation and Setup

### 1. Install Requirements

Install the following:

- XAMPP
- PHP 8.2 or later
- Composer

### 2. Download the Project

Clone the repository or download the project ZIP file.

### 3. Move the Project

Extract the project into:

```text
C:\xampp\htdocs\technews
```

### 4. Install Dependencies

Open the project folder in the terminal and run:

```bash
composer install
```

### 5. Configure Environment

Copy the `env` example file to `.env` if one is not already provided.

Configure the application URL and database connection in `.env`.

Never upload your actual database credentials.

### 6. Create the Database

1. Start Apache and MySQL in XAMPP.
2. Open phpMyAdmin.
3. Create a database named `web_tech`.
4. Select the database.
5. Click Import.
6. Import `technews.sql`.

### 7. Run the Project

From the project directory, run:

```bash
php spark serve
```

Open your browser:

```text
http://localhost:8080
```

For Apache deployment, configure the web document root to point to the project's `public` directory.

##  Database Tables

The supplied SQL export contains two main tables:

### 1. Articles

- id
- title
- category
- content
- author
- date

### 2. Users

- id
- name
- email
- password

##  Main Application Routes

| Page | Route |
|---|---|
| Home | `/` |
| Articles | `/articles` |
| Add Article | `/add-article` |
| Signup | `/signup` |
| Login | `/login` |
| Dashboard | `/dashboard` |
| Logout | `/logout` |
| Category | `/category/{category}` |

## Project Objective

The main objective of TechNews is to develop a dynamic news management website using CodeIgniter 4 and MySQL.

The project demonstrates PHP framework development, database connectivity, authentication, session management and CRUD operations.

##  Project Information

**Project Name:** TechNews  
**Project Type:** Web Application  
**Framework:** CodeIgniter 4  
**Backend:** PHP  
**Database:** MySQL  
**Server:** XAMPP  

---

 Thank you for visiting the TechNews project!

# Laptop Shop

E-commerce website for selling laptops, built with PHP (OOP) and MySQL.

## Features

**User**
- Sign up and log in
- Place orders (saved in the database)
- Profile page with avatar

**Admin**
- Add, update and delete categories and products
- View ordered products and their quantities
- View total sales

## Tech Stack

| Layer | Technology |
|---|---|
| Back-end | PHP (OOP) |
| Database | MySQL |
| Front-end | HTML, CSS |
| Local server | XAMPP |

## How to run

1. Install [XAMPP](https://www.apachefriends.org) and start **Apache** and **MySQL**.
2. Clone the project into the `htdocs` folder:

```
git clone https://github.com/mezianibilal123-sudo/laptop-shop.git
```

3. Open `http://localhost/phpmyadmin` and create a database named `shop_db`.
4. Select the database, click **Import**, and choose the file `database.sql`.
5. Open the site in your browser:

```
http://localhost/laptop-shop

## Screenshots

| Login | User Dashboard | User Profile |
|---|---|---|
| ![Login](screenshots/login.png) | ![User Dashboard](screenshots/user-dashboard.png) | ![User Profile](screenshots/user-profile.png) |

| Admin Dashboard | Admin Stats |
|---|---|
| ![Admin Dashboard](screenshots/admin-dashboard.png) | ![Admin Stats](screenshots/admin-dashboard-pro.png) |
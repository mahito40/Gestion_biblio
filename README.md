# Library Management System

A Laravel web application to manage a library and let users borrow books online.

## Features
- **Book catalog**: browse the available books
- **Cart**: users add books to a cart before borrowing
- **Online borrowing**: users borrow books online
- **Complete library management**: [books, members, loans, returns]

## Tech stack
- **Backend:** Laravel (PHP)
- **Frontend:** TypeScript, Bootstrap, CSS
- **Database:** MySQL
- **Local environment:** Laragon

## Getting started
1. Install [Laragon](https://laragon.org) and start **Apache** and **MySQL**
2. Clone the repository into `C:\laragon\www`
3. Create an empty MySQL database (for example with HeidiSQL or phpMyAdmin)
4. Copy `.env.example` to `.env` and set your database name and credentials
5. Install PHP dependencies: `composer install`
6. Install frontend dependencies: `npm install`
7. Generate the app key: `php artisan key:generate`
8. Run the migrations: `php artisan migrate`
9. Start the server: `php artisan serve`


## Author
Imane GBADAMASSI 

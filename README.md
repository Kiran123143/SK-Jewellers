# SK Jewellers

An e-commerce web application for handcrafted jewellery built with PHP and MySQL.

## Tech Stack
- **Frontend:** HTML, CSS, JavaScript
- **Backend:** PHP (MySQLi with prepared statements)
- **Database:** MySQL
- **Local Server:** XAMPP (Apache + MySQL)

## Features
- **Customer:** Account signup/login, password reset, category browsing, search, wishlist, shopping cart, checkout, order tracking, product reviews, and support tickets.
- **Admin:** Separate admin authentication, product & category management, bulk CSV upload, stock management, order status updates, and customer support handling.

## Local Setup (XAMPP)

1. **Clone the repository** into your XAMPP `htdocs` folder:
   ```bash
   git clone https://github.com/Kiran123143/SK-Jewellers.git project
   ```

2. **Configure environment variables:**
   - Copy `.env.example` to `.env`
   - Update `.env` with your local MySQL credentials (`DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`).

3. **Set up the database:**
   - Start **Apache** and **MySQL** in XAMPP.
   - Open `http://localhost/phpmyadmin`, create a database (matching `DB_NAME`), and import `schema.sql`.

4. **Run the site:**
   - Open `http://localhost/project/` in your browser.
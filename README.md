# Strong Commerce

A PHP + MySQL commerce website scaffold with classic-modern frontend, login/signup, categories, products, cart, checkout, policies, and Google Maps contact page.

## Setup

1. Install PHP and MySQL.
2. Create a database named `strong_commerce`.
3. Run the SQL in `database.sql` to create tables and seed sample data.
4. Update `includes/db.php` with your MySQL username/password.
5. Place the site inside your PHP server root or use the built-in PHP server:
   ```powershell
   php -S localhost:8000
   ```
6. Open `http://localhost:8000` in the browser.

## Google Maps

Replace `YOUR_GOOGLE_MAPS_API_KEY` in `contact.php` with a real API key.

# UniTrade — Student Marketplace

UniTrade is a web-based marketplace developed as part of the Web Technologies course at American International University–Bangladesh (AIUB). It provides a platform for students to buy, sell, rent, and exchange academic and campus-related items through a user-friendly, database-driven system.

## Features

- Account registration, login, logout and session-based access control.
- Profile editing and password changes.
- Marketplace with AJAX live search and category and listing-type filters.
- Create, edit and delete personal listings with JPG/PNG image uploads (up to 5 MB).
- Browse Books, Electronics and Campus Essentials.
- Wishlist, shopping cart and order confirmation without online payment.
- Buyer order history and seller received orders.
- Email remembered for 60 seconds using a cookie.

## Technologies Used

| Technology                         | Purpose                                     |
| ---------------------------------- | ------------------------------------------- |
| HTML & CSS                         | Interface and styling                       |
| JavaScript & AJAX (XMLHttpRequest) | Live marketplace search                     |
| PHP & MySQLi                       | Server-side logic and database access       |
| MySQL                              | Persistent data storage                     |
| MVC                                | Separation of models, views and controllers |
| XAMPP & phpMyAdmin                 | Local development and database setup        |

## Project Structure

```text
UniTrade/
├── controllers/     # Request handling and session checks
├── models/          # Database connection and data operations
├── views/           # PHP page templates
├── js/              # AJAX search
├── product images/  # Interface assets
├── uploads/         # Runtime listing images
├── index.php        # Entry point
├── style.css        # Website styling
├── unitrade.sql     # Database schema
├── SETUP.txt        # Installation notes
├── README.md
├── LICENSE
└── .gitignore
```

## Database

| Table    | Purpose                        |
| -------- | ------------------------------ |
| users    | Account information            |
| products | Marketplace listings           |
| cart     | Items added to cart            |
| wishlist | Saved products                 |
| orders   | Buyer and seller order records |

## How to Run

1. Install XAMPP and start Apache and MySQL.
2. Clone or download this repository and place the `UniTrade` folder inside `C:/xampp/htdocs/`.
3. Open `http://localhost/phpmyadmin/` and create a database named `UniTrade`.
4. Select the database and import `unitrade.sql` using the Import tab.
5. Check `models/db.php` if your local database credentials differ from the XAMPP defaults.
6. Open `http://localhost/UniTrade/` in your browser and register a new account.
7. Create a listing to populate the marketplace. Use a second account to test buyer and seller workflows.

The repository includes an empty database schema, not existing user accounts or listings. The uploads directory must be writable by PHP. Adjust PHP upload limits if needed.

## Security and Scope

This project is intended for academic demonstrations on localhost. The existing implementation uses plain-text passwords and directly constructed SQL queries. Before any public deployment, implement password hashing, prepared statements, CSRF protection and hardened upload validation. Do not use real passwords or personal information in this demo. GitHub Pages cannot execute PHP or MySQL.

## Author

**Afif Ahmad Shofal**

## License

MIT License. See [LICENSE](LICENSE) for details. Third-party assets are subject to their respective rights.

Copyright © 2026 Afif Ahmad Shofal.

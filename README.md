# URL Shortener (MVC)

A simple, modern URL shortener built with **Native PHP** using the **MVC (Model-View-Controller)** architecture. This project serves as a "Bit.ly Lite" clone, allowing users to shorten URLs, track clicks, and view basic statistics.

## Features

- 🔗 **Shorten URLs**: Convert long URLs into compact, shareable links.
- 🔀 **Redirection**: Instant redirection to the original URL.
- 📊 **Statistics**: Track the number of clicks for each shortened link.
- 🚫 **Error Handling**: Custom 404 pages for invalid or expired links.
- 🎨 **Modern UI**: Clean, responsive interface styled with CSS (Glassmorphism inspired).
- 🏗 **MVC Structure**: Organized codebase separating logic (Models), display (Views), and routing (Controllers).

## Tech Stack

- **Language**: PHP (Native)
- **Database**: MySQL
- **Frontend**: HTML5, CSS3 (Vanilla), JavaScript
- **Server**: HTACCESS (Apache)

## Installation

### 1. Requirements
- XAMPP (or any PHP/Apache/MySQL environment).
- Mod_rewrite enabled in Apache.

### 2. Clone the Repository
```bash
git clone https://github.com/username/URLShortener.git
cd URLShortener
```

### 3. Database Setup
1. Open **phpMyAdmin** (`http://localhost/phpmyadmin`).
2. Create a new database named `url_shortener`.
3. Import the `setup.sql` file provided in the root directory.
   - Or run the SQL command manually:
   ```sql
   CREATE DATABASE IF NOT EXISTS url_shortener;
   USE url_shortener;

   CREATE TABLE IF NOT EXISTS urls (
       id INT AUTO_INCREMENT PRIMARY KEY,
       long_url TEXT NOT NULL,
       short_code VARCHAR(10) NOT NULL UNIQUE,
       created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
       clicks INT DEFAULT 0
   );
   ```

### 4. Configuration
Open `app/config/config.php` and verify your database credentials and Base URL:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'url_shortener');

define('BASE_URL', 'http://localhost/URLShortener/public');
```
*Note: If your folder name is different, update the `BASE_URL` accordingly.*

### 5. Run the Project
Open your browser and visit:
`http://localhost/URLShortener/public`

## Directory Structure

```
URLShortener/
├── app/
│   ├── config/      # Database & App Config
│   ├── controllers/ # Logic (Home, Url, Error)
│   ├── core/        # Router & Database Wrapper
│   └── models/      # Data Handling (UrlModel)
├── public/
│   ├── css/         # Stylesheets
│   ├── js/          # Scripts
│   └── index.php    # Entry Point
├── views/           # UI Templates
│   ├── errors/      # Error Pages
│   ├── home/        # Main Page
│   ├── layouts/     # Header & Footer
│   └── stats/       # Statistics Page
├── .htaccess        # Main Routing Rule
├── setup.sql        # Database Schema
└── README.md        # Documentation
```

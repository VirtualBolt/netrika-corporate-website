# Netrika Consulting – Corporate Website & Admin Panel (Laravel 11)

Lightweight corporate landing page and custom-CSS CMS built with **Laravel 11**, **PHP 8.2+**, **MySQL**, **HTML5**, **CSS3**, and **Vanilla JavaScript** (zero Bootstrap).

## Features
- **Single-Page Corporate Website (`/`)**: Pixel-accurate Netrika Consulting landing page with dynamic services, editable homepage sections, and contact modal (`POST /contact`).
- **Simple Admin Panel (`/admin`)**:
  - Username + Password login (`/admin/login`) — default: `admin` / `Admin@12345` *(change after login)*.
  - **Homepage Content Editor (`/admin/settings`)**: Edit Hero, About, Stats, CTA, Contact info, and Footer text.
  - **Services Manager (`/admin/services`)**: Add, Edit, View, Delete services + Image Upload (JPG/PNG/WebP).
  - **Contact Submissions (`/admin/messages`)**: View, auto-mark as read, and delete inquiries.

## Local Setup (Part 3)
1. Install PHP 8.2+, Composer, and MySQL client (Kali/Debian/Ubuntu):
   ```bash
   sudo apt update
   sudo apt install -y php php-cli php-mysql php-gd php-mbstring php-xml php-curl php-zip unzip composer default-mysql-client
   ```
2. Configure `.env` with your MySQL / TiDB Cloud credentials:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=your-host
   DB_PORT=4000
   DB_DATABASE=netrika
   DB_USERNAME=your-username
   DB_PASSWORD=your-password
   MYSQL_ATTR_SSL_CA=/path/to/isrgrootx1.pem
   ```
3. Install dependencies, migrate, seed, and run:
   ```bash
   composer install
   php artisan key:generate
   php artisan migrate --seed
   php artisan storage:link
   php artisan serve
   ```
4. Export SQL dump:
   ```bash
   mysqldump -h "$DB_HOST" -P "$DB_PORT" -u "$DB_USERNAME" -p"$DB_PASSWORD" "$DB_DATABASE" > database/netrika.sql
   ```
# netrika-corporate-website
Corporate Website Assignment - Laravel, PHP, MySQL
>>>>>>> 12ec1bffb80bd713177b429997902dc03761b2ac

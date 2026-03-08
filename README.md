
### Setup Steps

1. **Place files in XAMPP**
   - Copy the LakNews folder to `c:\xampp\htdocs\`
   - Final path should be `c:\xampp\htdocs\LakNews\`

2. **Start XAMPP Services**
   - Open XAMPP Control Panel
   - Start Apache server
   - Start MySQL server

3. **Create Database**
   - Open phpMyAdmin: `http://localhost/phpmyadmin`
   - Click on "Import" tab
   - Choose file: `laknews.sql`
   - Click "Go" to import

4. **Configure Database Connection**
   - Edit `config/database.php` if needed
   - Default settings:
     - Host: localhost
     - Username: root
     - Password: (empty)
     - Database: laknews

5. **Access Website**
   - Main website: `http://localhost/LakNews`
   - Admin panel: `http://localhost/LakNews/admin`

## Default Admin Credentials

**Username:** admin  
**Password:** password

**Alternative Login:**  
**Username:** lakkitha  
**Password:** password
# LakNews-php-web

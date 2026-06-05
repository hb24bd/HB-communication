# HB Communication - ISP Management Dashboard

A professional ISP (Internet Service Provider) management dashboard built with PHP and MySQL.

## Features

- **User Authentication**: Secure login system with password hashing
- **Dashboard**: Real-time system status and bandwidth monitoring with Chart.js
- **Client Management**: View and manage all ISP clients
- **Billing System**: Track client billing information and payment status
- **Security**: Session-based authentication, SQL injection prevention with prepared statements
- **Modern UI**: Matrix-style animated background, green-on-black hacker aesthetic

## Project Structure

```
HB-communication/
├── login.php              # Login page with authentication
├── login_process.php      # Authentication handler
├── dashboard.php          # Main dashboard with statistics
├── clients.php            # Client management page
├── billing.php            # Billing information page
├── logout.php             # Logout handler
├── db.php                 # Database configuration
├── setup.sql              # Database schema and sample data
└── README.md              # This file
```

## Installation

### Prerequisites
- PHP 7.4+
- MySQL 5.7+
- Web Server (Apache/Nginx)

### Setup Steps

1. **Clone or extract the repository** to your web server directory:
   ```bash
   cd /var/www/html
   # Extract files here
   ```

2. **Create the database**:
   - Open phpMyAdmin or MySQL CLI
   - Import `setup.sql` file:
   ```bash
   mysql -u root -p < setup.sql
   ```

3. **Configure database connection** in `db.php`:
   ```php
   $servername = "localhost";
   $username = "root";           // Your MySQL username
   $password = "";               // Your MySQL password
   $dbname = "isp_dashboard";
   ```

4. **Start your web server** and navigate to:
   ```
   http://localhost/HB-communication/login.php
   ```

## Default Credentials

After running setup.sql, use these credentials to login:

- **Username**: admin
- **Password**: admin (default hash included in setup.sql)

⚠️ **Important**: Change the default password immediately in production!

## Features Overview

### Login Page
- Secure authentication
- Matrix-style animated background
- Error handling for invalid credentials

### Dashboard
- Real-time system status
- Bandwidth usage statistics
- Live performance metrics chart
- Quick stats overview (active connections, uptime, etc.)

### Clients Page
- List all ISP clients
- View registration dates
- Active status indicator

### Billing Page
- Track client payments
- View billing amounts and due dates
- Payment status (Paid/Pending)

## Security Features

- ✓ Password hashing using PHP's `password_verify()`
- ✓ SQL injection prevention with prepared statements
- ✓ Session-based authentication
- ✓ Output escaping with `htmlspecialchars()`
- ✓ Secure logout with session destruction

## Technology Stack

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript
- **Charts**: Chart.js
- **Animation**: Canvas API (Matrix effect)

## File Descriptions

| File | Purpose |
|------|----------|
| `login.php` | Login interface with matrix animation |
| `login_process.php` | Handles user authentication |
| `dashboard.php` | Main admin dashboard |
| `clients.php` | Client management and listing |
| `billing.php` | Billing information display |
| `logout.php` | Session cleanup and redirect |
| `db.php` | Database connection configuration |
| `setup.sql` | Database schema and sample data |

## Customization

### Change Theme Colors
Edit CSS `--color` values in each PHP file's `<style>` section:
- Primary green: `#00ff00`
- Background: `#0d0d0d`
- Cards: `#1a1a1a`

### Add More Users
```bash
mysql -u root -p
USE isp_dashboard;
INSERT INTO users (username, password_hash, email) VALUES ('newuser', '$2y$10$...', 'email@example.com');
```

## Support

For issues or questions, please refer to the setup steps or check database connectivity.

## License

This project is part of HB Communication's ISP management system.

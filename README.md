# Clover Payment Integration

A robust PHP-based payment processing application that integrates with the Clover API to create orders, process payments, and manage transactions securely.

## 📋 Table of Contents

- [Features](#features)
- [Requirements](#requirements)
- [Installation](#installation)
- [Configuration](#configuration)
- [Usage](#usage)
- [Project Structure](#project-structure)
- [API Integration](#api-integration)
- [Security](#security)
- [Database](#database)
- [Contributing](#contributing)
- [License](#license)

## ✨ Features

- **Secure Payment Processing** - Tokenized payment handling via Clover SDK
- **Order Management** - Create and manage orders through the Clover API
- **Card Payment Forms** - Comprehensive payment form with validation
  - Card Number
  - Cardholder Name
  - Expiration Date
  - CVV
  - Postal Code
  - Street Address
- **Real-time Validation** - Client-side and server-side validation
- **Responsive UI** - Bootstrap 5.3.3-powered responsive design
- **Database Support** - MySQL integration for transaction storage
- **Environment Configuration** - Secure configuration via .env files

## 📦 Requirements

- **PHP** 7.4+
- **MySQL** 5.7+
- **Composer** 1.10+
- **Web Server** (Apache, Nginx, etc.)
- **Modern Browser** supporting ES6+ JavaScript

### Dependencies

- `vlucas/phpdotenv` ^5.6 - Environment variable management
- `Bootstrap` 5.3.3 - CSS framework
- `Bootstrap Icons` 1.13.1 - Icon library
- `jQuery` 3.x - JavaScript utility library
- `Clover SDK` - Payment processing

## 🚀 Installation

### 1. Clone the Repository

```bash
git clone <repository-url>
cd clover
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Environment Setup

Copy the example environment file and configure it:

```bash
cp .env.example .env
```

Edit `.env` with your Clover credentials:

```env
CLOVER_PUBLIC_KEY=your_public_key_here
CLOVER_MERCHANT_ID=your_merchant_id_here
CLOVER_LOCALE=en-US
DB_HOST=localhost
DB_USER=root
DB_PASS=
DB_NAME=clover
```

### 4. Database Setup

Create the MySQL database:

```sql
CREATE DATABASE IF NOT EXISTS clover;
USE clover;
```

Run migration scripts to set up required tables.

### 5. Web Server Configuration

Ensure your web server's document root points to the project directory:

```bash
# For XAMPP
cp -r ./* /xampp/htdocs/clover/

# For other servers, update your web server configuration
```

## ⚙️ Configuration

### Clover API Credentials

Update `clover/clover.js` with your Clover credentials:

```javascript
const clover = new Clover('YOUR_PUBLIC_KEY', {
    merchantId: 'YOUR_MERCHANT_ID',
    locale: 'en-US',
});
```

### Database Connection

Configure database settings in `db_info.php`:

```php
$dbhi = new mysqli("localhost", "root", "", "clover");
```

### Custom Styling

Modify `assets/css/clover.css` to customize the appearance.

## 📖 Usage

### Starting the Application

1. **Start XAMPP** (or your web server)
2. **Navigate** to `http://localhost/clover` in your browser
3. **Enter Payment Amount** in the form field
4. **Fill Payment Details**:
   - Card Number
   - Cardholder Name
   - Expiration Date
   - CVV
   - Postal Code
   - Street Address
5. **Submit Payment** - Form validates and processes payment securely

### Payment Processing Flow

```
1. User enters payment details
2. Clover SDK tokenizes the payment information
3. Token is sent to backend PHP handler
4. Backend creates order in Clover API
5. Payment is processed
6. Transaction is stored in database
7. Confirmation response is returned to user
```

## 📁 Project Structure

```
clover/
├── index.php                 # Main entry point
├── db_info.php              # Database configuration
├── composer.json            # PHP dependencies
├── README.md                # This file
│
├── clover/
│   ├── clover.js           # Clover SDK initialization & payment handling
│   ├── clover_admin.php    # Admin payment form interface
│   ├── clover_actions.php  # API action handlers
│   └── clover_com.php      # Business logic & utilities
│
├── assets/
│   ├── css/
│   │   └── clover.css      # Custom styling
│   └── js/
│       └── jquery.min.js   # jQuery library
│
├── includes/
│   └── jquery/             # jQuery files
│
└── vendor/                  # Composer dependencies
    ├── autoload.php        # PSR-4 autoloader
    ├── vlucas/phpdotenv/  # Environment variable loader
    └── symfony/            # Symfony polyfills
```

## 🔗 API Integration

### Clover API

The application integrates with the Clover API for:

- **Order Creation** - Generate new transaction orders
- **Tender Management** - Process various tender types
- **Payment Processing** - Handle card payments securely
- **Transaction Status** - Track payment status and results

### Key Endpoints

- `clover/clover_actions.php` - Processes payment tokens
- `clover/clover_com.php` - Communicates with Clover API

## 🔒 Security

### Best Practices Implemented

- **PCI Compliance** - Uses tokenization instead of storing card data
- **HTTPS Required** - Always use HTTPS in production
- **Input Validation** - Server-side validation of all inputs
- **Error Handling** - Proper error messages without exposing sensitive data
- **Environment Variables** - Credentials stored in .env files (never committed)
- **CORS Protection** - Configured appropriately for your domain
- **UTF-8 Encoding** - Proper character encoding throughout

### Production Recommendations

1. Store `.env` outside web root
2. Use SSL/TLS certificates
3. Enable firewalls and DDoS protection
4. Regular security audits
5. Keep dependencies updated: `composer update`
6. Implement rate limiting on payment endpoints
7. Use strong database credentials
8. Enable database backups

## 🗄️ Database

### Schema

The application uses a `clover` database with tables for:

- Transactions
- Orders
- Payments
- Audit logs

### Connection Details

```php
Host: localhost
User: root
Database: clover
Charset: utf8mb4
```

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📝 License

This project is licensed under the MIT License - see the LICENSE file for details.

## 📞 Support

For issues, questions, or contributions, please open an issue on the repository.

## 🔄 Version History

- **v1.0.0** - Initial release with Clover API integration

---

**Last Updated:** April 2026

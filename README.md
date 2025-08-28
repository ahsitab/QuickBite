# QuickBite - Online Food Ordering & Delivery System

![QuickBite Demo](logo.png)

QuickBite is a comprehensive online food ordering and delivery platform that connects customers with restaurants and delivery personnel. Built with PHP, JavaScript, and MySQL/SQLite, it provides a complete solution for managing restaurants, menus, orders, and deliveries.

## Table of Contents

- [Features](#features)
- [Architecture](#architecture)
- [Technology Stack](#technology-stack)
- [Project Structure](#project-structure)
- [Installation](#installation)
  - [Prerequisites](#prerequisites)
  - [Setup Options](#setup-options)
    - [Docker Setup (Recommended)](#docker-setup-recommended)
    - [XAMPP/WAMP Setup](#xamppwamp-setup)
- [Database Configuration](#database-configuration)
- [API Endpoints](#api-endpoints)
- [User Roles](#user-roles)
- [Development](#development)
- [Deployment](#deployment)
- [Contributing](#contributing)
- [License](#license)

## Features

### For Customers
- Browse restaurants and menus
- Place food orders
- Track order status in real-time
- Rate and review restaurants
- Manage profile and delivery addresses
- View order history

### For Restaurants
- Manage restaurant profile
- Create and update menu items
- Receive and manage orders
- Update order statuses
- View sales statistics

### For Delivery Personnel
- View assigned deliveries
- Update delivery status
- Track earnings and performance
- Manage availability

### For Administrators
- Manage all users, restaurants, and delivery personnel
- Monitor all orders across the platform
- View platform statistics and analytics
- Manage promotional offers

## Architecture

QuickBite follows a Model-View-Controller (MVC) architectural pattern with a RESTful API backend:

```
Frontend (HTML/CSS/JS) ↔ API Layer (PHP) ↔ Database (MySQL/SQLite)
```

### Key Components

1. **Frontend**: Responsive web interface built with HTML, CSS, and vanilla JavaScript
2. **Backend API**: RESTful services implemented in PHP
3. **Database**: Supports both MySQL (for production) and SQLite (for development)
4. **Authentication**: Session-based authentication with role-based access control

## Technology Stack

- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **Backend**: PHP 8.0+
- **Database**: MySQL 5.7+/SQLite 3+
- **Web Server**: Apache 2.4+
- **Containerization**: Docker & Docker Compose
- **Development Environment**: XAMPP/WAMP supported

## Project Structure

```
Quickbite/
├── backend/
│   ├── config/
│   │   ├── constants.php          # Application constants
│   │   ├── database.php           # MySQL database configuration
│   │   ├── database_sqlite.php    # SQLite database configuration
│   │   └── schema.sql             # Database schema
│   ├── controllers/               # API controllers
│   │   ├── AuthController.php
│   │   ├── RestaurantController.php
│   │   ├── MenuController.php
│   │   ├── OrderController.php
│   │   └── ...
│   ├── models/                    # Data models
│   │   ├── User.php
│   │   ├── Restaurant.php
│   │   ├── MenuItem.php
│   │   ├── Order.php
│   │   └── ...
│   ├── includes/                  # Utility functions and helpers
│   │   ├── db_connect.php
│   │   ├── functions.php
│   │   └── headers.php
│   ├── init_database.php          # Database initialization script
│   └── init_db.sh                 # Docker database initialization
├── js/                            # Frontend JavaScript modules
│   ├── api.js                     # API utility functions
│   ├── dashboard.js               # Dashboard functionality
│   └── script.js                  # Main frontend logic
├── Dockerfile                     # Docker configuration for PHP/Apache
├── docker-compose.yml             # Multi-container setup
├── DOCKER_DEPLOYMENT.md           # Docker deployment guide
├── index.html                     # Main frontend page
├── styles.css                     # Main stylesheet
├── logo.png                       # Application logo
└── README.md                      # This file
```

## Installation

### Prerequisites

Before you begin, ensure you have met the following requirements:

- **Docker Setup**: Docker and Docker Compose installed (for Docker deployment)
- **Local Setup**: XAMPP/WAMP or LAMP stack installed (for local deployment)
- **PHP**: Version 8.0 or higher
- **Database**: MySQL 5.7+ or SQLite 3+

### Setup Options

#### Docker Setup (Recommended)

1. Clone the repository:
   ```bash
   git clone <repository-url>
   cd Quickbite
   ```

2. Build and start the containers:
   ```bash
   docker-compose up --build
   ```

3. Access the application:
   - Frontend: http://localhost:8080
   - API Backend: http://localhost:8080/backend/
   - MySQL Database: localhost:3306

4. The database will be automatically initialized with sample data.

#### XAMPP/WAMP Setup

1. Clone or download the repository to your web server directory:
   - XAMPP: `C:\xampp\htdocs\Quickbite\`
   - WAMP: `C:\wamp64\www\Quickbite\`

2. Start Apache and MySQL services.

3. Create a database named `quickbite_db` in phpMyAdmin.

4. Import the database schema:
   - Navigate to `backend/config/schema.sql`
   - Execute the SQL statements in your `quickbite_db` database

5. Configure database connection:
   - Update `backend/config/database.php` with your database credentials if needed

6. Access the application:
   - Frontend: http://localhost/Quickbite/
   - API Backend: http://localhost/Quickbite/backend/

7. Initialize the database with sample data:
   - Visit: http://localhost/Quickbite/backend/init_database.php

## Database Configuration

QuickBite supports two database configurations:

### MySQL (Production)
Used in Docker deployment and recommended for production environments.

Configuration in `backend/config/database.php`:
```php
$dbHost = getenv('DB_HOST') ?: 'localhost';
$dbName = getenv('DB_NAME') ?: 'quickbite_db';
$dbUser = getenv('DB_USER') ?: 'root';
$dbPass = getenv('DB_PASS') ?: 'root';
```

### SQLite (Development)
Used for local development without MySQL installation.

Configuration in `backend/config/database_sqlite.php`:
```php
define('DB_PATH', __DIR__ . '/../../database/quickbite.db');
```

## API Endpoints

All API endpoints are prefixed with `/backend/`.

### Authentication
- `POST /auth` - User login/registration
- `GET /auth` - Check authentication status

### Users
- `GET /users` - Get all users
- `GET /users?id={id}` - Get user by ID
- `POST /users` - Create new user
- `PUT /users` - Update user
- `DELETE /users` - Delete user

### Restaurants
- `GET /restaurants` - Get all restaurants
- `GET /restaurants?id={id}` - Get restaurant by ID
- `GET /restaurants?owner_id={id}` - Get restaurants by owner
- `POST /restaurants` - Create restaurant
- `PUT /restaurants` - Update restaurant
- `DELETE /restaurants` - Delete restaurant

### Menu Items
- `GET /menu` - Get all menu items
- `GET /menu?id={id}` - Get menu item by ID
- `GET /menu?restaurant_id={id}` - Get menu items by restaurant
- `POST /menu` - Create menu item
- `PUT /menu` - Update menu item
- `DELETE /menu` - Delete menu item

### Orders
- `GET /orders` - Get all orders
- `GET /orders?id={id}` - Get order by ID
- `GET /orders?user_id={id}` - Get orders by user
- `GET /orders?restaurant_id={id}` - Get orders by restaurant
- `GET /orders?status={status}` - Get orders by status
- `POST /orders` - Create order
- `PUT /orders` - Update order status
- `DELETE /orders` - Delete order

## User Roles

QuickBite supports four user roles with different permissions:

1. **Administrator**
   - Manage all users, restaurants, and delivery personnel
   - Monitor all orders
   - View platform statistics
   - Manage promotions

2. **Restaurant Owner**
   - Manage restaurant profile and menu
   - Receive and process orders
   - Update order statuses

3. **Delivery Personnel**
   - View assigned deliveries
   - Update delivery status
   - Track earnings

4. **Customer**
   - Browse restaurants and menus
   - Place orders
   - Track order status
   - Rate and review restaurants

## Development

### Frontend Development

The frontend is built with vanilla JavaScript and follows a modular approach:

- `index.html` - Main HTML structure
- `styles.css` - Styling with responsive design
- `script.js` - Core frontend functionality
- `js/api.js` - API utility functions
- `js/dashboard.js` - Dashboard-specific functionality

### Backend Development

The backend follows MVC pattern:

- **Models**: Handle data operations and business logic
- **Controllers**: Process HTTP requests and responses
- **Views**: JSON responses (RESTful API)

### Adding New Features

1. Create new controller in `backend/controllers/`
2. Create corresponding model in `backend/models/`
3. Add routes in `backend/index.php`
4. Implement frontend functionality in `js/` directory

## Deployment

### Production Considerations

For production deployment, consider:

1. **Security**:
   - Change default database passwords
   - Use environment-specific configuration files
   - Enable HTTPS
   - Implement proper input validation and sanitization

2. **Performance**:
   - Configure PHP opcache
   - Set up proper database connection pooling
   - Implement caching mechanisms
   - Optimize database queries

3. **Monitoring**:
   - Set up logging
   - Implement health checks
   - Configure monitoring and alerting

### Docker Deployment

Refer to [DOCKER_DEPLOYMENT.md](DOCKER_DEPLOYMENT.md) for detailed Docker deployment instructions.

## Contributing

Contributions are welcome! Please follow these steps:

1. Fork the repository
2. Create a new branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a pull request

## License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

---

Developed By Asfar Hossain Sitab

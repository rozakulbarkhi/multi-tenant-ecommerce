# Multi-Tenant E-commerce Platform

A Laravel-based multi-tenant e-commerce platform where multiple independent stores can operate on the same codebase with complete data isolation. Each tenant (store) has its own database and can be accessed via unique subdomains.

## 🚀 What This Does

This platform allows you to:
- **Run multiple e-commerce stores** from one codebase
- **Complete data separation** - each store's data is isolated
- **Subdomain access** - each store gets its own URL (e.g., `store1.localhost`, `store2.localhost`)
- **Independent management** - each store manages its own products, orders, and customers

## ✨ Features

- **Multi-Tenancy**: Complete tenant isolation with separate databases
- **E-commerce Core**: Products, categories, orders, and shopping cart
- **Authentication**: Tenant-specific user authentication
- **Admin Dashboard**: Manage products, orders, and customers
- **Shopping Cart**: Add to cart, checkout functionality
- **Order Management**: Track and manage orders

## 📋 Requirements

Before you start, make sure you have:
- **PHP 8.1 or higher**
- **MySQL 5.7 or higher**
- **Composer** (PHP dependency manager)
- **Node.js & NPM** (for frontend assets)

## 🛠️ Installation

### Step 1: Clone the Repository
```bash
git clone <repository-url>
cd multi-tenant-ecommerce
```

### Step 2: Install Dependencies
```bash
# Install PHP dependencies
composer install

# Install JavaScript dependencies
npm install
```

### Step 3: Environment Setup
```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### Step 4: Database Configuration
1. **Create a MySQL database** for the central system:
   ```sql
   CREATE DATABASE multi_tenant_central;
   ```

2. **Update your `.env` file** with database credentials:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=multi_tenant_central
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   
   # Central Database Configuration
   CENTRAL_DB_HOST=127.0.0.1
   CENTRAL_DB_PORT=3306
   CENTRAL_DB_DATABASE=multi_tenant_central
   CENTRAL_DB_USERNAME=your_username
   CENTRAL_DB_PASSWORD=your_password
   ```

### Step 5: Run Migrations
```bash
# Run central database migrations
php artisan migrate
```

### Step 5.1: Seed Sample Data
```bash
# Seed central database (optional)
php artisan db:seed
```

- To seed tenant databases for all tenants:
```bash
php artisan tenants:seed
```
- Or setup and seed all tenants (migrations + seeders):
```bash
php artisan tenant:setup
```
- Seed a specific tenant by ID:
```bash
php artisan tenant:setup <tenant_id>
```

> Notes:
> - Tenant seeding uses `DatabaseSeeder`, which calls tenant seeders when tenancy is initialized.
> - Default seeded tenant users: `admin@<tenant-id>.test` and `customer@<tenant-id>.test` with password `password`.
> - Seeding also creates sample categories and products.
### Step 6: Build Frontend Assets
```bash
# Build for production
npm run build

# OR for development with hot reload
npm run dev
```

### Step 7: Start the Server
```bash
php artisan serve
```

Your application will be available at `http://localhost:8000`

## 🏪 How to Create and Access Tenant Stores

### Creating Your First Tenant Store

You can create a tenant store in two ways:

#### Option 1: Using Command Line (Recommended)
```bash
# Create a new tenant
php artisan tenants:create "My Store" mystore.localhost

# Set up the tenant database (migrations and seeding)
php artisan tenant:setup <tenant_id>
```

#### Option 2: Using Web Interface
1. Start the application: `php artisan serve`
2. Visit `http://localhost:8000`
3. Use the tenant registration form to create a new store

**The system will automatically**:
- Create a new database for this tenant
- Set up the domain mapping
- Generate a unique tenant ID

### Accessing Tenant Stores

Each store is accessed via its own subdomain:

- **Main application**: `http://localhost:8000`
- **Tenant store**: `http://mystore.localhost:8000`
- **Another store**: `http://store2.localhost:8000`

> **Note**: For local development, you may need to add entries to your `/etc/hosts` file:
> ```
> 127.0.0.1 mystore.localhost
> 127.0.0.1 store2.localhost
> ```

### Example Workflow

1. **Create multiple stores**:
   ```bash
   php artisan tenants:create "Electronics Store" electronics.localhost
   php artisan tenants:create "Fashion Store" fashion.localhost
   php artisan tenants:create "Books Store" books.localhost
   ```

2. **Access each store**:
   - Electronics: `http://electronics.localhost:8000`
   - Fashion: `http://fashion.localhost:8000`
   - Books: `http://books.localhost:8000`

3. **Each store operates independently**:
   - Different products and categories
   - Separate user accounts
   - Independent orders and customers
   - Isolated data (no cross-contamination)

## 🗄️ Database Structure

### Central Database (`multi_tenant_central`)
- **Purpose**: Manages all tenants and their domains
- **Contains**: 
  - `tenants` table - stores tenant information
  - `domains` table - maps domains to tenants
  - System-wide configurations

### Tenant Databases (e.g., `tenant_electronics`, `tenant_fashion`)
- **Purpose**: Each tenant gets its own database
- **Contains**: 
  - `users` - tenant-specific users
  - `products` - store products
  - `categories` - product categories
  - `orders` - customer orders
  - `order_items` - order details
  - `shopping_cart` - cart items

## 🧪 Testing

```bash
# Run all tests
php artisan test

# Run specific test suites
php artisan test --testsuite=Feature
php artisan test --testsuite=Unit

# Run tenant-specific tests
php artisan test tests/Feature/TenantAuthTest.php
php artisan test tests/Feature/TenantIsolationTest.php
```

## 📁 Project Structure

```
multi-tenant-ecommerce/
├── app/
│   ├── Http/Controllers/Tenant/    # Tenant-specific controllers
│   ├── Models/                     # Eloquent models (Tenant, Product, Order, etc.)
│   └── Providers/                  # Service providers for tenancy
├── database/
│   ├── migrations/                 # Central database migrations
│   ├── migrations/tenant/          # Tenant database migrations
│   └── seeders/                    # Database seeders
├── tests/
│   ├── Feature/                    # Feature tests (tenant isolation, auth, etc.)
│   ├── Unit/                       # Unit tests for models
│   └── TenantTestCase.php         # Base test case for tenant tests
├── routes/
│   ├── tenant.php                  # Tenant-specific routes
│   └── web.php                     # Main application routes
└── resources/js/                   # Frontend components (Vue.js/Inertia.js)
```

## 🔧 Key Components

- **🏢 Tenant Model**: Manages tenant information and database connections
- **🛍️ Product Model**: E-commerce product management with categories
- **📦 Order Model**: Order processing, tracking, and management
- **🛒 Shopping Cart**: Session-based cart functionality
- **🔐 Authentication**: Multi-tenant user authentication system
- **🌐 Domain Routing**: Automatic tenant detection via subdomains

## 🚨 Troubleshooting

### Common Issues

1. **"Tenant not found" error**:
   - Make sure you created the tenant: `php artisan tenants:create "Store Name" domain.localhost`
   - Check your `/etc/hosts` file has the domain mapping

2. **Database connection errors**:
   - Verify your `.env` database credentials
   - Ensure MySQL is running
   - Check if the central database exists

3. **Subdomain not working**:
   - Add to `/etc/hosts`: `127.0.0.1 yourdomain.localhost`
   - Clear browser cache
   - Try accessing with the port: `http://yourdomain.localhost:8000`

4. **Assets not loading**:
   - Run `npm run build` or `npm run dev`
   - Check if Vite is running for development

### Getting Help

- Check the Laravel logs: `storage/logs/laravel.log`
- Run tests to verify setup: `php artisan test`
- Enable debug mode in `.env`: `APP_DEBUG=true`

## 🤝 Contributing

We welcome contributions! Here's how:

1. **Fork the repository**
2. **Create a feature branch**: `git checkout -b feature/amazing-feature`
3. **Make your changes** and add tests
4. **Run tests**: `php artisan test`
5. **Commit your changes**: `git commit -m 'Add amazing feature'`
6. **Push to branch**: `git push origin feature/amazing-feature`
7. **Submit a pull request**

### Development Guidelines

- Follow PSR-12 coding standards
- Add tests for new functionality
- Update documentation for new features
- Ensure tenant isolation is maintained

## 📄 License

This project is open-sourced software licensed under the [MIT license](LICENSE).

---

## 🎯 Quick Start Summary

```bash
# 1. Clone and setup
git clone <repo-url> && cd multi-tenant-ecommerce
composer install && npm install
cp .env.example .env && php artisan key:generate

# 2. Configure database in .env, then:
php artisan migrate && npm run build

# 3. Create your first store
php artisan tenants:create "My Store" mystore.localhost

# 4. Start server and visit
php artisan serve
# Visit: http://mystore.localhost:8000
```

**🎉 You're ready to go!** Each tenant operates as a completely independent e-commerce store.
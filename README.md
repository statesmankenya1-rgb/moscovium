# Moscovium - Global E-Commerce Marketplace

Moscovium is a modern, full-featured e-commerce marketplace platform built with Laravel 11, Vue.js, and Tailwind CSS. It enables buyers to discover products from multiple sellers and sellers to manage their shops with integrated payment processing via Paystack.

## Features

### For Buyers
- ✅ Browse products by category
- ✅ Search and filter products
- ✅ User authentication & profiles
- ✅ Shopping cart management
- ✅ Secure checkout with Paystack
- ✅ Order tracking
- ✅ Product reviews & ratings
- ✅ Wallet system for refunds

### For Sellers
- ✅ Multi-category product listings
- ✅ Shop management (branding, logo, banner)
- ✅ Inventory management
- ✅ Order management dashboard
- ✅ Sales analytics
- ✅ Seller ratings & reviews
- ✅ Wallet with automatic earnings
- ✅ Withdrawal options (bank transfer, PayPal, Wise)

### Platform Features
- ✅ Multi-seller marketplace
- ✅ Paystack payment integration
- ✅ Seller verification system
- ✅ Product types: Physical, Digital, Services
- ✅ Global shipping support
- ✅ Customer support
- ✅ RESTful API
- ✅ Role-based access control

## Tech Stack

- **Backend:** Laravel 11
- **Frontend:** Vue.js 3 + Tailwind CSS
- **Database:** MySQL 8.0+
- **Payment:** Paystack
- **Server:** PHP 8.2 + Nginx
- **Containerization:** Docker

## Prerequisites

- PHP 8.2+
- Composer
- Node.js 18+
- MySQL 8.0+
- Git
- Paystack account (for payment processing)

## Local Development Setup

### 1. Clone Repository
```bash
git clone https://github.com/yourusername/moscovium.git
cd moscovium
```

### 2. Install PHP Dependencies
```bash
composer install
```

### 3. Install Node Dependencies
```bash
npm ci
```

### 4. Environment Setup
```bash
cp .env.example .env
php artisan key:generate
```

### 5. Database Setup
Create a MySQL database named `moscovium`, then run migrations:
```bash
php artisan migrate
php artisan db:seed
```

### 6. Configure Paystack
Add your Paystack credentials to `.env`:
```
PAYSTACK_PUBLIC_KEY=your_public_key
PAYSTACK_SECRET_KEY=your_secret_key
```

### 7. Run Development Servers

**Terminal 1 - Laravel:**
```bash
php artisan serve
```

**Terminal 2 - Frontend (Vite):**
```bash
npm run dev
```

Visit `http://localhost:8000`

## API Documentation

### Authentication
```
POST   /api/auth/register        - Register new user
POST   /api/auth/login           - Login user
POST   /api/auth/logout          - Logout (requires auth)
GET    /api/auth/me              - Get current user (requires auth)
```

### Products
```
GET    /api/products             - List all products (paginated)
GET    /api/products/{slug}      - Get product details
POST   /api/seller/products      - Create product (requires seller)
PUT    /api/seller/products/{id} - Update product
DELETE /api/seller/products/{id} - Delete product
```

### Orders
```
GET    /api/orders               - Get buyer's orders
POST   /api/orders               - Create new order
GET    /api/orders/{id}          - Get order details
POST   /api/orders/{id}/cancel   - Cancel order
GET    /api/seller/orders        - Get seller's orders
PUT    /api/seller/orders/{id}/status - Update order status
```

### Wallet
```
GET    /api/wallet               - Get wallet balance
GET    /api/wallet/transactions  - Get transaction history
POST   /api/wallet/withdraw      - Request withdrawal
```

### Payments
```
POST   /api/payment/paystack/initialize  - Initialize Paystack payment
POST   /api/payment/paystack/verify      - Verify payment
```

### Shops
```
GET    /api/shops/{slug}         - Get shop details
GET    /api/shops/{slug}/products - Get shop products
GET    /api/seller/shop          - Get my shop (requires seller)
PUT    /api/seller/shop          - Update my shop
```

## Database Schema

### Core Tables
- `users` - User accounts
- `sellers` - Seller profiles
- `products` - Product listings
- `categories` - Product categories
- `orders` - Customer orders
- `order_items` - Order line items
- `reviews` - Product & seller reviews
- `wallets` - User wallets
- `transactions` - Wallet transactions

## Deployment on Railway

### Prerequisites
- Railway account (railway.app)
- GitHub repository with code pushed
- Paystack account setup

### Deployment Steps

1. **Fork & Push Repository**
```bash
git remote set-url origin https://github.com/yourusername/moscovium.git
git push -u origin main
```

2. **Create Railway Project**
- Go to railway.app
- Create new project
- Select "Deploy from GitHub repo"
- Choose your moscovium repository

3. **Add Services**
- Add MySQL database service
- Railway will auto-detect Dockerfile

4. **Set Environment Variables**
```
APP_NAME=Moscovium
APP_ENV=production
APP_DEBUG=false
APP_KEY=<generate with php artisan key:generate>
APP_URL=https://your-railway-domain.railway.app

DB_CONNECTION=mysql
DB_HOST=${{MYSQL_HOSTNAME}}
DB_PORT=${{MYSQL_PORT}}
DB_DATABASE=${{MYSQL_DB}}
DB_USERNAME=${{MYSQL_USER}}
DB_PASSWORD=${{MYSQL_PASSWORD}}

PAYSTACK_PUBLIC_KEY=your_public_key
PAYSTACK_SECRET_KEY=your_secret_key

QUEUE_CONNECTION=database
CACHE_STORE=database
SESSION_DRIVER=database
```

5. **Run Migrations**
After deployment, run migrations in Railway shell:
```bash
php artisan migrate
php artisan db:seed
```

6. **Configure Custom Domain (Optional)**
- In Railway project settings
- Add your custom domain
- Update DNS records

## File Structure

```
moscovium/
├── app/
│   ├── Http/Controllers/    # API controllers
│   ├── Models/              # Eloquent models
│   └── Helpers/             # Helper functions
├── database/
│   ├── migrations/          # Database migrations
│   └── seeders/             # Database seeders
├── routes/
│   ├── api.php              # API routes
│   └── web.php              # Web routes
├── resources/
│   ├── css/                 # Tailwind CSS
│   ├── js/                  # Vue.js components
│   └── views/               # Blade templates
├── public/                  # Public assets
├── docker/
│   └── nginx/               # Nginx config
├── Dockerfile               # Docker image definition
├── railway.json             # Railway deployment config
└── package.json             # NPM dependencies
```

## Development Guide

### Adding New Features

1. Create Model & Migration
```bash
php artisan make:model FeatureName -m
```

2. Create Controller
```bash
php artisan make:controller FeatureController
```

3. Add Routes in `routes/api.php`

4. Add Tests
```bash
php artisan make:test FeatureTest
php artisan test
```

### Code Standards

- Follow PSR-12 for PHP code style
- Use Laravel conventions
- Write tests for new features
- Comment complex logic
- Use meaningful variable names

## Common Issues & Solutions

### Database Connection Error
- Verify `.env` database credentials
- Ensure MySQL server is running
- Check if database exists

### Payment Initialization Fails
- Verify Paystack keys in `.env`
- Check internet connectivity
- Review Paystack webhook configuration

### Migration Errors
- Clear config cache: `php artisan config:clear`
- Run: `php artisan migrate:fresh --seed`
- Check migration files for errors

## Security Considerations

- Always use HTTPS in production
- Keep dependencies updated
- Use strong passwords
- Implement rate limiting on API
- Validate all user inputs
- Store sensitive data in environment variables
- Use database transactions for payments

## Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit changes (`git commit -m 'Add amazing feature'`)
4. Push to branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## License

MIT License - see LICENSE file for details

## Support

For issues, questions, or suggestions:
- Open GitHub issues
- Contact: support@moscovium.app
- Documentation: https://docs.moscovium.app

## Roadmap

- [ ] Mobile app (React Native)
- [ ] Advanced analytics dashboard
- [ ] AI-powered product recommendations
- [ ] Video product demos
- [ ] Live chat support
- [ ] Multi-currency support
- [ ] Subscription products
- [ ] Seller marketplace tiers

---

**Built with ❤️ for global commerce**

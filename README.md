# Surgical Equipment E-Commerce Website

A complete PHP-based e-commerce platform for selling surgical equipment with special focus on cone equipment and pricing.

## Features

### Customer Features
- ✓ Browse product catalog with detailed descriptions
- ✓ Complete price chart for all products
- ✓ Shopping cart management
- ✓ User registration and login
- ✓ Secure checkout process
- ✓ Order history and tracking
- ✓ Product search and filtering

### Admin Features
- ✓ Dashboard with key metrics
- ✓ Product management (add, edit, delete)
- ✓ Category management
- ✓ Order management and tracking
- ✓ User management and analytics
- ✓ Order details and customer information

### Product Categories
1. **Cone Equipment** - Surgical aspiration cones, cone tips, dual-action cones
2. **Surgical Instruments** - Forceps, retractors, microsuction handpieces
3. **Diagnostic Equipment** - Otoscopes, headlights, ultrasound systems
4. **Protective Equipment** - Gloves, masks, protective suits

## Installation & Setup

### Step 1: Prepare the Environment
- Ensure XAMPP is installed and running
- Place this project in: `C:\xampp\htdocs\SUR\`

### Step 2: Run Database Setup
1. Open your browser and navigate to: `http://localhost/SUR/setup.php`
2. The setup script will:
   - Create a new database named `surgical_equipment`
   - Create all necessary tables (users, products, orders, etc.)
   - Insert 13 sample surgical equipment products
   - Insert 4 product categories
   - Create an admin user account

3. **Admin Credentials:**
   - Email: `admin@surgicalequipment.com`
   - Password: `admin123`

### Step 3: Clean Up
- After setup is complete, **delete** or rename `setup.php` for security

### Step 4: Access the Website
- **Main Website:** http://localhost/SUR/
- **Admin Dashboard:** http://localhost/SUR/admin/ (login with admin credentials)

## Usage Guide

### For Customers

#### Browsing Products
1. Visit the homepage or click "Products" in the navigation
2. Browse all surgical equipment items
3. Click "View Details" to see product specifications

#### Price Chart
1. Click "Price Chart" in the navigation menu
2. View complete pricing for all products
3. See bulk discount and shipping information

#### Shopping
1. Add items to cart from product details page
2. Go to cart to view items and adjust quantities
3. Remove unwanted items or update quantities
4. Click "Proceed to Checkout"

#### Account Management
1. Click "Register" to create a new account
2. Login with your email and password
3. View your order history in "My Orders"
4. Track individual order details

### For Administrators

#### Access Admin Dashboard
1. Login with admin credentials
2. Navigate to: http://localhost/SUR/admin/

#### Manage Products
1. Go to "Manage Products" from dashboard
2. Add new products with:
   - Product name
   - Category
   - Description
   - Price
   - Stock quantity
3. Edit existing products by clicking "Edit"
4. Delete products by clicking "Delete"

#### View Orders
1. Click "View Orders" from dashboard
2. See all customer orders with details
3. Click "View" on any order to see items purchased

#### Manage Categories
1. Go to "Manage Categories"
2. Add new product categories
3. View all categories and product count

#### Manage Users
1. Click "Manage Users" from dashboard
2. View all registered customers
3. See customer statistics (orders, spending)

## Database Structure

### Tables Created

#### users
- `user_id` - Primary key
- `name` - User's full name
- `email` - Unique email address
- `password` - Hashed password
- `created_at` - Account creation timestamp

#### categories
- `category_id` - Primary key
- `name` - Category name
- `description` - Category description
- `active` - Active status

#### products
- `product_id` - Primary key
- `category_id` - Foreign key to categories
- `name` - Product name
- `description` - Product description
- `price` - Unit price
- `stock` - Available quantity
- `active` - Active status
- `created_at` - Creation timestamp

#### orders
- `order_id` - Primary key
- `user_id` - Customer ID (foreign key)
- `total` - Order total amount
- `order_date` - Order timestamp
- `status` - Order status (pending/completed)

#### order_items
- `item_id` - Primary key
- `order_id` - Foreign key to orders
- `product_id` - Foreign key to products
- `quantity` - Item quantity
- `price` - Unit price at time of order

## Sample Data

The setup includes 13 pre-configured surgical equipment products:

### Cone Equipment (4 products)
- Surgical Aspiration Cone ($149.99)
- Cone Tip Applicator Set 10pc ($79.99)
- Dual Action Surgical Cone ($299.99)
- Titanium Surgical Cone ($449.99)

### Surgical Instruments (3 products)
- Precision Forceps Set ($189.99)
- Surgical Retractor Kit ($259.99)
- Microsuction Handpiece ($399.99)

### Diagnostic Equipment (3 products)
- Digital Otoscope ($549.99)
- LED Surgical Headlight ($199.99)
- Portable Ultrasound System ($2499.99)

### Protective Equipment (3 products)
- Medical Gloves Box 100pc ($24.99)
- Surgical Face Masks 50pc ($19.99)
- Full Body Protective Suit ($49.99)

## Pricing Features

### Special Promotions
- **Free Shipping:** Orders over $500
- **Bulk Discount:** 10% off on orders above 50 units
- **Wholesale:** 15% off on orders above 100 units
- **Corporate Accounts:** Custom pricing available

### Payment Information
- Secure payment processing
- Multiple payment method support
- 30-day net terms available for registered businesses

## Security Features

✓ Password hashing with PHP's password_hash()
✓ SQL injection prevention with sanitization
✓ Session-based authentication
✓ Admin access control
✓ Input validation and sanitization

## File Structure

```
SUR/
├── index.php                 # Homepage
├── setup.php                 # Database setup script
├── includes/
│   ├── db_config.php        # Database configuration
│   ├── functions.php        # Reusable functions
│   ├── header.php           # Page header template
│   └── footer.php           # Page footer template
├── pages/
│   ├── products.php         # Product listing
│   ├── product-detail.php   # Product details
│   ├── price-chart.php      # Complete price chart
│   ├── cart.php             # Shopping cart
│   ├── checkout.php         # Checkout process
│   ├── register.php         # User registration
│   ├── login.php            # User login
│   ├── logout.php           # User logout
│   ├── orders.php           # Order history
│   └── order-detail.php     # Order details
├── admin/
│   ├── index.php            # Admin dashboard
│   ├── admin-products.php   # Product management
│   ├── admin-orders.php     # Order management
│   ├── admin-users.php      # User management
│   ├── admin-categories.php # Category management
│   └── order-detail.php     # Admin order details
├── assets/
│   ├── css/
│   │   └── style.css        # Main stylesheet
│   ├── js/
│   │   └── (future)         # JavaScript files
│   └── images/
│       └── (upload area)
├── uploads/                 # Product images
└── README.md               # This file
```

## Customization

### Add New Product
1. Login as admin
2. Go to Admin Dashboard → Manage Products
3. Fill in product details (name, price, stock, category)
4. Click "Add Product"

### Modify Pricing
- Edit product prices in Admin Panel
- Add discounts by creating bulk pricing tiers
- Update shipping costs in checkout page

### Change Product Categories
1. Go to Admin Dashboard → Manage Categories
2. Add new categories for different equipment types
3. Assign products to appropriate categories

## Troubleshooting

### Database Connection Error
- Ensure XAMPP MySQL is running
- Check database configurations in `includes/db_config.php`
- Verify MySQL credentials (default: root user, no password)

### Page Not Found (404)
- Check file paths in navigation links
- Ensure all files are in correct directories
- Clear browser cache and try again

### Admin Access Denied
- Verify you're logged in with admin account
- Check admin email is: `admin@surgicalequipment.com`
- Use password: `admin123` (change after first login recommended)

### Products Not Showing
- Run setup.php again to populate sample data
- Check if products are marked as active in database
- Verify category exists and is active

## Future Enhancements

- [ ] Payment gateway integration (Stripe, PayPal)
- [ ] Email notifications for order confirmations
- [ ] Product image upload functionality
- [ ] Customer reviews and ratings
- [ ] Inventory alerts and low stock notifications
- [ ] Advanced reporting and analytics
- [ ] Mobile app integration
- [ ] Multiple language support
- [ ] Social media integration
- [ ] Advanced search and filtering

## Support

For technical support or questions:
- Email: support@surgicalequipment.com
- Phone: 1-800-SURGERY

## License

This surgical equipment e-commerce platform is provided as-is for licensed medical facilities and authorized distributors.

---

**Last Updated:** April 2024
**Version:** 1.0

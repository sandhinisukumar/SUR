# Database Table Structures - Complete Reference

## Overview
This document describes all the database tables for the Surgical Equipment E-Commerce system.

**Database Name:** `surgical_equipment`

**Total Tables:** 5

**Engine:** InnoDB with UTF-8 encoding

---

## 1. USERS TABLE
**Purpose:** Store customer account information and authentication credentials

### Table Definition
```sql
CREATE TABLE users (
    user_id INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### Column Details
| Column | Type | Constraint | Description |
|--------|------|-----------|-------------|
| `user_id` | INT | PRIMARY KEY, AUTO_INCREMENT | Unique user identifier |
| `name` | VARCHAR(100) | NOT NULL | Customer full name |
| `email` | VARCHAR(100) | UNIQUE, NOT NULL | Unique email address (login) |
| `password` | VARCHAR(255) | NOT NULL | Hashed password (bcrypt) |
| `created_at` | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Account creation date/time |

### Indexes
- PRIMARY KEY: user_id
- UNIQUE: email
- INDEX: idx_email (for fast email lookups)
- INDEX: idx_created_at (for reporting)

### Sample Data
```sql
INSERT INTO users (name, email, password) VALUES 
('Test Customer', 'customer@example.com', '$2y$10$...');
```

### Relationships
- **One-to-Many:** One user can place multiple orders

---

## 2. CATEGORIES TABLE
**Purpose:** Store product category information

### Table Definition
```sql
CREATE TABLE categories (
    category_id INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    active INT DEFAULT 1
);
```

### Column Details
| Column | Type | Constraint | Description |
|--------|------|-----------|-------------|
| `category_id` | INT | PRIMARY KEY, AUTO_INCREMENT | Unique category identifier |
| `name` | VARCHAR(100) | NOT NULL | Category name |
| `description` | TEXT | | Category description and details |
| `active` | INT | DEFAULT 1 | 1 = active, 0 = inactive |

### Indexes
- PRIMARY KEY: category_id
- INDEX: idx_active (for filtering active categories)
- INDEX: idx_name (for category searches)

### Sample Data
```sql
INSERT INTO categories (name, description, active) VALUES 
('Cone Equipment', 'Surgical cone and aspiration equipment', 1),
('Surgical Instruments', 'Precision surgical instruments', 1),
('Diagnostic Equipment', 'Medical diagnostic devices', 1),
('Protective Equipment', 'Gloves, masks, and protective gear', 1);
```

### Relationships
- **One-to-Many:** One category contains many products

---

## 3. PRODUCTS TABLE
**Purpose:** Store surgical equipment product inventory

### Table Definition
```sql
CREATE TABLE products (
    product_id INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
    category_id INT NOT NULL,
    name VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    stock INT DEFAULT 0,
    active INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (category_id) REFERENCES categories(category_id)
);
```

### Column Details
| Column | Type | Constraint | Description |
|--------|------|-----------|-------------|
| `product_id` | INT | PRIMARY KEY, AUTO_INCREMENT | Unique product identifier |
| `category_id` | INT | FOREIGN KEY, NOT NULL | Category this product belongs to |
| `name` | VARCHAR(200) | NOT NULL | Product name/title |
| `description` | TEXT | NOT NULL | Detailed product description |
| `price` | DECIMAL(10, 2) | NOT NULL | Unit price in USD (max: 99999.99) |
| `stock` | INT | DEFAULT 0 | Available quantity |
| `active` | INT | DEFAULT 1 | 1 = active, 0 = inactive/archived |
| `created_at` | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Product creation date |

### Indexes
- PRIMARY KEY: product_id
- FOREIGN KEY: category_id
- INDEX: idx_category_id (for fast category lookups)
- INDEX: idx_active (for filtering active products)
- INDEX: idx_price (for price-based filtering)
- INDEX: idx_created_at (for sorting by date)

### Sample Data
```sql
INSERT INTO products (category_id, name, description, price, stock, active) VALUES 
(1, 'Surgical Aspiration Cone', 'High-precision surgical aspiration cone...', 149.99, 50, 1);
```

### Relationships
- **Many-to-One:** Many products belong to one category
- **One-to-Many:** One product appears in many orders

---

## 4. ORDERS TABLE
**Purpose:** Store customer order records

### Table Definition
```sql
CREATE TABLE orders (
    order_id INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
    user_id INT NOT NULL,
    total DECIMAL(10, 2) NOT NULL,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status VARCHAR(50) DEFAULT 'pending',
    
    FOREIGN KEY (user_id) REFERENCES users(user_id)
);
```

### Column Details
| Column | Type | Constraint | Description |
|--------|------|-----------|-------------|
| `order_id` | INT | PRIMARY KEY, AUTO_INCREMENT | Unique order identifier |
| `user_id` | INT | FOREIGN KEY, NOT NULL | Customer who placed the order |
| `total` | DECIMAL(10, 2) | NOT NULL | Total order amount (USD) |
| `order_date` | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | When order was placed |
| `status` | VARCHAR(50) | DEFAULT 'pending' | Order status: pending, processing, completed, cancelled |

### Indexes
- PRIMARY KEY: order_id
- FOREIGN KEY: user_id
- INDEX: idx_user_id (for customer orders)
- INDEX: idx_order_date (for date-based queries)
- INDEX: idx_status (for status filtering)

### Valid Status Values
- `pending` - Order received, not yet processed
- `processing` - Order being prepared
- `completed` - Order fulfilled and shipped
- `cancelled` - Order cancelled by customer or administrator

### Sample Data
```sql
INSERT INTO orders (user_id, total, status) VALUES 
(1, 299.99, 'completed');
```

### Relationships
- **Many-to-One:** Many orders from one user
- **One-to-Many:** One order contains many line items

---

## 5. ORDER_ITEMS TABLE
**Purpose:** Store individual items in each order with pricing snapshot

### Table Definition
```sql
CREATE TABLE order_items (
    item_id INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    
    FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(product_id)
);
```

### Column Details
| Column | Type | Constraint | Description |
|--------|------|-----------|-------------|
| `item_id` | INT | PRIMARY KEY, AUTO_INCREMENT | Unique item identifier |
| `order_id` | INT | FOREIGN KEY, NOT NULL | Which order this item belongs to |
| `product_id` | INT | FOREIGN KEY, NOT NULL | Product reference |
| `quantity` | INT | NOT NULL | Number of units ordered |
| `price` | DECIMAL(10, 2) | NOT NULL | Unit price at time of order (snapshot) |

### Indexes
- PRIMARY KEY: item_id
- FOREIGN KEY: order_id (WITH CASCADE DELETE)
- FOREIGN KEY: product_id
- INDEX: idx_order_id (for order details)
- INDEX: idx_product_id (for product analytics)

### Important Notes
- **Cascading Delete:** When an order is deleted, all its items are automatically deleted
- **Price Snapshot:** The `price` field stores the price at the time of order, separate from current product price
- This allows accurate order history even if product prices change

### Sample Data
```sql
INSERT INTO order_items (order_id, product_id, quantity, price) VALUES 
(1, 1, 2, 149.99);  -- Order 1 has 2 units of product 1
```

### Relationships
- **Many-to-One:** Many items in one order
- **Many-to-One:** Many items can reference same product (across different orders)

---

## Entity Relationship Diagram

```
┌─────────────┐
│   USERS     │
├─────────────┤
│ user_id (PK)│
│ name        │ 1 ├─────────┐
│ email       │   │         │
│ password    │   │         │
│ created_at  │   │ (Many)  │
└─────────────┘   │         │
                  │ (1)     │
              ┌───────────────────┐
              │     ORDERS        │
              ├───────────────────┤
              │ order_id (PK)     │
              │ user_id (FK) ─────┘
              │ total             │ 1 ├─────────┐
              │ order_date        │   │         │
              │ status            │   │ (Many)  │
              └───────────────────┘   │         │
                                      │ (1)     │
                                  ┌──────────────────────┐
                                  │   ORDER_ITEMS       │
                                  ├──────────────────────┤
                                  │ item_id (PK)        │
                                  │ order_id (FK) ──────┘
                                  │ product_id (FK) ─┐
                                  │ quantity         │
                                  │ price            │
                                  └──────────────────────┘
                                      (Many) │
                                            │
                                      ┌─────┴──────────┐
                                      │ (1)            │
                              ┌──────────────────┐
                              │    PRODUCTS      │
                              ├──────────────────┤
                              │ product_id (PK)  │
                              │ category_id (FK) │
                              │ name             │
                              │ description      │
                              │ price            │
                              │ stock            │
                              │ active           │
                              │ created_at       │
                              └──────────────────┴─┐
                                                   │
                                            ┌──────┴──────────┐
                                            │ (Many)          │
                                        ┌──────────────┐
                                        │  CATEGORIES  │
                                        ├──────────────┤
                                        │category_id(PK)│
                                        │ name         │
                                        │ description  │
                                        │ active       │
                                        └──────────────┘
```

---

## Database Relationships

### One-to-Many Relationships
1. **CATEGORIES → PRODUCTS**
   - One category has many products
   - Delete category: Products should be handled carefully (foreign key prevents orphaning)

2. **USERS → ORDERS**
   - One user places many orders
   - Lookup: `SELECT * FROM orders WHERE user_id = X`

3. **ORDERS → ORDER_ITEMS**
   - One order contains many line items
   - Delete order: All items cascade and are deleted automatically

### Many-to-Many Relationships (via ORDER_ITEMS)
- **PRODUCTS ↔ ORDERS**
  - Products appear in many orders
  - Orders contain products
  - Junction table: order_items

---

## Constraints & Rules

### Referential Integrity
- ✓ Foreign key on products.category_id → categories.category_id
- ✓ Foreign key on orders.user_id → users.user_id
- ✓ Foreign key on order_items.order_id → orders.order_id (CASCADE DELETE)
- ✓ Foreign key on order_items.product_id → products.product_id

### Uniqueness Constraints
- ✓ user_id: PRIMARY KEY (unique)
- ✓ email: UNIQUE (no duplicate accounts)
- ✓ category_id: PRIMARY KEY (unique)
- ✓ product_id: PRIMARY KEY (unique)
- ✓ order_id: PRIMARY KEY (unique)
- ✓ item_id: PRIMARY KEY (unique)

### Not Null Constraints
- ✓ All required fields marked NOT NULL
- ✓ Optional fields (like category description) allow NULL

---

## Performance Considerations

### Indexed Columns for Speed
```sql
-- USERS
INDEX idx_email (email)           -- Fast login lookup
INDEX idx_created_at (created_at) -- Reporting

-- CATEGORIES
INDEX idx_active (active)         -- Filter active categories
INDEX idx_name (name)             -- Category search

-- PRODUCTS
INDEX idx_category_id (category_id)  -- Category browsing
INDEX idx_active (active)            -- Show active products
INDEX idx_price (price)              -- Price filtering
INDEX idx_created_at (created_at)    -- Sort by date

-- ORDERS
INDEX idx_user_id (user_id)         -- Customer orders
INDEX idx_order_date (order_date)   -- Date range queries
INDEX idx_status (status)           -- Status filtering

-- ORDER_ITEMS
INDEX idx_order_id (order_id)       -- Order details
INDEX idx_product_id (product_id)   -- Product analytics
```

### Query Performance Tips
1. Always use WHERE clause with indexed columns
2. Use ORDER BY on indexed columns for speed
3. FOREIGN KEY lookups use indexes automatically
4. Consider caching frequently accessed categories/products

---

## Data Types Explanation

### INT
- Product IDs, User IDs, Quantities
- Range: -2,147,483,648 to 2,147,483,647
- Good for counts and identifiers

### VARCHAR(n)
- Names, emails, descriptions (variable length text)
- No wasted space
- Examples: VARCHAR(100) for names, VARCHAR(255) for passwords

### DECIMAL(10, 2)
- Currency amounts, prices
- First number = total digits (max 99999.99)
- Second number = decimal places (2 for USD cents)
- Example: 1299.99, 19.99, 2499.99

### TEXT
- Long descriptions, product details
- Unlimited length (up to 65KB in practice)
- Uses more resources than VARCHAR

### TIMESTAMP
- Automatic date/time recording
- DEFAULT CURRENT_TIMESTAMP = auto-populated on insert
- Useful for audit trails and sorting

---

## Backup & Restoration

### Export Database Schema
```bash
mysqldump -u root -p surgical_equipment > backup.sql
```

### Import Database Schema
```bash
mysql -u root -p surgical_equipment < backup.sql
```

### Export Data Only
```bash
mysqldump -u root -p surgical_equipment --no-create-info > data.sql
```

---

## File Locations

**Schema File:** `/database/schema.sql`
- Contains CREATE TABLE statements
- Run this to create empty database

**Sample Data File:** `/database/sample_data.sql`
- Contains INSERT statements
- Run after schema to populate test data

**This Documentation:** Database structure reference

---

## Quick Reference

### Create Database and Tables
```bash
# In MySQL:
CREATE DATABASE surgical_equipment;
USE surgical_equipment;
\. /path/to/database/schema.sql
\. /path/to/database/sample_data.sql
```

### Useful Queries

#### View all tables
```sql
SHOW TABLES;
DESCRIBE users;
DESCRIBE categories;
DESCRIBE products;
DESCRIBE orders;
DESCRIBE order_items;
```

#### Check table sizes
```sql
SELECT table_name, ROUND(((data_length + index_length) / 1024 / 1024), 2) AS size_mb
FROM information_schema.TABLES
WHERE table_schema = 'surgical_equipment';
```

#### Count total records
```sql
SELECT 
    (SELECT COUNT(*) FROM users) as user_count,
    (SELECT COUNT(*) FROM categories) as category_count,
    (SELECT COUNT(*) FROM products) as product_count,
    (SELECT COUNT(*) FROM orders) as order_count,
    (SELECT COUNT(*) FROM order_items) as order_item_count;
```

---

**Database Version:** 1.0
**Last Updated:** April 2024
**Status:** Production Ready

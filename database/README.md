# Database Documentation Index

## Quick Navigation

This folder contains complete database documentation and SQL files for the Surgical Equipment E-Commerce system.

---

## 📄 Files Included

### 1. **schema.sql** - Database Schema (CREATE TABLE statements)
   - **Purpose:** Initial database structure setup
   - **Contains:** 5 CREATE TABLE statements with all columns, constraints, and indexes
   - **Use:** Run this FIRST to create empty database tables
   - **Size:** ~300 lines
   - **SQL Complexity:** Intermediate

   **Tables Created:**
   - users
   - categories
   - products
   - orders
   - order_items

### 2. **sample_data.sql** - Sample Data (INSERT statements)
   - **Purpose:** Populate database with test data
   - **Contains:** 4 categories, 13 products, 1 admin user
   - **Use:** Run this SECOND after schema.sql
   - **Size:** ~100 lines
   - **Data Points:** 18 records total

   **Sample Data:**
   - 4 Product categories
   - 13 Surgical equipment products ($19.99 - $2,499.99)
   - Admin user for testing

### 3. **TABLE_STRUCTURES.md** - Complete Table Reference (This document)
   - **Purpose:** Detailed documentation of all tables
   - **Contains:** Column definitions, data types, constraints, relationships
   - **Use:** Reference guide during development
   - **Size:** ~500 lines (comprehensive)

   **Includes:**
   - Column-by-column descriptions
   - Data type explanations
   - Entity Relationship Diagram (ERD)
   - Index information
   - Sample queries
   - Performance tips

### 4. **QUERY_REFERENCE.sql** - Common SQL Queries
   - **Purpose:** Ready-to-use SQL queries for common operations
   - **Contains:** 40+ practical queries
   - **Use:** Copy and paste queries as needed
   - **Size:** ~400 lines

   **Query Categories:**
   - Reporting & Analytics
   - Customer Analysis
   - Product Management
   - Order Management
   - Data Validation
   - Performance Testing

### 5. **DATABASE_SETUP.txt** - Setup Instructions
   - **Purpose:** Step-by-step setup guide
   - **Use:** First-time database installation
   - **Format:** Plain text instructions

---

## 🚀 Setup Instructions

### Step 1: Create Database
```bash
mysql -u root -p -e "CREATE DATABASE surgical_equipment;"
```

### Step 2: Run Schema
```bash
mysql -u root -p surgical_equipment < schema.sql
```

### Step 3: Load Sample Data
```bash
mysql -u root -p surgical_equipment < sample_data.sql
```

### Verify Installation
```bash
mysql -u root -p surgical_equipment -e "SHOW TABLES; SELECT COUNT(*) FROM products;"
```

---

## 📊 Database Overview

### Database Name
`surgical_equipment`

### Tables (5 Total)
| Table | Purpose | Records |
|-------|---------|---------|
| users | Customer accounts | 1 (admin) |
| categories | Product categories | 4 |
| products | Inventory | 13 |
| orders | Order records | 0 (ready) |
| order_items | Order line items | 0 (ready) |

### Storage Engine
- **InnoDB** - For foreign key support and transactions
- **Charset:** UTF-8mb4 - Full Unicode support
- **Collation:** utf8mb4_unicode_ci - Case-insensitive

### Key Features
✓ Full referential integrity with foreign keys
✓ Cascading deletes on order_items
✓ Optimized indexes for performance
✓ Timestamp automation
✓ Unique constraints on email
✓ Supports soft deletes (active flag)

---

## 🔍 Table Relationships

```
users (1) ─────── (Many) orders
  ↓                        ↓
  │                   (1)  (Many)
  │                   │
  │              order_items
  │                   ↑
  │              (Many) (1)
  │                   │
  └──────────────→ products (Many) ←─── (1) categories
```

---

## 💾 Column Reference

### Users Table
- user_id (INT, PK)
- name (VARCHAR 100)
- email (VARCHAR 100, UNIQUE)
- password (VARCHAR 255)
- created_at (TIMESTAMP)

### Categories Table
- category_id (INT, PK)
- name (VARCHAR 100)
- description (TEXT)
- active (INT, default 1)

### Products Table
- product_id (INT, PK)
- category_id (INT, FK)
- name (VARCHAR 200)
- description (TEXT)
- price (DECIMAL 10,2)
- stock (INT, default 0)
- active (INT, default 1)
- created_at (TIMESTAMP)

### Orders Table
- order_id (INT, PK)
- user_id (INT, FK)
- total (DECIMAL 10,2)
- order_date (TIMESTAMP)
- status (VARCHAR 50)

### Order_Items Table
- item_id (INT, PK)
- order_id (INT, FK, CASCADE DELETE)
- product_id (INT, FK)
- quantity (INT)
- price (DECIMAL 10,2)

---

## 📈 Data Statistics

### Sample Data Included
- **Users:** 1 admin account
- **Categories:** 4 product types
- **Products:** 13 items across all categories
- **Stock:** 815 total units
- **Price Range:** $19.99 - $2,499.99

### By Category
1. **Cone Equipment** (4 products) - $79.99 to $449.99
2. **Surgical Instruments** (3 products) - $189.99 to $399.99
3. **Diagnostic Equipment** (3 products) - $199.99 to $2,499.99
4. **Protective Equipment** (3 products) - $19.99 to $49.99

### By Price Range
- Budget ($0-$50): 3 items
- Mid-Range ($50-$200): 4 items
- Premium ($200-$500): 4 items
- Luxury ($500+): 2 items

---

## 🔐 Default Admin Credentials

After running sample_data.sql:

**Login:**
- Email: admin@surgicalequipment.com
- Password: admin123

**Location:** http://localhost/SUR/admin/

---

## 🛠️ Common Tasks

### View Table Structure
```sql
DESCRIBE table_name;
SHOW COLUMNS FROM table_name;
```

### Create Backup
```bash
mysqldump -u root -p surgical_equipment > backup.sql
```

### Restore Backup
```bash
mysql -u root -p surgical_equipment < backup.sql
```

### Export Data Only
```bash
mysqldump -u root -p surgical_equipment --no-create-info > data_only.sql
```

### Drop and Recreate Database
```sql
DROP DATABASE surgical_equipment;
CREATE DATABASE surgical_equipment;
USE surgical_equipment;
SOURCE schema.sql;
SOURCE sample_data.sql;
```

---

## 📋 Useful Queries

### Count All Records
```sql
SELECT 
    (SELECT COUNT(*) FROM users) as users,
    (SELECT COUNT(*) FROM categories) as categories,
    (SELECT COUNT(*) FROM products) as products,
    (SELECT COUNT(*) FROM orders) as orders,
    (SELECT COUNT(*) FROM order_items) as order_items;
```

### View All Products
```sql
SELECT p.*, c.name as category_name
FROM products p
JOIN categories c ON p.category_id = c.category_id;
```

### Total Inventory Value
```sql
SELECT SUM(stock * price) as inventory_value
FROM products;
```

### Orders Summary
```sql
SELECT 
    COUNT(*) as total_orders,
    SUM(total) as total_revenue,
    AVG(total) as avg_order
FROM orders
WHERE status = 'completed';
```

---

## ⚠️ Important Notes

### Before Modifying Schema
- Always backup your database first
- Test changes on a development copy
- Never modify schema in production without backup

### Data Integrity
- Foreign keys enforce referential integrity
- Cannot delete categories with products
- Cannot delete products from completed orders
- Order items cascade delete with orders

### Performance
- All frequently-queried columns are indexed
- Use WHERE clause with indexed columns
- Avoid SELECT * in production queries
- Consider pagination for large result sets

### Security
- Passwords are hashed before storage
- Email addresses are unique
- Use parameterized queries in code
- Never store sensitive data in plain text

---

## 🔧 Troubleshooting

### "Unknown database" Error
```bash
# Create database first
mysql -u root -p -e "CREATE DATABASE surgical_equipment;"
```

### "Access denied for user" Error
```bash
# Check credentials in db_config.php
# Default: user=root, password=(empty), host=localhost
```

### "Foreign key constraint fails"
- Ensure parent records exist before inserting
- Delete child records before parent
- Check CASCADE DELETE settings

### "Duplicate entry for key 'email'"
- Email must be unique per user
- Remove duplicate before retrying

---

## 📚 File Locations

```
SUR/
├── database/
│   ├── schema.sql                  ← CREATE TABLE statements
│   ├── sample_data.sql             ← INSERT statements
│   ├── QUERY_REFERENCE.sql         ← Common queries
│   ├── TABLE_STRUCTURES.md         ← This detailed guide
│   └── DATABASE_SETUP.txt          ← Setup instructions
│
├── includes/
│   ├── db_config.php               ← Connection settings
│   └── functions.php               ← Database functions
│
└── setup.php                        ← Automated setup script
```

---

## 🎯 Next Steps

### 1. Initial Setup
- [ ] Run schema.sql
- [ ] Run sample_data.sql
- [ ] Verify with COUNT queries

### 2. PHP Integration
- [ ] Check includes/db_config.php settings
- [ ] Test database connection
- [ ] Run website setup.php

### 3. Testing
- [ ] Create test user account
- [ ] Add products to cart
- [ ] Place test order
- [ ] Verify data in database

### 4. Production
- [ ] Backup database
- [ ] Create production user
- [ ] Configure backups
- [ ] Monitor performance

---

## 📞 Support Resources

### Database Documentation
- MySQL Official: https://dev.mysql.com/doc/
- InnoDB Guide: https://dev.mysql.com/doc/mysql-in-doc/

### Related Files
- README.md - Project overview
- DATABASE_FIX.txt - Error handling
- URL_REFERENCE.txt - App URLs

### Quick Help
- Check database logs: `tail -f /var/log/mysql/error.log`
- Test connection: `mysql -u root -p`
- List databases: `SHOW DATABASES;`
- Use database: `USE surgical_equipment;`
- Show tables: `SHOW TABLES;`

---

## ✅ Checklist

- [ ] Database created
- [ ] Schema applied
- [ ] Sample data loaded
- [ ] Admin account verified
- [ ] PHP connection working
- [ ] Website loads
- [ ] Can create users
- [ ] Can add products
- [ ] Can place orders
- [ ] Database backed up

---

**Database Version:** 1.0  
**Last Updated:** April 2024  
**Status:** Ready for Production  

For detailed information on any specific table, see **TABLE_STRUCTURES.md**  
For ready-to-use queries, see **QUERY_REFERENCE.sql**  
For setup steps, see **DATABASE_SETUP.txt**

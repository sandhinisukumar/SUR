# Order Tracking System - Implementation Guide

## Feature Overview
A complete order tracking system where:
- Users can view real-time order status with visual timeline
- Admins can update order statuses: Pending → Processing → Dispatched → Shipped → Delivered
- Each status change is timestamped and tracked
- Tracking numbers can be added for shipments

---

## Database Schema

### New Columns Added to `orders` table:
- `dispatched_at` - TIMESTAMP: When order was dispatched
- `shipped_at` - TIMESTAMP: When order was shipped  
- `delivered_at` - TIMESTAMP: When order was delivered
- `tracking_number` - VARCHAR(100): Tracking/shipment number
- `updated_at` - TIMESTAMP: Last status update time

### New Table: `order_tracking`
Tracks complete history of status changes:
- `tracking_id` - Primary key
- `order_id` - Foreign key to orders
- `status` - Current status value
- `status_date` - When status was changed
- `notes` - Admin notes about the status
- `updated_by` - Admin who made the update

---

## User-Facing Features

### 1. Order Tracking Page (`pages/order-tracking.php`)
**Features:**
- Visual timeline showing order progression
- Status icons and dates for each stage
- Current status highlighting
- Color-coded status badges
- Real-time status history with notes
- Complete order items summary
- Tracking number display (if available)

**URL:** `http://localhost/SUR/pages/order-tracking.php?order_id=X`

### 2. Updated My Orders Page (`pages/orders.php`)
**Changes:**
- Added status badges for each order (colored, with icons)
- New "Track" button linking to tracking page
- Better status visualization with emojis
- Quick access to order tracking

---

## Admin Features

### Admin Order Tracking Management (`admin/admin-order-tracking.php`)

**Features:**
- Dashboard showing all orders
- Status filter tabs (Pending, Shipped, Delivered, etc.)
- Order details with customer info
- Quick-update modal for each order
- Add tracking numbers for shipments
- Add notes with each status update
- Timestamp tracking for all changes

**Admin Actions:**
1. View all orders in a table
2. Click "Update Status" button on any order
3. Select new status from dropdown
4. Add optional tracking number
5. Add optional status notes
6. Save changes

**Status Progression:**
- ⏳ Pending → ⚙️ Processing → 📦 Dispatched → 🚚 Shipped → ✓ Delivered
- Or cancel at any stage: ✗ Cancelled

---

## Navigation Updates

### Admin Menu
New menu item added:
- **📍 Order Tracking** - Link to `admin/admin-order-tracking.php`

### User Menu (My Orders)
Enhanced with:
- Track button on each order
- Better status display
- Color-coded status badges

---

## Status Workflow

### Status Definitions:
1. **Pending** (⏳) - Order placed, awaiting processing
2. **Processing** (⚙️) - Order is being prepared
3. **Dispatched** (📦) - Order has left warehouse
4. **Shipped** (🚚) - Order is in transit
5. **Delivered** (✓) - Order received by customer
6. **Cancelled** (✗) - Order cancelled

### Timeline Features:
- Status automatically timestamped when changed
- First time reaching status is recorded in dedicated columns
- Complete history maintained in tracking table
- Admin notes preserved for each status change
- Update timestamps recorded for audit trail

---

## Key Files Created/Modified

### New Files:
1. `admin/admin-order-tracking.php` - Admin tracking management
2. `pages/order-tracking.php` - User tracking page
3. `database/migration_order_tracking.sql` - Database schema updates

### Modified Files:
1. `pages/orders.php` - Enhanced with tracking links
2. `includes/header.php` - Added admin menu link

### Database Changes:
1. Added 5 columns to `orders` table
2. Created `order_tracking` history table

---

## Usage Instructions

### For Customers:
1. Go to "My Orders" page
2. Click the 📍 **Track** button on any order
3. View complete delivery timeline
4. See tracking number (if available)
5. View status update history

### For Admins:
1. Go to Admin Panel → 📍 **Order Tracking**
2. Select order to update
3. Click **Update Status** button
4. Choose new status
5. Add tracking number (optional)
6. Add status notes (optional)
7. Click **Update Status** to save

---

## Visual Elements

### User Timeline:
```
⏳ Order Placed
    ↓ (green line)
⚙️ Processing  
    ↓ (green line)
📦 Dispatched
    ↓ (green line)
🚚 Shipped
    ↓ (green line)
✓ Delivered
```

### Status Badges (Color-Coded):
- Pending - Yellow
- Processing - Light Blue
- Dispatched - Blue
- Shipped - Green
- Delivered - Green
- Cancelled - Red

---

## Features Benefits

✅ **Better Customer Experience:**
- Real-time order visibility
- Professional tracking experience
- Peace of mind about deliveries

✅ **Improved Admin Efficiency:**
- One-click status updates
- Tracking number management
- Complete audit trail
- Status history logs

✅ **Professional System:**
- Timestamps on all updates
- Notes for customer communication
- Color-coded visual status
- Timeline visualization

---

## Technical Details

### Database Migrations:
Run this SQL to set up the tracking system:
```sql
ALTER TABLE orders ADD COLUMN IF NOT EXISTS dispatched_at TIMESTAMP NULL;
ALTER TABLE orders ADD COLUMN IF NOT EXISTS shipped_at TIMESTAMP NULL;
ALTER TABLE orders ADD COLUMN IF NOT EXISTS delivered_at TIMESTAMP NULL;
ALTER TABLE orders ADD COLUMN IF NOT EXISTS tracking_number VARCHAR(100) NULL;
ALTER TABLE orders ADD COLUMN IF NOT EXISTS updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP;

CREATE TABLE IF NOT EXISTS order_tracking (
    tracking_id INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
    order_id INT NOT NULL,
    status VARCHAR(50) NOT NULL,
    status_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    notes TEXT,
    updated_by INT,
    FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE,
    FOREIGN KEY (updated_by) REFERENCES users(user_id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### Auto-Implementation:
Both user and admin pages automatically create tables/columns if they don't exist on first load.

---

## Future Enhancements

Possible additions:
- Email notifications when status changes
- SMS alerts for delivery
- Estimated delivery date calculation
- Integration with external shipping APIs
- Bulk status updates
- Export tracking reports

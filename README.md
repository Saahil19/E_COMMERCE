# Smart E-Commerce Business Management System

## Project Overview
This is a comprehensive DBMS mini/major project designed to manage an e-commerce business. It features a dual-user interface for administrators (business owners) and customers (shoppers).

### Problem Statement
Traditional manual inventory and order management is error-prone and inefficient. This system automates stock tracking, order processing, and product catalog management.

### Users
1.  **Admin**: Can manage products (Add/Edit/Delete), view orders, and monitor inventory levels.
2.  **Customer**: Can view available products, place orders, and receive confirmation.

### Features
- **Product Management**: CRUD operations for products.
- **Inventory Control**: Real-time stock updates using Database Triggers.
- **Order Processing**: Detailed order placement and tracking.
- **Low Stock Alerts**: Visual indicators for restocking needs.
- **Responsive Design**: Clean and simple UI for all devices.

## Folder & File Structure

```
/DBMS_project
├── /database
│   └── ecommerce_db.sql        # Database Schema and Sample Data (Import this!)
├── /public
│   └── /images                 # Product images
├── /admin                      # Admin Panel
│   ├── login.php               # Admin Login
│   ├── index.php               # Dashboard
│   ├── products.php            # Product List
│   ├── add_product.php         # Add Product Form
│   ├── edit_product.php        # Edit Product Logic (Optional/Included in Products)
│   ├── delete_product.php      # Delete Product Logic
│   ├── inventory.php           # Inventory Management
│   ├── orders.php              # View Orders List
│   ├── order_details.php       # View Order Details
│   └── logout.php              # Logout Script
├── /customer                   # Customer/Public Facade
│   ├── index.php               # Product Catalog (Home Page)
│   ├── order.php               # Order Placement Form
│   └── order_success.php       # Order Confirmation
├── /includes                   # Helper Files
│   └── db_connect.php          # Database Connection
├── /assets
│   └── /css
│       └── style.css           # Main Stylesheet
├── PROJECT_EXECUTION_GUIDE.md  # How to Run
├── VIVA_PREPARATION.md         # Questions & Answers
└── README.md                   # This file
```

## Technologies Used
- **Frontend**: HTML5, CSS3 (No Frameworks)
- **Backend**: Core PHP (Procedural Style)
- **Database**: MySQL (Relational Schema)
- **Server**: Apache (via XAMPP)

## How to Run
Please refer to `PROJECT_EXECUTION_GUIDE.md` for detailed instructions.

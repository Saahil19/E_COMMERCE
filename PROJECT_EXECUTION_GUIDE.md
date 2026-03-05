# Project Execution Guide
## Smart E-Commerce Business Management System

### 1. Prerequisites
- **XAMPP** (or WAMP/MAMP) installed.
- **Web Browser** (Chrome, Firefox, etc.).

### 2. Installation Steps
1.  **Move the Folder**: 
    - Copy the entire `DBMS_project` folder to your XAMPP `htdocs` directory.
    - Example path: `C:\xampp\htdocs\DBMS_project`.

2.  **Start Server**:
    - Open XAMPP Control Panel.
    - Start **Apache** and **MySQL**.

3.  **Setup Database**:
    - Open your browser and go to `http://localhost/phpmyadmin`.
    - Click **Check "Import"** tab.
    - Click **Choose File** and select `database/ecommerce_db.sql` from the project folder.
    - Click **Go** at the bottom.
    - This will create the `ecommerce_db` database, tables, and insert sample data.

### 3. Running the Project
#### Admin Panel
- **URL**: `http://localhost/DBMS_project/admin/login.php`
- **Username**: `admin`
- **Password**: `admin123`
- Use this to add products, view orders, and manage stock.

#### Customer Site
- **URL**: `http://localhost/DBMS_project/customer/index.php`
- Browse products and place mock orders.

### 4. Testing Features
1.  **Login as Admin**: Verify dashboard loads.
2.  **Add Product**: Go to "Manage Products" -> "Add New Product". Upload an image and set stock to 10.
3.  **Place Order**: 
    - Open Customer Site in a simplified window (Incognito).
    - Select the product you just added.
    - Order Quantity: 5.
    - Submit Order.
4.  **Verify Stock Reduction**:
    - Go back to Admin Panel -> Inventory.
    - Stock should now be 5 (10 - 5).
    - This confirms the **Database Trigger** is working.
5.  **Low Stock Alert**:
    - Manage the product again and set stock to 2.
    - Verify it shows "Low Stock" in the dashboard or inventory list.

### 5. Troubleshooting
- **Database Connection Error**: separate Check `includes/db_connect.php`. Ensure username is 'root' and password is '' (empty) for default XAMPP.
- **Image Upload Issues**: Ensure `public/images` folder exists and has write permissions.

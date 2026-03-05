# Viva Preparation API
## Smart E-Commerce Business Management System

### Q1: What is the purpose of this project?
**A**: To build a web-based managing system for an e-commerce business that handles products, orders, and inventory efficiently using a relational database.

### Q2: Explain the Database Schema.
**A**: We use a relational model with 4 main tables:
- **Users**: Stores admin credentials.
- **Products**: details of items (Name, Price, Stock).
- **Orders**: Customer and transaction info.
- **Order_Items**: Junction table establishing a **Many-to-Many** relationship between Orders and Products (One order can have many products; One product can be in many orders).

### Q3: What Normalization form did you use?
**A**: The database is normalized up to **3rd Normal Form (3NF)**.
- **1NF**: All columns are atomic (no comma-separated lists).
- **2NF**: All non-key attributes depend on the *entire* primary key (handled by `order_items` having a composite concept or unique ID).
- **3NF**: No transitive dependencies (e.g., Customer Address is in `Orders` because it depends on the specific Order context, not just a customer ID if we treat them as guests).

### Q4: Explain the Trigger used.
**A**: 
- **Trigger Name**: `after_order_item_insert`
- **Event**: `AFTER INSERT` on `order_items` table.
- **Logic**: When a new item is added to an order, the trigger automatically subtracts the ordered quantity from the `products` table's `stock` column.
- **Why?**: Ensures data integrity. The application doesn't need to run a separate UPDATE query; the database handles it atomically.

### Q5: What is a Foreign Key? Give an example in your project.
**A**: A Foreign Key connects two tables.
- Example: `order_items.order_id` references `orders.id`.
- Constraint: `ON DELETE CASCADE` ensures if an Order is deleted, its Items are also deleted to prevent orphan records.

### Q6: How does data flow in your project?
**A**: 
1.  **Frontend (HTML Form)** collects user input (e.g., Order details).
2.  **Backend (PHP)** captures this data (`$_POST`) and validates it (Stock check).
3.  **SQL Query** (`INSERT`) sends data to MySQL Database.
4.  **Database** executes the query and triggers any internal logic (Stock update).
5.  **Feedback** is sent back to UI (Success message).

### Q7: Why use PHP and MySQL?
**A**: PHP is a server-side scripting language designed for web development, and MySQL is a reliable RDBMS. They integrate natively, are open-source, and ideal for handling structured data like orders and inventory.

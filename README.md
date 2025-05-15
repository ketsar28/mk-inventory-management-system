# 📦 MK Inventaris - Inventory Management System

A modern, responsive web-based inventory management system built with PHP and MySQL. This application helps businesses efficiently track and manage their inventory items with a user-friendly interface.

## ✨ Features

- **📊 Responsive Data Table** - Clean display of inventory data using DataTables
- **🔄 CRUD Operations:**
  - Add new inventory items
  - Edit existing items
  - Delete items
  - Increase/decrease item quantities
- **📈 Dashboard Stats** - View total items, item types, and inventory value
- **🔍 Search and Filter** - Quickly find items in your inventory
- **📤 Export Functionality:**
  - Export to Excel
  - Export to PDF
  - Print inventory data
- **🎨 Modern UI** - Clean interface built with Bootstrap 4
- **📱 Mobile Responsive** - Works seamlessly on desktop and mobile devices
- **🚦 Status Tracking** - Monitor availability status of each item

## 🧰 Technologies Used

- **Backend:** PHP 7.4+
- **Database:** MySQL
- **Frontend:**
  - HTML5, CSS3, JavaScript
  - Bootstrap 4
  - jQuery
- **Libraries:**
  - DataTables (with Buttons extension)
  - FontAwesome Icons
  - SweetAlert2 for notifications

## 🔧 Installation

1. **Clone or download** this repository to your web server directory
2. **Create a MySQL database** named `db_inventory` (or your preferred name)
3. **Import the database structure:**
   - Import `database/tb_inventory.sql` using phpMyAdmin or MySQL command line
   - Or navigate to `database/init_db.php` through your browser to set up the database automatically
4. **Configure database connection:**
   - Open `includes/config.php`
   - Update the database credentials:
     ```php
     $server = "localhost";
     $username = "your_username";
     $password = "your_password";
     $database = "db_inventory";
     ```
5. **Access the application** through your web browser

## 🗃️ Database Import Guide

### Using phpMyAdmin:

1. Open phpMyAdmin and select your database
2. Click on the "Import" tab
3. Click "Choose File" and select `database/tb_inventory.sql`
4. Click "Go" to import the database structure and sample data

### Using MySQL Command Line:

```bash
mysql -u username -p database_name < database/tb_inventory.sql
```

## 💻 Environment Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx)
- Modern web browser (Chrome, Firefox, Safari, Edge)

## 🚀 Usage Guide

- **View Inventory:** The main page displays all inventory items in a responsive table
- **Add New Item:** Click the "Add New Item" button and fill in the required details
- **Edit Item:** Click the pencil icon next to an item to modify its details
- **Add Quantity:** Use the plus icon to increase an item's quantity
- **Reduce Quantity:** Use the minus icon to decrease an item's quantity
- **Delete Item:** Click the trash icon to remove an item from inventory
- **Export Data:** Use the Excel, PDF, or Print buttons to export your inventory data
- **Search:** Use the search box above the table to quickly find specific items

## 🌟 Possible Future Improvements

- User authentication and role-based access control
- Inventory categories and tags
- Barcode/QR code generation and scanning
- Low stock alerts and notifications
- Sales and purchase order management
- Detailed reporting and analytics
- Dark mode theme option
- Multi-language support

## 🌐 Live Demo

Experience the application live: [https://ketsar-ali.rf.gd](https://ketsar-ali.rf.gd)

## 📷 Screenshots

_(Screenshots would be placed here)_

## 📝 License

This project is open source and available under the [MIT License](LICENSE).

---

Developed with ❤️ by Muhammad Ketsar Ali Abi Wahid

# 📦 MK Inventory Management System

<div align="center">

![PHP](https://img.shields.io/badge/PHP-7.4+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-5.7+-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-4.6-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green?style=for-the-badge)

**A Modern, Responsive Web-Based Inventory Management System**

[Live Demo](https://ketsar-ali.rf.gd) · [Report Bug](https://github.com/ketsar28/mk-inventory-management-system/issues) · [Request Feature](https://github.com/ketsar28/mk-inventory-management-system/issues)

</div>

---

## 📋 Table of Contents

- [About The Project](#about-the-project)
- [Key Features](#key-features)
- [Tech Stack](#tech-stack)
- [Getting Started](#getting-started)
  - [Prerequisites](#prerequisites)
  - [Installation](#installation)
- [Usage](#usage)
- [Database Schema](#database-schema)
- [Screenshots](#screenshots)
- [Roadmap](#roadmap)
- [Contributing](#contributing)
- [Connect With Me](#connect-with-me)
- [License](#license)

---

## 🎯 About The Project

**MK Inventaris** is a lightweight, production-ready inventory management system designed to help businesses efficiently track and manage their inventory items. Built with simplicity and usability in mind, this system provides all essential inventory operations with a modern, responsive user interface.

### Why MK Inventory?

- ✅ **Simple & Intuitive** - Clean UI that anyone can use without training
- ✅ **Responsive Design** - Works seamlessly on desktop, tablet, and mobile devices
- ✅ **Export Ready** - Generate Excel and PDF reports instantly
- ✅ **Real-time Updates** - Track inventory changes in real-time
- ✅ **Easy Deployment** - Automatic database initialization for quick setup
- ✅ **No Complex Authentication** - Perfect for single-user or trusted team environments

---

## ✨ Key Features

### 📊 Dashboard Statistics
- **Total Items** - Sum of all quantities across inventory
- **Item Types** - Total number of unique products
- **Total Value** - Calculated inventory value
- **Available Items** - Count of items with active status

### 🛠️ CRUD Operations
- **Add New Item** - Create new inventory items with validation
- **Edit Item** - Modify existing item details
- **Delete Item** - Remove items with confirmation dialog
- **Use Item** - Reduce stock quantities with auto-status updates
- **Add Quantity** - Increment stock for replenishment

### 📤 Export Functionality
- **Excel Export** - Download complete inventory as XLSX
- **PDF Export** - Generate printable PDF reports
- **Print** - Direct browser printing capability
- **Date-stamped** - All exports include timestamp

### 🔍 Data Management
- **Advanced Search** - Real-time search across all columns
- **Flexible Sorting** - Sort by any column (ascending/descending)
- **Pagination** - Display 10, 25, 50, or 100 items per page
- **Responsive Tables** - Adapts to all screen sizes

### 🎨 User Interface
- **Bootstrap 4.6** - Modern, professional design
- **Modal Forms** - Clean data entry dialogs
- **Status Badges** - Visual availability indicators
- **Action Buttons** - Quick access to operations
- **FontAwesome Icons** - Beautiful, consistent iconography

---

## 🚀 Tech Stack

### Backend
- **PHP 7.4+** - Server-side scripting
- **MySQL 5.7+** - Relational database
- **MySQLi** - Database connectivity

### Frontend
- **HTML5** - Semantic markup
- **CSS3** - Modern styling
- **JavaScript/jQuery** - Client-side interactivity
- **Bootstrap 4.6** - Responsive framework

### Libraries & Extensions
- **DataTables 1.10.24** - Interactive data tables
- **DataTables Buttons** - Export functionality
- **FontAwesome 5.15.3** - Icon library
- **SweetAlert2** - Beautiful notifications
- **jszip & pdfmake** - PDF and Excel generation
- **FastClick** - Mobile optimization

---

## 🏁 Getting Started

### Prerequisites

Before you begin, ensure you have the following installed:

- **Web Server** (Apache/Nginx)
- **PHP 7.4** or higher
- **MySQL 5.7** or higher
- **Web Browser** (Chrome, Firefox, Safari, Edge)

### Installation

Follow these steps to set up the project locally:

#### 1. Clone the Repository

```bash
git clone https://github.com/ketsar28/mk-inventory-management-system.git
cd mk-inventory-management-system
```

#### 2. Configure Database Connection

Edit the file `includes/config.php` with your database credentials:

```php
$server = "localhost";
$username = "root";        // Your MySQL username
$password = "";            // Your MySQL password
$database = "db_inventory"; // Database name
```

#### 3. Option A: Automatic Database Setup (Recommended)

Simply visit the initialization script in your browser:

```
http://localhost/mk-inventory-management-system/database/init_db.php
```

This will automatically:
- Create the database and tables
- Insert sample data
- Set up the required schema

#### 3. Option B: Manual Database Setup

Import the SQL file manually:

```bash
mysql -u root -p db_inventory < database/tb_inventory.sql
```

Or use phpMyAdmin:
1. Create a database named `db_inventory`
2. Import the file `database/tb_inventory.sql`

#### 4. Access the Application

Open your browser and navigate to:

```
http://localhost/mk-inventory-management-system/
```

---

## 📖 Usage

### Adding a New Item

1. Click the **"+ Tambah Barang"** button in the navbar
2. Fill in the form:
   - **Kode Barang** - Unique item code/barcode
   - **Nama Barang** - Item name
   - **Jumlah** - Initial quantity
   - **Satuan** - Unit of measurement (pcs, box, kg, etc.)
   - **Harga Beli** - Purchase price
   - **Status** - Availability status
3. Click **"Simpan"** to add the item

### Editing an Item

1. Click the **pencil icon** (✏️) in the Actions column
2. Update the desired fields
3. Click **"Update"** to save changes

### Using an Item (Reduce Stock)

1. Click the **minus icon** (➖) in the Actions column
2. Enter the quantity to use
3. System automatically updates status if stock reaches zero

### Adding Quantity (Replenishment)

1. Click the **plus icon** (➕) in the Actions column
2. Enter the quantity to add
3. Item status automatically becomes "Available"

### Deleting an Item

1. Click the **trash icon** (🗑️) in the Actions column
2. Confirm deletion in the dialog
3. Item is permanently removed

### Exporting Data

Use the buttons at the top of the table:
- **Excel** - Download as XLSX file
- **PDF** - Generate PDF report
- **Print** - Print directly from browser

---

## 🗄️ Database Schema

### Table: `tb_inventory`

| Column | Type | Description |
|--------|------|-------------|
| `id_barang` | INT (PK, Auto-increment) | Unique item identifier |
| `kode_barang` | VARCHAR(20) UNIQUE | Item code/barcode |
| `nama_barang` | VARCHAR(50) | Item name |
| `jumlah_barang` | INT | Current stock quantity |
| `satuan_barang` | VARCHAR(20) | Unit of measurement |
| `harga_beli` | DOUBLE(20,2) | Purchase price |
| `status_barang` | TINYINT(1) | Status (1=Available, 0=Not Available) |
| `min_stock` | INT | Minimum stock threshold (default: 5) |

---

## 📸 Screenshots

### Dashboard View
The main dashboard displays all inventory items with comprehensive statistics and export options.

### Responsive Design
The system is fully responsive and works seamlessly on all device sizes - desktop, tablet, and mobile.

### Export Capabilities
Generate professional Excel and PDF reports with a single click, complete with timestamps and formatted data.

---

## 🗺️ Roadmap

Future enhancements planned for this project:

- [ ] User authentication & role-based access control
- [ ] Inventory categories and tags
- [ ] Barcode/QR code generation and scanning
- [ ] Low stock alerts and email notifications
- [ ] Sales and purchase order management
- [ ] Advanced reporting and analytics dashboard
- [ ] Dark mode theme option
- [ ] Multi-language support (English, Indonesian)
- [ ] API for mobile app integration
- [ ] Cloud deployment guide

---

## 🤝 Contributing

Contributions are what make the open-source community such an amazing place to learn, inspire, and create. Any contributions you make are **greatly appreciated**.

If you have a suggestion that would make this better, please fork the repo and create a pull request. You can also simply open an issue with the tag "enhancement".

1. Fork the Project
2. Create your Feature Branch (`git checkout -b feature/AmazingFeature`)
3. Commit your Changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the Branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

---

## 🌐 Connect With Me

I'm **Ketsar Ali**, a passionate developer dedicated to creating practical and efficient solutions. Feel free to connect with me on various platforms:

<div align="center">

[![GitHub](https://img.shields.io/badge/GitHub-ketsar28-181717?style=for-the-badge&logo=github&logoColor=white)](https://github.com/ketsar28/)
[![LinkedIn](https://img.shields.io/badge/LinkedIn-Ketsar_Ali-0A66C2?style=for-the-badge&logo=linkedin&logoColor=white)](https://www.linkedin.com/in/ketsarali/)
[![Instagram](https://img.shields.io/badge/Instagram-ketsar.aaw-E4405F?style=for-the-badge&logo=instagram&logoColor=white)](https://www.instagram.com/ketsar.aaw/)
[![HuggingFace](https://img.shields.io/badge/HuggingFace-ketsar-FFD21E?style=for-the-badge&logo=huggingface&logoColor=black)](https://huggingface.co/ketsar)
[![Streamlit](https://img.shields.io/badge/Streamlit-ketsar28-FF4B4B?style=for-the-badge&logo=streamlit&logoColor=white)](https://share.streamlit.io/user/ketsar28)
[![WhatsApp](https://img.shields.io/badge/WhatsApp-Contact_Me-25D366?style=for-the-badge&logo=whatsapp&logoColor=white)](https://api.whatsapp.com/send/?phone=6285155343380&text=Hello%20Ketsar!)

</div>

### 💬 Let's Collaborate!

I'm always open to:
- 🚀 Collaborating on interesting projects
- 💡 Discussing new ideas and technologies
- 🤝 Networking with fellow developers
- 📚 Sharing knowledge and learning together

Feel free to reach out through any of the platforms above!

---

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

---

## ⭐ Star This Repository

If you find this project useful, please consider giving it a star! It helps others discover this project and motivates me to keep improving it.

---

<div align="center">

### 🎓 Built with ❤️ by Ketsar Ali

**Copyright © 2024 Ketsar Ali. All Rights Reserved.**

*Dedicated to building practical solutions that make a difference.*

---

Made with passion and lots of ☕ coffee

[⬆ Back to Top](#-mk-inventory-management-system)

</div>

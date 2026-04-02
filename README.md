# Inventory & Borrowing System (IBS)

The **Inventory & Borrowing System (IBS)** is a centralized digital solution designed to automate the lifecycle of institutional assets. It integrates real-time inventory tracking with high-performance reservation logic to enhance equipment utilization and transparency across all departments.

## 🚀 Key Features

- **Multi-Role Portals**: Dedicated access for Students, Faculty, and Administrators.
- **Smart Reservation System**: Real-time checking of item availability for borrowing.
- **Inventory Management**: Comprehensive tracking of categories, items, and accessories.
- **Auto-Generated Receipts**: Secure verification codes and printable receipts for every transaction.
- **Damage Tracking**: Lifecycle management for damaged and repaired items.
- **Database Backups**: Built-in utility for securing system data.

## 🛠️ Technology Stack

- **Backend**: PHP (v7.4+ recommended), MySQL
- **Frontend**: HTML5, CSS3 (Modern Glassmorphism UI), Javascript (jQuery)
- **Frameworks**: AdminLTE (Dashboard Template), Bootstrap 4
- **Libraries**: Select2, DataTables, FontAwesome 5

## 🔒 Security Implementations

This system has undergone extensive security hardening, including:

- **Auth Upgrade**: Transitioned from legacy MD5 to modern `password_hash()` and `password_verify()` with a seamless migration path for existing users.
- **XSS Neutralization**: Global implementation of output escaping using a centralized `esc()` helper to prevent cross-site scripting attacks.
- **SQL Injection Prevention**: Refactored core database interactions to use **Prepared Statements**, neutralizing potential SQLi vectors.
- **Access Control**: Strict role-based authorization (RLS - Row Level Security) ensuring that users can only access their own data.

## 📥 Installation

1.  **Server Environment**: Install XAMPP or any WAMP stack.
2.  **Database Setup**: 
    - Create a database named `lms_db`.
    - Import the latest SQL dump from the `/database/` directory.
3.  **Configuration**:
    - Open `initialize.php` and update the `base_url` to match your local path (e.g., `http://localhost/IBS/`).
    - Update database credentials in `classes/DBConnection.php` if different from default.
4.  **Access**:
    - Admin: `http://localhost/IBS/admin/login.php`
    - Student/Faculty: `http://localhost/IBS/`

## 👥 Research Team

- **Lead Developer**: Alwen Casagan
- **Documentary Expert**: Riza M. Wenceslao
- **Secretary**: Princess Lujean S. Omac
- **System Analyst**: Belle Silvano
- **Members**: KC Bantilan, Karl Jhon V. Guisihan, John Philip E. Andes

---
*Developed with a commitment to efficiency, transparency, and high-level security.*

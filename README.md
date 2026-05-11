# Fablead ERP System

A comprehensive and professional Enterprise Resource Planning (ERP) system built with Laravel, designed to streamline sales, purchase, inventory, and financial management for businesses.

## 🚀 Features

- **Sales Management**: Manage orders, quotations, and sales returns.
- **Purchase Management**: Track purchases, vendor bills, and purchase returns.
- **Inventory Control**: Real-time stock tracking, quantity history, and inventory adjustments.
- **Custom Invoicing**: Generate professional invoices and bills with flexible GST options.
- **Financial Management**:
    - Cashbook & Bankbook tracking.
    - Payment History for all transactions.
    - Credit & Debit Note management.
- **Reporting**:
    - Comprehensive Sales & Purchase reports.
    - GST Reports (GSTR-1, GSTR-3B).
    - Profit & Loss statements.
- **User Management**: Advanced Role-Based Access Control (RBAC) for Admin, Sub-Admin, and Staff.
- **Exports**: One-click Export to Excel and PDF for all major records.
- **Responsive UI**: Fully optimized for Mobile, Tablet, and Desktop views.
- **API Support**: Integrated API for seamless connectivity with external devices or apps.

## 🛠️ Technology Stack

- **Backend**: Laravel 10+
- **Frontend**: Blade Templates, Bootstrap 5, jQuery, AJAX
- **Database**: MySQL
- **Authentication**: Laravel Auth & API Passport/Sanctum
- **Libraries**:
    - DataTables (Interactive tables)
    - DomPDF (PDF generation)
    - PhpSpreadsheet (Excel generation)
    - Select2 (Advanced dropdowns)
    - Moment.js (Date manipulation)

## 📦 Installation

1. **Clone the repository**:
   ```bash
   git clone https://github.com/rajsingh10/inventory-billing.git
   cd erp-main-demo
   ```

2. **Install dependencies**:
   ```bash
   composer install
   npm install
   ```

3. **Environment Setup**:
   Copy `.env.example` to `.env` and configure your database credentials.
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Database Migration & Seeding**:
   ```bash
   php artisan migrate --seed
   ```

5. **Link Storage**:
   ```bash
   php artisan storage:link
   ```

6. **Run the application**:
   ```bash
   php artisan serve
   ```

## 📱 Mobile Responsiveness

The system features a dedicated mobile bottom navigation bar and card-based layouts for tables on smaller screens, ensuring that your business can be managed on the go.

## 📄 License

This project is proprietary software developed by **Fablead Developers Technolab**. All rights reserved.

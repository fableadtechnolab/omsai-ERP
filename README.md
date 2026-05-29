# Om Sai Broadband ERP System

A comprehensive and professional Enterprise Resource Planning (ERP) system built with Laravel, designed to streamline sales, purchase, inventory, and financial management for broadband service providers and businesses.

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
  - GST Reports (GSTR-1, GSTR-3B, GSTR-9).
  - Profit & Loss statements.
- **User Management**: Advanced Role-Based Access Control (RBAC) for Admin, Sub-Admin, and Staff.
- **Exports**: One-click Export to Excel and PDF for all major records.
- **Responsive UI**: Fully optimized for Mobile, Tablet, and Desktop views.
- **API Support**: Integrated API for seamless connectivity with external devices or apps.

## 🛠️ Technology Stack

- **Backend**: Laravel 10+
- **Frontend**: Blade Templates, Bootstrap 5, jQuery, AJAX
- **Database**: MySQL
- **Authentication**: Laravel session (web pages) + Laravel Passport (API / AJAX saves)
- **Libraries**:
  - DataTables (Interactive tables)
  - DomPDF (PDF generation)
  - PhpSpreadsheet (Excel generation)
  - Select2 (Advanced dropdowns)
  - Moment.js (Date manipulation)

## 📦 Installation

### 1. **Clone the repository**:

```bash
git clone https://github.com/yourusername/om-sai-broadband-erp.git
cd om-sai-broadband-erp
```

### 2. **Install dependencies**:

```bash
composer install
npm install
```

### 3. **Environment setup**:

Copy `.env.example` to `.env` and configure your database credentials.

```bash
cp .env.example .env
php artisan key:generate
```

Set your application URL and asset base URL (required for CSS, JS, and images):

```env
APP_URL=http://127.0.0.1:8000
ImagePath=http://127.0.0.1:8000/
```

> `ImagePath` **must end with `/`**. On a live server, use your real domain, for example:
> `APP_URL=https://erp.yourdomain.com` and `ImagePath=https://erp.yourdomain.com/`
>
> If `ImagePath` is omitted, the app falls back to `APP_URL`.

### 4. **Database migration, seeding, and Passport**:

Run these commands in order. Passport is **required** for saving data (customers, products, sales, etc.).

```bash
php artisan migrate
php artisan passport:install --force
php artisan db:seed
```

Run `passport:install` **only once** per database. Running it again creates duplicate OAuth clients and can cause login errors.

This creates the database tables, seeds default roles and the admin user, and sets up OAuth clients for API tokens.

> **Default admin credentials**
> - **Email**: `admin@gmail.com`
> - **Password**: `12345678`
>
> Change the password immediately after your first login in a production environment.

### 5. **Link storage**:

```bash
php artisan storage:link
```

### 6. **Run the application**:

```bash
php artisan serve
```

Open the app at **one URL only** (for example `http://127.0.0.1:8000` or `http://localhost:8000`). Do not mix `localhost` and `127.0.0.1` — they use separate browser storage.

### 7. **Log in**:

Use the sign-in page at `/` with the default admin credentials above. After a successful login, the app stores an API token in the browser (`localStorage` key: `authToken`). You need this token for all save/load AJAX requests.

## 👥 Available Roles

| Role | Description |
|------|-------------|
| `admin` | Full system access; manages all branches, users, and settings |
| `sub-admin` | Branch owner with full access to their own branch data |
| `staff` | Limited access; tied to a branch, cannot access admin settings |
| `sales-manager` | Access to sales, orders, and customer management |
| `purchase-manager` | Access to purchases, vendors, and purchase returns |
| `inventory-manager` | Access to products, stock, and inventory adjustments |
| `customer` | Customer record used for sales and invoicing |
| `vendor` | Vendor/supplier record used for purchases and bills |

## 🔐 Authentication (Important)

This app uses **two layers** of authentication:

| Layer | Purpose | How it works |
|-------|---------|-------------|
| **Web session** | Viewing pages (dashboard, forms, lists) | Laravel session cookie after login |
| **API token (Passport)** | Saving and loading data via `/api/*` | Bearer token in `localStorage` as `authToken` |

- Pages can load when only the **session** is valid.
- **Create / update / delete** actions call protected API routes and need a valid **`authToken`**.
- If `authToken` is missing, API requests return **401 Unauthorized** and you may see a generic error popup (for example when adding a customer).

The token is set automatically when you log in through the sign-in page. It is **not** stored on the server for each tab — it lives in the browser's `localStorage`.

## ❗ Troubleshooting: "Client authentication failed" on login

If sign-in shows **Client authentication failed** (credentials are correct but login never completes):

1. Reset Passport clients (safe for local development):

```bash
php artisan passport:reset-clients --force
```

2. Restart `php artisan serve` if it is running.
3. Log in again with `admin@gmail.com` / `12345678`.

**Why this happens:** The app uses Laravel Passport for API tokens. Running `passport:install` more than once, or enabling hashed client secrets without the matching `.env` values, breaks token creation during login.

## ❗ Troubleshooting: 401 Unauthorized when saving

If the dashboard and forms open but **Save** fails with **401 Unauthorized** (browser console shows `POST /api/createCustomer 401` or similar):

### Quick fix

1. **Log out** (use Logout in the app, or visit `/logout`).
2. **Log in again** at `/` with your email and password.
3. Confirm `authToken` exists (see below).
4. Try saving again.

### Verify `authToken` in the browser

1. Press **F12** → **Application** (Chrome) or **Storage** (Firefox).
2. Open **Local Storage** → your site URL (e.g. `http://127.0.0.1:8000`).
3. Check for key **`authToken`** — it should be a long string (JWT), not empty and not `null`.

In the **Console** tab you can run:

```javascript
localStorage.getItem('authToken')
```

If this returns `null`, log out and log in again.

### Common causes

| Cause | What to do |
|-------|-----------|
| `passport:install` not run | Run `php artisan passport:install --force` once, then log out and log in again |
| Database was reset after Passport was installed | Run `php artisan passport:install --force` once, then log in again |
| Login shows "Client authentication failed" | Run `php artisan passport:reset-clients --force`, then log in again |
| Browser storage cleared | Log in again to get a new `authToken` |
| Different URL than when you logged in | Always use the same base URL (`localhost` vs `127.0.0.1`) |
| Old session without a token | Log out completely, then log in fresh |

### Re-run Passport after a fresh database

If you reset the database (e.g. `migrate:fresh`) or restore an empty database:

```bash
php artisan migrate
php artisan passport:install --force
php artisan db:seed
```

Or, if OAuth tables already exist:

```bash
php artisan passport:reset-clients --force
```

Then log out, log in again, and confirm `authToken` is present before testing saves.

## 📱 Mobile Responsiveness

The system features a dedicated mobile bottom navigation bar and card-based layouts for tables on smaller screens, ensuring that your business can be managed on the go.

## 📊 Key Modules

### Sales Module
- Create and manage sales orders
- Generate quotations
- Process sales returns
- Track customer payments

### Purchase Module
- Manage vendor purchases
- Track purchase orders
- Process purchase returns
- Vendor bill management

### Inventory Module
- Real-time stock tracking
- Product management
- Stock adjustments
- Quantity history

### Financial Module
- Cashbook management
- Bankbook tracking
- Payment reconciliation
- GST compliance reporting

### Reporting Module
- Sales reports
- Purchase reports
- GST reports (GSTR-1, GSTR-3B, GSTR-9)
- Profit & Loss statements
- Custom report generation

## 🔧 Configuration

### Database Configuration

Update your `.env` file with your database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=om_sai_erp
DB_USERNAME=root
DB_PASSWORD=
```

### Mail Configuration

Configure email settings for notifications:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=465
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@omsaibroadband.com
```

## 📄 License

This project is proprietary software developed by **Om Sai Broadband**. All rights reserved.

## 🤝 Support

For support and inquiries, please contact the development team or visit the project repository.

## 📝 Changelog

See [CHANGELOG.md](CHANGELOG.md) for version history and updates.

---

**Last Updated**: May 2026

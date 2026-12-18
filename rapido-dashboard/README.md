# Etiop Rapido - Ride-Hailing Operations Dashboard

A complete, production-ready Admin Dashboard built for **Etiop Rapido** (Addis Ababa, Ethiopia) using **Laravel**, **MySQL**, and **Bootstrap 5.3** in a modern **Red & White** theme.

---

## 🌟 Key Features

### 1. 🔐 Authentication & Security
- **Admin Login:** Protected with session fixation countermeasures and inactive account locks.
- **Demo Admin:** `admin@etioprapido.com` / `admin123`.
- **Change Password:** Verifies existing password and confirms new password.
- **Admin Profile:** Real-time updates for administrator details.

### 2. 👥 User Management Module (`/users`)
- **Full CRUD:** Create, Read, Update, and Delete passenger records.
- **Self-Delete Protection:** Logged-in admin accounts cannot be deleted or deactivated by mistake.
- **Status Toggle:** Instant toggle between `active` and `inactive`.
- **Filtering & Search:** Real-time search by name, email, phone, and role filter (`admin`/`user`).
- **CSV Data Export:** One-click streaming download of the entire user directory.

### 3. 🛵 Captains & Fleet Management Module (`/drivers`)
- **Vehicle Profiles:** Rapido Bikes, Bajaj/Autos, Private Cars, City Taxis.
- **Vehicle & License Details:** Plate numbers, driving license numbers, vehicle makes/models.
- **Document Upload & Verification:** Upload license and vehicle bolo documents (PDF/Images) with verification status (`verified`, `pending`, `rejected`).
- **Status Toggle:** Quick toggle for active/inactive fleet status.
- **CSV Data Export:** One-click streaming download of driver records.

### 4. 🚖 Ride Bookings & Trip History Module (`/rides`)
- **Trip Tracking:** Unique trip codes (e.g. `RAP-10491`), routes across Addis Ababa (Bole, Kazanchis, Piassa, Mexico, etc.).
- **Ethiopian Birr (ETB) Fares:** Distance and fare calculation with payment settlement tracking (**Telebirr**, **CBE Birr**, **Cash**).
- **Status Lifecycle:** `pending` → `accepted` → `in_progress` → `completed` / `cancelled`.
- **Manual Booking Dispatch:** Admin dispatch interface (`/rides/create`).
- **CSV Data Export:** One-click streaming download of trip histories.

### 5. 🔔 Push Notifications & Alert Center
- **Notification Bell:** Unread notification count badge in top navigation.
- **Alert Dropdown:** Live alerts for new rides, driver verifications, and customer signups.
- **Push Broadcast Modal:** Send instant broadcast announcements to captains and riders.

### 6. 📊 Executive Reports Engine
- **Excel Report (.xls):** Formatted master spreadsheet with executive KPIs, module audits, and complete registries.
- **Master CSV (.csv):** Standard RFC 4180 CSV export.
- **Dashboard 1-Click Download:** Download dropdown right on the dashboard hero banner.

---

## 🚀 Quick Setup Instructions

### Prerequisites
- PHP 8.2+ (PHP 8.4 recommended)
- MySQL / MariaDB (e.g., Laragon / XAMPP)
- Composer

### Installation
```bash
# Clone or navigate to the workspace
cd C:\laragon\www\repido-dashboard

# Install Composer dependencies
composer install

# Configure environment (.env)
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=repaid-dashboard
DB_USERNAME=root
DB_PASSWORD=

# Run migrations and seeders
php artisan migrate:fresh --seed

# Create storage symlink for uploaded documents
php artisan storage:link

# Start local server
php artisan serve
```

### Access URL & Credentials
- **URL:** [http://127.0.0.1:8000](http://127.0.0.1:8000)
- **Admin Email:** `admin@etioprapido.com`
- **Admin Password:** `admin123`

---

## 🧪 Automated Testing

Run the feature test suite:
```bash
php artisan test
```
All 12 feature tests verify authentication, user CRUD, driver CRUD, verification status updates, ride bookings, and CSV exports.

---

## 📁 Project Structure

```
repido-dashboard/
├── app/
│   ├── Http/Controllers/
│   │   ├── AuthController.php
│   │   ├── DashboardController.php
│   │   ├── DriverController.php
│   │   ├── ReportController.php
│   │   ├── RideController.php
│   │   └── UserController.php
│   └── Models/
│       ├── Driver.php
│       ├── Ride.php
│       └── User.php
├── database/
│   ├── migrations/
│   └── seeders/DatabaseSeeder.php
├── public/
│   ├── reports/
│   └── storage/
├── resources/views/
│   ├── auth/
│   ├── drivers/
│   ├── layouts/
│   │   ├── app.blade.php
│   │   └── auth.blade.php
│   ├── rides/
│   ├── users/
│   └── dashboard.blade.php
└── routes/web.php
```

---

© 2026 **Etiop Rapido**. All rights reserved. Addis Ababa, Ethiopia.

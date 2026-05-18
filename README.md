# 🚙 Vehicle Booking & Multi-Level Approval System (Fleet Command)

A high-fidelity corporate booking and tracking dashboard developed for heavy industrial and remote mining fleet management. This system supports role-based administration, sequential hierarchical approval workflows, dynamic fleet/driver reservation controls, and interactive metrics visualizations.

---

## 🛠 Tech Stack & Versions

- **Framework**: Laravel `10.x`
- **PHP Version**: PHP `8.4.12` (compatible with PHP `8.2+`)
- **Database Engine**: MySQL `8.0` (Database Name: `vehicle_booking`)
- **Frontend Scaffolding**: Alpine.js, Tailwind CSS (via Laravel Breeze)
- **Key Open-Source Libraries**:
  - `spatie/laravel-activitylog` — Tracks booking transitions, approval steps, and cancellations.
  - `maatwebsite/excel` — Renders highly styled, green-themed corporate period spreadsheets.
  - `apexcharts` (via CDN) — Generates responsive, high-density SVG analytics widgets on the admin dashboard.

---

## 👤 Seeded Credentials & Roles

The system is seeded with five high-fidelity users. Use the emails and passwords below to log in:

| Name | Role | Assigned Level | Email (Username) | Password | Description / Account Context |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **System Admin** | `admin` | — | `admin@example.com` | `password` | Complete access to create bookings, complete trips, export reports, and inspect activity logs. |
| **Supervisor Ahmad Hidayat** | `approver` | **Level 1** | `approver1@example.com` | `password` | Review active tickets and authorize Level 1 escalation (`partially_approved`). |
| **Office Head Budi Santoso** | `approver` | **Level 2** | `approver2@example.com` | `password` | Inspect Level 1 authorized tickets, make final decisions, and lock assets (`approved`). |
| **Driver 1 User** | `driver` | — | `driver1@example.com` | `password` | Reserved active operator for heavy cargo and passenger vehicle transports. |
| **Driver 2 User** | `driver` | — | `driver2@example.com` | `password` | Reserved active operator for heavy cargo and passenger vehicle transports. |

---

## 🚀 Setup & Installation Instructions

Follow these sequential steps to initialize and run the Fleet Command application locally:

### 1. Clone the Repository
```bash
git clone <repository_url>
cd alex-mario-kristian-technical-test-sekawan-media
```

### 2. Install Composer Backend Dependencies
Ensure you have PHP `8.2` or higher (fully optimized for `8.4.12`) and Composer installed:
```bash
composer install
```

### 3. Install and Compile Frontend Assets
Ensure you have Node.js and npm installed:
```bash
npm install
npm run build
```

### 4. Configure the Environment Files
Copy the template `.env.example` file to `.env`:
```bash
cp .env.example .env
```
Open `.env` in your text editor and configure your local MySQL database parameters:
```ini
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=vehicle_booking
DB_USERNAME=root
DB_PASSWORD=your_mysql_password
```

### 5. Generate the Application Encryption Key
```bash
php artisan key:generate
```

### 6. Execute Migrations & Relational Seeding
This command runs all sequential migrations, sets up relational schemas, and populates the database with **10 high-fidelity historical bookings** with custom approval notes, backdated timelines, and Spatie audit trails:
```bash
php artisan migrate:fresh --seed
```

### 7. Launch the Local Development Server
```bash
php artisan serve
```
By default, the application will be accessible at: **[http://127.0.0.1:8000](http://127.0.0.1:8000)**

---

## 💡 Role-Based Usage Guide

Once logged in, you can test the separation of duties workflow across these interfaces:

### 💼 1. Administrator Dashboard (`admin@example.com`)
* **Analytics Cockpit**: View bento metrics for total bookings, pending approvals, and active operators, backed by interactive SVG ApexCharts (booking trend, category breakdown, fuel logs).
* **Asset Reservation Picker**: Navigate to `/admin/bookings/create`. The dynamic resource validator automatically filters out drivers and vehicles that are not `available` to prevent double-booking.
* **Filterable Periodic Reports**: Navigate to `/admin/reports`. Filter the entire industrial booking log by Start Date, End Date, trip status, vehicle type, or mine sites, and download custom corporate-styled green Excel sheets.
* **Complete Trips & Release Assets**: Click on any approved booking details page. Click the **"Complete Trip & Release Assets"** button to set the booking to `completed` and return the driver and vehicle back to `available` status instantly.
* **Audit Logs Timeline**: Search, filter, and inspect chronological audit entries. Actor names resolve to professional real names, and reference targets directly link to booking detail pages.

### 📥 2. Level 1 Supervisor (`approver1@example.com`)
* **Awaiting Inbox**: View active bookings waiting specifically for Level 1 action. Schedule dates are displayed in custom stacked date cards.
* **Escalate Request**: Click **"Review Request"**. Submitting an approval with comments escalates the booking status to `partially_approved` and routes it to the Level 2 Office Head.

### 🏛️ 3. Level 2 Head of Office (`approver2@example.com`)
* **Approval Pipeline**: View Level 1 escalated bookings.
* **Authorize Booking**: Submitting a final approval transitions the booking status to `approved`, locking the vehicle into `in_use` and the driver into `on_duty` automatically. Rejecting immediately releases resources back to the fleet pool.

---

## 🧪 Automated Testing Suite

Run the full automated PHPUnit suite to verify all database relations, Breeze authentication flows, dual-level approval workflows, and resource allocation constraints:
```bash
vendor/bin/phpunit
```
**Output expectation:**
```
PHPUnit 10.5.63 by Sebastian Bergmann and contributors.

OK (36 tests, 128 assertions)
```

# Smart Route Management and Scheduling System (SRMSS)

The **Smart Route Management and Scheduling System (SRMSS)** is a PHP-based web application designed to manage bus transit logistics, scheduling, drivers, maintenance, and fuel logging. The project utilizes a 3-tier architecture with PHP classes handling database interactions, dynamic pages serving as the user interface, and an SQL database storing information.

---

## Table of Contents
1. [System Architecture](#system-architecture)
2. [Database Schema](#database-schema)
3. [Core Classes](#core-classes)
4. [Page Routes](#page-routes)
5. [Installation & Setup](#installation--setup)

---

## System Architecture

The application is structured into modular layers:
- **/classes**: Models representing system entities (Bus, Driver, Route, Schedule, User, FuelLog, Maintenance) encapsulating logic and queries.
- **/config**: Connection management and global configuration files.
- **/database**: SQL schema definitions and sample seed data.
- **/includes**: UI layout files (headers, footers, sidebars).
- **/pages**: Pages displaying functional modules (Dashboard, Routes, Schedules, Drivers, Buses, Fuel Logs, Maintenance Logs, Reports).

---

## Database Schema

The database (`srmss`) consists of 7 tables linked via foreign key relationships:

1. **`users`**: Manages accounts and authorization.
   - `role` can be `'admin'`, `'dispatcher'`, or `'driver'`.
2. **`buses`**: Contains fleet inventory.
   - `status` can be `'active'`, `'maintenance'`, or `'inactive'`.
3. **`drivers`**: Stores details of registered drivers.
   - `status` can be `'active'`, `'on_leave'`, or `'suspended'`.
4. **`routes`**: Defines starting and ending stations, distance, and duration.
5. **`schedules`**: Connects routes, buses, and drivers to departures and arrivals.
   - `status` can be `'scheduled'`, `'active'`, `'completed'`, or `'cancelled'`.
6. **`fuel_logs`**: Logs fuel purchases and cost by bus.
7. **`maintenance_logs`**: Tracks maintenance descriptions, costs, and statuses.

---

## Core Classes

Located in the `/classes/` directory, these classes provide an OOP interface to the database:
- **`User.php`**: Controls session verification, registration, and authentication using Bcrypt hashing.
- **`Bus.php`**: Performs CRUD and status tracking for buses.
- **`Driver.php`**: Manages driver registration and shift statuses.
- **`Route.php`**: Manages transit paths, distance metrics, and durations.
- **`Schedule.php`**: Connects drivers, buses, and routes to timeframes.
- **`FuelLog.php`**: Records fuel consumption and calculates costs.
- **`Maintenance.php`**: Tracks service logs and pending repairs.

---

## Page Routes

Page views are located in the `/pages/` directory:
- `login.php` / `logout.php`: Session lifecycle handlers.
- `dashboard.php`: Main overview of metrics, quick statistics, and system logs.
- `buses.php`: Inventory table with add/edit capabilities.
- `drivers.php`: Roster management.
- `routes.php`: Route definition page.
- `schedules.php`: Dispatch interface for assigning buses, routes, and drivers.
- `fuel_logs.php`: Log input sheet for fuel spending.
- `maintenance.php`: Log book for active and completed maintenance jobs.
- `reports.php`: Statistical summary reporting.

---

## Installation & Setup

1. **Prerequisites**: Ensure XAMPP or a similar local stack with Apache and MySQL is installed.
2. **Configure Database**:
   - Start Apache and MySQL in XAMPP.
   - Create a database named `srmss`.
   - Import the schema and seed data from `/database/srmss.sql`.
3. **Connection Settings**:
   - Check `/config/db.php` and verify the Host, User, and Password match your local MySQL configuration.
4. **Access the App**:
   - Place the project directory under `htdocs` (e.g., `C:\xampp\htdocs\SRMSS-new\`).
   - Open your browser and navigate to `http://localhost/SRMSS-new/`.
5. **Default Credentials**:
   - **Username**: `admin`
   - **Password**: `1234`

---

## Future Enhancements

Future enhancements for SRMSS can include deployment across multiple depots, passenger mobile application, emergency schedule adjustment, and advanced analytics for route performance. (Note: Real-time trip monitoring map integration and PDF report exporting were recently implemented!)

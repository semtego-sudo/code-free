# Construction Monitoring and Control System (PHP + MySQL)

A web-based real-time construction monitoring and control system with two roles:

- **Admin**: full system control (users, projects, reports, settings)
- **Engineer**: operational activities (progress updates, daily logs, materials, uploads, dashboard)

## Features

- Role-based authentication (Admin / Engineer)
- Real-time style dashboard (AJAX polling)
- Project management
- Daily activity logs
- Progress updates
- Material/resource tracking
- Alerts for delays and shortages
- Report pages (status, resources, performance)
- Responsive UI (Bootstrap)

## Tech Stack

- PHP 8+
- MySQL 8+
- PDO
- Vanilla JS + Bootstrap

## Setup

1. Create a MySQL database, e.g. `construction_monitor`.
2. Import `database/schema.sql`.
3. Configure DB credentials in `config/database.php`.
4. Start PHP server:

```bash
php -S localhost:8000
```

5. Open `http://localhost:8000`.

## Default Admin

- Username: `admin`
- Password: `admin123`

(You should change this immediately.)

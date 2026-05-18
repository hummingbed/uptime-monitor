# Uptime Monitor API

A simple Laravel-based uptime monitoring API that periodically checks website availability, stores uptime history, and sends email notifications when a monitored site goes down or comes back online.

---

# Features

* Register URLs for monitoring
* Periodic uptime checks
* Stores monitoring history
* Tracks uptime percentage
* Detects downtime using configurable thresholds
* Sends email notifications when:

  * a site goes down
  * a site comes back up
* RESTful JSON API
* Queue-based mail notifications
* Laravel Scheduler support

---

# Tech Stack

* PHP 8.4+
* Laravel 13.x
* MySQL
* Laravel Queues
* Laravel Scheduler

---

# Requirements

Before installing, ensure you have:

* PHP 8.4+
* Composer
* MySQL or compatible relational database
* Git

---

# Installation

## 1. Clone the Repository

```bash
git clone https://github.com/YOUR_USERNAME/uptime-monitor.git
```

```bash
cd uptime-monitor
```

---

## 2. Install Dependencies

```bash
composer install
```

---

## 3. Create Environment File

Copy the example environment file:

```bash
cp .env.example .env
```

---

## 4. Configure Environment Variables

Update your `.env` file with your database and mail configuration.

Example:

```env
APP_NAME="Uptime Monitor"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=uptime_monitor
DB_USERNAME=root
DB_PASSWORD=

QUEUE_CONNECTION=database

MAIL_MAILER=smtp
MAIL_HOST=127.0.0.1
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="monitor@example.com"
MAIL_FROM_NAME="${APP_NAME}"
```

---

## 5. Generate Application Key

```bash
php artisan key:generate
```

---

## 6. Create the Database

Create a database named:

```text
uptime_monitor
```

---

## 7. Run Database Migrations

```bash
php artisan migrate
```

---

## 8. Start Queue Worker

The application uses queued mail notifications.

Run:

```bash
php artisan queue:work
```

---

## 9. Start Laravel Scheduler

The scheduler is responsible for periodically checking monitored URLs.

Run 
``
php artisan schedule:work
``

or

Add the following cron entry:

```cron
* * * * * php /path-to-project/artisan schedule:run >> /dev/null 2>&1
```

---

## 10. Start the Development Server

```bash
php artisan serve
```

The API will now be available at:

```text
http://127.0.0.1:8000
```

---

# API Endpoints

---

## Create a Monitor

### Endpoint

```http
POST /api/monitors
```

### Request Body

```json
{
  "url": "https://example.com",
  "check_interval": 5,
  "threshold": 3
}
```

### Success Response

```json
{
  "data": {
    "id": 1,
    "url": "https://example.com",
    "check_interval": 5,
    "threshold": 3,
    "status": "pending",
    "last_checked_at": null,
    "uptime_percentage": null,
    "created_at": "2026-05-13T10:00:00.000000Z"
  }
}
```

---

## List All Monitors

### Endpoint

```http
GET /api/monitors
```

---

## Get Monitor History

### Endpoint

```http
GET /api/monitors/{id}/history
```

### Query Parameters

| Parameter | Description                |
| --------- | -------------------------- |
| page      | Page number                |
| per_page  | Results per page (max 100) |

---

# Monitoring Logic

* URLs are checked periodically using Laravel Scheduler
* A site is considered:

  * UP → HTTP status codes 2xx and 3xx
  * DOWN → HTTP status codes 4xx, 5xx, timeout, or connection failure
* A monitor is only marked DOWN after reaching its configured failure threshold

---

# Mail Notifications

The system sends email notifications when:

* a monitored site becomes unavailable
* a monitored site comes back online

---

# Running the Monitor Manually

You can manually trigger uptime checks using:

```bash
php artisan monitors:check
```

---

# Queue Configuration

This project uses the database queue driver.

Create queue tables if needed:

```bash
php artisan queue:table
php artisan queue:failed-table
php artisan migrate
```

---

# Testing the API

Example request using cURL:

```bash
curl -X POST http://127.0.0.1:8000/api/monitors \
-H "Content-Type: application/json" \
-d '{
  "url":"https://example.com",
  "check_interval":5,
  "threshold":3
}'
```

---



# License

This project is open-sourced for assessment purposes.

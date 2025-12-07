# Laravel 10 Chat App Setup Guide

A real-time chat application with Laravel 10, WebSockets, and Queue processing.

## Prerequisites

- PHP 8.1+
- Composer
- Node.js & npm
- MySQL
- Redis (for queue and cache)

## Installation Steps

### Step 1: Install Composer Dependencies

```bash
composer install
```

This installs all required PHP packages including Laravel framework and dependencies.

### Step 2: Update Environment Configuration

Copy the example environment file and configure it:

```bash
cp .env.example .env
```

Edit `.env` and set the following values:

```env
APP_NAME=ChatApp
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_chat
DB_USERNAME=root
DB_PASSWORD=

BROADCAST_DRIVER=pusher
CACHE_DRIVER=file
QUEUE_CONNECTION=sync
SESSION_DRIVER=file

REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

PUSHER_APP_ID=local
PUSHER_APP_KEY=local
PUSHER_APP_SECRET=local
PUSHER_APP_CLUSTER=mt1
PUSHER_HOST=127.0.0.1
PUSHER_PORT=6001
PUSHER_SCHEME=http
```

Generate application key:

```bash
php artisan key:generate
```

### Step 3: Create Database and Run Migrations

Create a MySQL database named `laravel_chat`:

```bash
mysql -u root -p
CREATE DATABASE laravel_chat;
exit;
```

Run migrations to create tables:

```bash
php artisan migrate
```

### Step 4: Install Frontend Dependencies

```bash
npm install
npm run build
```

Or for development with auto-reload:

```bash
npm run dev
```

### Step 5: Start the Application

Run the Laravel development server:

```bash
php artisan serve
```

The application will be available at `http://127.0.0.1:8000`

### Step 6: Start the WebSocket Server

In a **new terminal window**, start the WebSocket server:

```bash
php artisan websockets:serve
```

This will start the WebSocket server on `http://127.0.0.1:6001` for real-time message broadcasting.

### Step 7: (Optional) Start Queue Worker

In another **new terminal window**, if you want to process queued jobs:

```bash
php artisan queue:work --queue=messages --tries=3
```

**Note:** This is optional if `QUEUE_CONNECTION=sync` in your `.env`. For production, use `QUEUE_CONNECTION=redis` and run the queue worker.

## Running the Complete Stack

You now need **3 terminal windows** open:

1. **Terminal 1 - Laravel Server:**
   ```bash
   php artisan serve
   ```

2. **Terminal 2 - WebSocket Server:**
   ```bash
   php artisan websockets:serve
   ```

3. **Terminal 3 - Queue Worker (if using Redis):**
   ```bash
   php artisan queue:work --queue=messages --tries=3
   ```

Visit `http://127.0.0.1:8000` and start chatting!

## Features

- **Real-time Messaging** - Send and receive messages instantly
- **Queue Processing** - Background job processing with Laravel Queue
- **WebSocket Broadcasting** - Real-time updates using Pusher/Laravel WebSockets
- **RESTful API** - POST `/api/messages` to send messages
- **Simple Frontend** - Basic HTML + JavaScript chat interface

## Project Structure

```
├── app/
│   ├── Http/Controllers/Api/MessageController.php
│   ├── Jobs/ProcessMessage.php
│   ├── Events/MessageReceived.php
│   └── Models/Message.php
├── database/
│   └── migrations/2025_12_06_000000_create_messages_table.php
├── routes/
│   ├── api.php
│   ├── web.php
│   └── channels.php
├── public/
│   ├── index.html
│   └── js/chat.js
└── .env
```

## Troubleshooting

**Error: "SQLSTATE[HY000] [2002] Connection refused"**
- Ensure MySQL is running
- Check DB credentials in `.env`

**Error: "Call to undefined method App\Jobs\ProcessMessage::dispatch()"**
- Ensure `ProcessMessage` job exists at `app/Jobs/ProcessMessage.php`
- Run `composer dump-autoload`

**Error: "500 Internal Server Error"**
- Check `storage/logs/laravel.log` for details
- Ensure all migrations have run: `php artisan migrate`

## Next Steps

- Configure Pusher or Laravel WebSockets for real-time features
- Set up Redis for queue processing
- Deploy to production server
- Implement authentication and authorization

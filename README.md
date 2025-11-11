# 📒 CSV File Upload System

A Laravel-based file upload system for processing CSV files with background job processing using Redis queue.

---

## 🚀 Features

- **CSV File Upload** - Drag & drop or click to upload CSV files
- **Background Processing** - File processing using Laravel Jobs with Redis
- **Real-time Status Updates** - Auto-refresh for active uploads
- **UPSERT Operations** - Update or insert records based on UNIQUE_KEY
- **UTF-8 Character Cleaning** - Automatic cleanup of non-UTF-8 characters
- **Idempotent Uploads** - Prevent duplicate entries
- **Progress Tracking** - Real-time progress for file processing
- **Error Handling** - Comprehensive error reporting and logging
- **Responsive UI** - Clean and modern interface with Tailwind CSS

---

## 🛠️ Tech Stack

-   **Backend:** Laravel 12 (PHP 8.3+)
-   **Database:** SQLite Database
-   **Styling:** TailwindCSS

---

## ⚙️ Installation & Setup

### 1. Clone Repository

-   Clone Repository : git clone https://github.com/zukis21/CsvUploadFile.git
-   cd CsvUploadFile

### 2. Install Dependencies

-   composer install

### 3. Environment Setup

-   php artisan key:generate
-   Set database connection in .env file
    DB_CONNECTION=sqlite
    QUEUE_CONNECTION=redis
    REDIS_CLIENT=predis

### 4. Create SQLite Database

-   touch database/database.sqlite

### 5. Database Migration 

-   php artisan migrate

### 6. Create Uploads Directory

-   mkdir -p storage/app/uploads

---

## 🚀 Running the Application

### 1. Start Redis Server (via Laragon)

-   Open Laragon
-   Ensure Redis is installed and started
-   Redis should be running on 127.0.0.1:6379

### 2. Start Queue Worker
-   php artisan queue:work redis --queue=default --tries=3 --timeout=300

### 3. Start Development Server
-   php artisan serve
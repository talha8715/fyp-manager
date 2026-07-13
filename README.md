# VUFYPMS — Virtual University FYP Management System

A web-based platform that automates the entire Final Year Project lifecycle at the Virtual University of Pakistan — from team formation and proposal review to milestone tracking, evaluation, and public project showcase.

## Table of Contents

- [VUFYPMS — Virtual University FYP Management System](#vufypms--virtual-university-fyp-management-system)
  - [Table of Contents](#table-of-contents)
  - [Features](#features)
  - [Tech Stack](#tech-stack)
  - [Setup Guide](#setup-guide)
    - [Option A — Laragon (Recommended)](#option-a--laragon-recommended)
    - [Option B — Manual Setup](#option-b--manual-setup)
  - [Default Credentials](#default-credentials)
  - [User Roles](#user-roles)
  - [Documentation](#documentation)

---

## Features

| Role | Capabilities |
|---|---|
| **Admin** | Manage users, semesters, domains, milestones, deadlines, announcements, presentations, allocations, reports |
| **Supervisor** | Review proposals, track team progress, manage consultations, evaluate teams, message students |
| **Student** | Form teams, submit proposals, upload documents, track milestones, message supervisors, view evaluations |
| **Public** | Browse published announcements and approved projects without login |

---

## Tech Stack

| Layer | Technology |
|---|---|
| Language | PHP 8.2+ |
| Framework | Laravel 12 |
| Database | MySQL 8.0 |
| Frontend | Bootstrap 5.3.3, Bootstrap Icons 1.11.3 |
| Font | Inter (Google Fonts) |
| Auth | Laravel Breeze (session-based) |
| Templates | Blade |
| ORM | Eloquent |

---

## Setup Guide

### Option A — Laragon (Recommended)

[Laragon](https://laragon.org) bundles Apache, PHP, MySQL, and Composer in one portable stack — the fastest way to run VUFYPMS locally.

**1. Install Laragon**

Download and install **Laragon Full** (≥ 6.0) from [laragon.org/download](https://laragon.org/download).  
It ships with PHP 8.x, MySQL 8, Apache, and Composer out of the box.

**2. Place the project**

Clone or copy the project into Laragon's `www` folder:

```
C:\laragon\www\fyp-manager\
```

Laragon auto-detects it and creates a virtual host at **http://fyp-manager.test**

**3. Install PHP dependencies**

Right-click the Laragon tray icon → **Terminal**, then:

```bash
cd C:/laragon/www/fyp-manager
composer install
```

**4. Configure environment**

```bash
copy .env.example .env
php artisan key:generate
```

Open `.env` and set your database name (leave `DB_USERNAME=root` and `DB_PASSWORD=` blank — Laragon's MySQL default has no password):

```env
APP_NAME="VUFYPMS"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://fyp-manager.test

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=fyp_manager
DB_USERNAME=root
DB_PASSWORD=
```

**5. Create the database and run migrations**

The following command automatically creates the database if it does not exist, then runs all migrations and seeds the required data:

```bash
php artisan migrate --seed
```

> Laravel will prompt: `The database 'fyp_manager' does not exist. Would you like to create it? (yes/no)` — type **yes** and press Enter.

This seeds:
- 3 roles (admin, supervisor, student)
- 1 admin account + project domains + an initial active semester

**6. Create storage symlink**

```bash
php artisan storage:link
```

**7. Open the app**

Start Laragon (click **Start All**), then visit **http://fyp-manager.test** in your browser.

---

### Option B — Manual Setup

Use this if you are running Linux/macOS or have PHP, Composer, and MySQL installed manually.

**1. Clone and install dependencies**

```bash
git clone <repository-url> fyp-manager
cd fyp-manager
composer install
```

**2. Configure environment**

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` with your database credentials:

```env
APP_NAME="VUFYPMS"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=fyp_manager
DB_USERNAME=root
DB_PASSWORD=your_password
```

**3. Run migrations**

```bash
php artisan migrate --seed
```

If the database does not exist yet, Laravel will ask:
> `The database 'fyp_manager' does not exist. Would you like to create it? (yes/no)`

Type **yes**. The database, all 18 tables, and required seed data are created automatically.

**4. Create storage symlink**

```bash
php artisan storage:link
```

**5. Start the development server**

```bash
php artisan serve
```

The application will be accessible at **http://localhost:8000**

> **Production deployment:** Point your web server document root to the `public/` directory and set `APP_ENV=production`, `APP_DEBUG=false` in `.env`.

---

## Default Credentials

After running `php artisan migrate --seed` the following admin account is created:

| Role | Email | Password |
|---|---|---|
| Admin | admin@fyp-manager.com | password |

> Change the admin password immediately after first login. Additional supervisor and student accounts are created by the admin through the User Management panel.

> Never deploy with the default password.

---

## User Roles

| Role | Entry Point |
|---|---|
| Admin | `/admin/dashboard` |
| Supervisor | `/supervisor/dashboard` |
| Student | `/student/dashboard` |

The `/dashboard` route redirects automatically based on the authenticated user's role.

---

## Documentation

| Document | Location |
|---|---|
| Architecture overview | [ARCHITECTURE.md](ARCHITECTURE.md) |
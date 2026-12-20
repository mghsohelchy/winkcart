# WinKCart

**WinKCart** is a web application developed using the Laravel framework, leveraging modern web technologies to build a structured, maintainable, and responsive application.

## Overview

WinKCart is a development project focused on applying modern web development practices through the Laravel ecosystem. It combines backend application development with interactive frontend technologies to deliver a streamlined development experience.

## Technology Stack

| Technology | Purpose |
|---|---|
| PHP 8.2 | Backend Programming |
| Laravel 11 | Backend Framework |
| Livewire 3 | Dynamic UI Components |
| Tailwind CSS 3 | Frontend Styling |
| JavaScript | Frontend Functionality |
| Vite | Asset Bundling |
| MySQL | Database |

## Key Technologies & Components

- **Laravel:** Backend application architecture and routing.
- **Livewire:** Interactive frontend components.
- **Tailwind CSS:** Utility-first styling.
- **Vite:** Frontend asset compilation and development.
- **Laravel Jetstream:** Authentication scaffolding.
- **Laravel Sanctum:** API authentication support.

## Installation & Setup

### Prerequisites

- PHP 8.2 or later
- Composer
- Node.js and NPM
- MySQL or another supported database

### 1. Clone the Repository

```bash
git clone https://github.com/mghsohelchy/winkcart.git
```

### 2. Navigate to the Project Directory

```bash
cd winkcart
```

### 3. Install Dependencies

```bash
composer install
npm install
```

### 4. Configure Environment

```bash
cp .env.example .env
php artisan key:generate
```

Configure your database credentials in the `.env` file.

### 5. Run Database Migrations

```bash
php artisan migrate
```

### 6. Start the Development Environment

Start the Laravel development server:

```bash
php artisan serve
```

Start the frontend development server in a separate terminal:

```bash
npm run dev
```

## Project Structure

```text
winkcart/
├── app/
├── bootstrap/
├── config/
├── database/
├── public/
├── resources/
├── routes/
├── storage/
├── tests/
├── composer.json
├── package.json
└── README.md
```

## Development Focus

- Laravel-based application development
- Backend architecture and routing
- Interactive UI development with Livewire
- Responsive interface styling
- Database integration
- Modern frontend asset management

## Developer

**Mohammad Golam Hossain Chowdhury (Sohel)**

B.Sc. in Computer Science & Engineering

GitHub: [@mghsohelchy](https://github.com/mghsohelchy)

---

*Developed using the Laravel ecosystem.*

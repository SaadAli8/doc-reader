# Doc Reader

Doc Reader is a Laravel-based application for document and media processing workflows. It includes API support for fetching YouTube transcript data, invoice-related data models, and Google integration modules for spreadsheet workflows.

## Features

- Laravel 10 application structure
- YouTube transcript API endpoint
- Invoice and invoice item models
- Caption storage support
- Google API integration dependencies
- Vite, Tailwind CSS, Alpine.js, and Axios frontend asset tooling

## Tech Stack

- PHP 8.1+
- Laravel 10
- MySQL or another Laravel-supported database
- Node.js and npm
- Vite
- Google API Client for PHP

## Requirements

- PHP 8.1 or higher
- Composer
- Node.js 18 or higher
- npm
- MySQL or a compatible database

## Installation

Clone the repository:

```bash
git clone <repository-url>
cd doc-reader
```

Install PHP dependencies:

```bash
composer install
```

Install JavaScript dependencies:

```bash
npm install
```

Create the environment file:

```bash
cp .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

Configure the database and third-party credentials in `.env`, then run migrations:

```bash
php artisan migrate
```

Start the development servers:

```bash
php artisan serve
npm run dev
```

## API Endpoint

The application currently exposes the following API route:

```http
POST /api/fetch-transcript
```

This endpoint is handled by `DocReaderController` and is intended for fetching transcript data.

## Git Repository Name

Recommended repository name:

```text
doc-reader
```

## Security Notes

- Do not commit `.env` files.
- Do not commit Google service account JSON files.
- Do not commit uploaded user files, logs, or generated dependency folders.
- Store production credentials in the deployment environment or a secrets manager.

## License

This project is currently private/proprietary unless a license is added.

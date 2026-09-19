# Laravel Page Viewer

A simple Laravel tool that fetches a webpage, extracts its main content, and saves the extracted text as a `.txt` file.

## Tech Stack

- Laravel
- PHP
- Symfony DomCrawler
- Laravel HTTP Client
- Laravel Cache & Storage

## Installation

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```

Open:

```text
http://127.0.0.1:8000
```

## How It Works

```text
URL → Fetch → Extract → Save → Cache → Preview
```

The extracted `.txt` file is stored in:

```text
storage/app/private
```

You can provide the extracted text to an AI with a prompt and use the data for **summarizing, analyzing, explaining, structuring, extracting information, or any other task you need**.

> For production use, add SSRF protection and request rate limiting when accepting arbitrary URLs.

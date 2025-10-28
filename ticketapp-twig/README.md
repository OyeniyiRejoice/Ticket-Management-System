# Ticketing System (Twig Version)

A ticket management system built with PHP, Twig templating, and a clean, modern UI. Users can register, create tickets, and manage their support requests.

## Features

- 🔐 User authentication (register/login)
- 🎫 Create, edit, and delete tickets
- 📊 Dashboard with ticket statistics
- 🎨 Clean, modern UI with responsive design
- 💾 JSON-based storage for quick setup

## Setup & Running Locally

### Prerequisites

- PHP 7.4+ with built-in server
- Composer for dependencies

### Installation

1. Clone the repository:
```bash
git clone https://github.com/OyeniyiRejoice/Ticket-Management-System.git
cd "Ticket-Management-System/ticketapp-twig"
```

2. Install dependencies:
```bash
composer install
```

3. Start the PHP development server:
```bash
php -S localhost:8000
```

4. Visit http://localhost:8000 in your browser

### Development

The app uses a simple file-based storage system:
- `users.json`: Stores user accounts and credentials
- `tickets.json`: Stores all ticket data

To reset the application state, simply delete these JSON files (they'll be recreated automatically).

## File Structure

```
ticketapp-twig/
├── assets/           # CSS and static assets
│   ├── style.css    # Global styles
│   ├── auth.css     # Authentication pages
│   ├── dashboard.css # Dashboard styles
│   └── tickets.css  # Ticket manager styles
├── templates/        # Twig template files
│   ├── base.twig    # Base layout template
│   ├── dashboard.twig
│   ├── login.twig
│   ├── register.twig
│   └── tickets.twig
├── vendor/          # Composer dependencies
├── composer.json    # PHP dependencies
├── index.php       # Application entry point
├── users.json      # User data storage
└── tickets.json    # Ticket data storage
```

## Usage Guide

1. Register a new account at `/register`
2. Login with your credentials
3. View your dashboard with ticket statistics
4. Create and manage tickets in the Ticket Manager

### Creating Tickets
- Click "Create Ticket" and fill in the details
- Required fields: Title, Status
- Optional: Description

### Managing Tickets
- Edit: Click the edit button on any ticket
- Delete: Use the delete button (requires confirmation)
- Status updates: Change ticket status via the edit modal

## Browser Support

- Chrome (recommended)
- Firefox
- Safari
- Edge
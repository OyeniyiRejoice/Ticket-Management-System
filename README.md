# Ticket Management System

A full-featured ticket management system implemented in three different frontend frameworks, sharing the same design and functionality:

- React (ticketapp-react)
- Vue.js (vue)
- PHP/Twig (ticketapp-twig)

## Features

All three versions implement the following features:

- 🔐 User Authentication (Login/Signup)
- 🎫 Ticket Management (Create, Read, Update, Delete)
- 📱 Responsive Design
- 🎨 Consistent UI/UX across all versions
- 🌊 Modern Landing Page
- 📊 Dashboard View
- 🔔 Toast Notifications

## Common Design Elements

### Color Scheme
- Primary Blue: #00b4d8
- Dark Background: #0d1b2a
- Text Light: #e0e1dd
- Text Dark: #1b263b

### Shared Components
- Navbar with mobile responsiveness
- Landing page with hero section
- Authentication forms
- Ticket manager interface
- Toast notification system

## Version-Specific Details

### React Version (ticketapp-react)
- Built with Create React App
- React Router for navigation
- Context API for state management
- CSS Modules for styling

#### Key Features
- Client-side routing
- React hooks for state management
- Toast notifications using context
- Protected routes implementation

### Vue Version
- Built with Vue 3
- Vue Router for navigation
- Composables for shared logic
- Options API implementation

#### Key Features
- Vue Router integration
- Vuex for state management
- Component composition
- Consistent styling with React version

### PHP/Twig Version (ticketapp-twig)
- PHP backend with Twig templating
- File-based data storage
- Session-based authentication
- Responsive design matching React/Vue versions

#### Key Features
- Server-side rendering
- JSON file-based storage
- PHP session management
- Matches React/Vue styling and UX

## Setup Instructions

### React Version
```bash
cd ticketapp-react
npm install
npm start
```

### Vue Version
```bash
cd vue
npm install
npm run dev
```

### PHP/Twig Version
```bash
cd ticketapp-twig
composer install
php -S localhost:8000
```

## Project Structure

Each version maintains a similar structure for consistency:

```
├── components/       # Reusable UI components
├── pages/           # Page components/templates
├── assets/          # Styles and static assets
├── context/         # State management (React)
├── store/           # State management (Vue)
└── utils/           # Shared utilities
```

## Testing

Each version includes:
- User registration flow
- Login/logout functionality
- Ticket CRUD operations
- Responsive design testing
- Form validation
- Error handling

## Verification performed in this update

I implemented styles and behavior so the three versions match more closely and added small fixes. The checks performed locally in the repo are:

- Landing page: updated `ticketapp-twig/templates/landing.twig` to load `/assets/landing.css` (absolute path) and ported hero styles in `assets/landing.css`.
- Authentication: improved `assets/auth.css` with mobile responsive rules and confirmed `templates/login.twig` includes it.
- Navbar: ensured `templates/base.twig` contains a menu toggle and inline script for opening/closing the mobile menu. `assets/navbar.css` contains styles matching React/Vue.
- Ticket Manager: added success/error message display to `templates/tickets.twig` and `.success-text` styling in `assets/tickets.css`. Server-side redirects put success flags in the query string (`?success=...`).

### How to manually verify

1. Start the PHP server for the Twig app and open the site:

```powershell
cd "ticketapp-twig"
php -S localhost:8000
```

2. Open http://localhost:8000 in your browser.

3. Check pages on desktop and mobile (inspect tool or narrow the window):
	- Landing page should show the hero with buttons and a decorative wave.
	- Navbar should collapse into a menu button on narrow screens and open a slide-down menu when toggled.
	- Login/Register forms should be centered and responsive.
	- Ticket Manager should show success messages after create/edit/delete (the server uses `?success=...` query param).

If anything looks off, please report the page name and a short screenshot and I will adjust the styles.

## Contribution

Feel free to contribute to any version of the project. Please maintain:

1. Consistent styling across versions
2. Feature parity between implementations
3. Responsive design principles
4. Code quality and documentation

## License

MIT License - see LICENSE file for details
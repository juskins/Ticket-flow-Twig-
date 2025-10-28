# Ticket Flow - Twig Version

A modern, responsive ticket management system built with **PHP** and **Twig** templating engine. This application allows users to create, manage, and track support tickets with an intuitive interface and dark/light theme support.

## 🚀 Features

- **User Authentication** - Secure signup and login system
- **Dashboard** - Overview of ticket statistics and recent activity
- **Ticket Management** - Create, edit, update, and delete tickets
- **Status Tracking** - Track tickets as Open, In Progress, or Closed
- **Activity Logs** - Monitor all ticket-related activities
- **Dark/Light Theme** - Toggle between themes for user preference
- **Responsive Design** - Works on desktop, tablet, and mobile devices

## 🛠️ Technologies

- **PHP** (7.4+) - Server-side programming
- **Twig** (3.0+) - Templating engine
- **SQLite** - Lightweight database
- **Tailwind CSS** - Utility-first CSS framework
- **Vanilla JavaScript** - For interactive features

## 📋 Setup Instructions

### Prerequisites
- PHP 7.4 or higher
- Composer (download from https://getcomposer.org/)

### Installation

1. **Install Composer** (if not already installed)
   - Download from https://getcomposer.org/download/
   - Run the installer
   - Verify installation: `composer --version`

2. **Install Dependencies**
   ```bash
   composer install
   ```
   
   **Alternative (if Composer is not available):**
   - Download Twig manually from https://github.com/twigphp/Twig/releases
   - Extract to `vendor/twig/twig` directory
   - The application will still work, but you'll need to ensure proper autoloading

3. **Initialize Database**
   The database will be automatically created on first run.

4. **Start PHP Development Server**
   ```bash
   php -S localhost:8000 -t public
   ```
   
   Or on Windows PowerShell:
   ```powershell
   php -S localhost:8000 -t public
   ```

5. **Access the Application**
   Open your browser and navigate to:
   ```
   http://localhost:8000
   ```

### Quick Start (Windows)

1. Open PowerShell in the project directory
2. Run: `php -S localhost:8000 -t public`
3. Open browser to http://localhost:8000
4. Use demo credentials or create a new account

## 🔐 Demo Credentials

- **Email**: demo@ticketflow.com
- **Password**: password123

Or create your own account via the signup page!

## 📂 Project Structure

```
Ticket-flow-twig/
├── public/              # Public web root
│   ├── index.php        # Entry point
│   ├── css/             # Stylesheets
│   └── js/              # JavaScript files
├── src/                 # PHP classes
│   ├── Database.php     # Database handler
│   ├── Auth.php         # Authentication
│   └── Ticket.php       # Ticket operations
├── templates/           # Twig templates
│   ├── layout.twig      # Base layout
│   ├── landing.twig     # Landing page
│   ├── login.twig       # Login page
│   ├── signup.twig      # Signup page
│   ├── dashboard.twig   # Dashboard
│   └── tickets.twig     # Ticket management
├── data/                # SQLite database
├── composer.json        # PHP dependencies
└── README.md
```

## 🎯 Key Features

### Authentication
- Form validation
- Password hashing
- Session management
- Demo account support

### Ticket Management
- Create new tickets
- Edit existing tickets
- Update ticket status
- Delete tickets
- Activity logging

### Dashboard
- Total ticket count
- Open tickets count
- In Progress tickets count
- Closed tickets count
- Recent activity feed

## 📝 License

MIT License - feel free to use this project for learning or production!

---

**Built with ❤️ using PHP and Twig**

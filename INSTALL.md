# Installation Guide - TicketFlow Twig

## Method 1: With Composer (Recommended)

### Step 1: Install Composer
1. Download Composer from https://getcomposer.org/download/
2. Run the Windows installer
3. Verify installation by opening PowerShell and running:
   ```powershell
   composer --version
   ```

### Step 2: Install Dependencies
Open PowerShell in the project directory and run:
```powershell
composer install
```

### Step 3: Start the Server
```powershell
php -S localhost:8000 -t public
```

### Step 4: Access the App
Open your browser to: http://localhost:8000

---

## Method 2: Manual Installation (Without Composer)

### Step 1: Download Twig
1. Go to https://github.com/twigphp/Twig/releases
2. Download the latest version (e.g., `v3.8.0.zip`)
3. Extract the zip file
4. Copy the `src` folder from the extracted files
5. Create directory structure: `vendor/twig/twig/`
6. Paste the `src` folder inside `vendor/twig/twig/`

Your structure should look like:
```
Ticket-flow-twig/
├── vendor/
│   └── twig/
│       └── twig/
│           └── src/
│               ├── Environment.php
│               ├── Loader/
│               └── ... (other Twig files)
```

### Step 2: Start the Server
Open PowerShell in the project directory:
```powershell
php -S localhost:8000 -t public
```

### Step 3: Access the App
Open your browser to: http://localhost:8000

---

## Troubleshooting

### "PHP is not recognized"
- Install PHP from https://windows.php.net/download/
- Add PHP to your system PATH
- Restart PowerShell

### "Twig library not found"
- Make sure Twig is in `vendor/twig/twig/src/`
- Or run `composer install` if you have Composer

### Database Issues
- The SQLite database is created automatically
- Check that the `data` directory has write permissions

---

## Demo Credentials

**Email:** demo@ticketflow.com  
**Password:** password123

---

## Features to Test

1. **Landing Page** - http://localhost:8000/
2. **Sign Up** - Create a new account
3. **Login** - Use demo credentials or your account
4. **Dashboard** - View ticket statistics
5. **Tickets** - Create, edit, and delete tickets
6. **Theme Toggle** - Switch between light and dark mode
7. **Responsive Design** - Test on mobile devices

---

## Development Notes

- Database: SQLite (stored in `data/ticketflow.db`)
- Templates: Twig (in `templates/` folder)
- Styling: Custom CSS inspired by Tailwind
- JavaScript: Vanilla JS for interactivity

---

## Next Steps

- Customize the design in `public/css/style.css`
- Modify templates in `templates/` folder
- Add features in PHP classes in `src/` folder
- Deploy to a web server with PHP support

Enjoy building with TicketFlow! 🚀

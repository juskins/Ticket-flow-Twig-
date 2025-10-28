# Quick Start Guide - TicketFlow

## ⚡ Fastest Way to Get Started

### Step 1: Check if PHP is Installed
Open PowerShell and type:
```powershell
php -v
```

**If you see PHP version info:** ✅ Continue to Step 2  
**If you see an error:** ❌ [Install PHP first](#installing-php)

### Step 2: Install Composer Dependencies

#### Option A: With Composer (Recommended)
If you have Composer installed:
```powershell
composer install
```

If Composer is not installed, get it from: https://getcomposer.org/

#### Option B: Without Composer
1. Download Twig from: https://github.com/twigphp/Twig/releases/tag/v3.8.0
2. Extract the zip
3. Create folder: `vendor/twig/twig/`
4. Copy the `src` folder from extracted files to `vendor/twig/twig/src/`

### Step 3: Start the Server

**Option 1:** Double-click `start-server.bat`

**Option 2:** In PowerShell, run:
```powershell
php -S localhost:8000 -t public
```

### Step 4: Open Your Browser
Navigate to: **http://localhost:8000**

### Step 5: Login
Use demo credentials:
- **Email:** demo@ticketflow.com
- **Password:** password123

---

## 📦 Installing PHP (If Needed)

### Windows Installation

1. **Download PHP**
   - Go to: https://windows.php.net/download/
   - Download "PHP 8.x Thread Safe" ZIP file

2. **Extract PHP**
   - Extract to `C:\php`

3. **Add to PATH**
   - Press `Win + X`, select "System"
   - Click "Advanced system settings"
   - Click "Environment Variables"
   - Under "System variables", find "Path"
   - Click "Edit"
   - Click "New"
   - Add: `C:\php`
   - Click "OK" on all windows

4. **Verify Installation**
   - Open a NEW PowerShell window
   - Type: `php -v`
   - You should see PHP version info

---

## 🔧 Installing Composer (Optional but Recommended)

1. **Download Composer**
   - Go to: https://getcomposer.org/download/
   - Click "Composer-Setup.exe" for Windows

2. **Run the Installer**
   - Follow the installation wizard
   - It will find your PHP installation automatically

3. **Verify Installation**
   ```powershell
   composer --version
   ```

4. **Install Project Dependencies**
   ```powershell
   cd "C:\Users\User PC\Desktop\HNG 13\Ticket-flow-twig"
   composer install
   ```

---

## 🎯 Testing the Application

### 1. Landing Page
- URL: http://localhost:8000/
- Features: Hero section, features showcase, responsive design

### 2. Sign Up
- URL: http://localhost:8000/signup
- Create a new account with:
  - Full name (min 2 characters)
  - Valid email
  - Password (min 8 chars, uppercase, lowercase, number)

### 3. Login
- URL: http://localhost:8000/login
- Use demo account or your new account

### 4. Dashboard
- URL: http://localhost:8000/dashboard
- View ticket statistics
- See recent activity

### 5. Manage Tickets
- URL: http://localhost:8000/tickets
- Create new tickets
- Edit existing tickets
- Delete tickets
- Change ticket status

---

## 🐛 Troubleshooting

### "PHP is not recognized"
- Make sure PHP is installed
- Make sure PHP is added to your PATH
- Restart your PowerShell/Command Prompt after adding to PATH

### "Twig library not found"
- Run `composer install` if you have Composer
- Or manually download Twig as described in Option B above
- Make sure the folder structure is: `vendor/twig/twig/src/`

### "Address already in use"
- Another application is using port 8000
- Try a different port:
  ```powershell
  php -S localhost:8080 -t public
  ```
- Then access: http://localhost:8080

### Database errors
- Make sure the `data` folder exists
- The database file will be created automatically
- If issues persist, delete `data/ticketflow.db` and restart

### Permission errors
- Run PowerShell as Administrator
- Or change the project location to a folder where you have write permissions

---

## 🎨 Customization Tips

### Change Colors
Edit `public/css/style.css`:
- Find `.bg-indigo-600` and change to your color
- Find `.text-indigo-600` and change to your color

### Modify Templates
Edit files in `templates/` folder:
- `landing.twig` - Home page
- `login.twig` - Login form
- `signup.twig` - Registration form
- `dashboard.twig` - Dashboard
- `tickets.twig` - Ticket management

### Add New Pages
1. Create new template in `templates/`
2. Add route in `public/index.php`
3. Add navigation link in sidebar

---

## 📚 Project Resources

- **Main Documentation:** README.md
- **Installation Guide:** INSTALL.md
- **Project Summary:** PROJECT-SUMMARY.md
- **This Guide:** QUICKSTART.md

---

## 🆘 Still Having Issues?

Check these common solutions:

1. **Make sure you're in the project directory:**
   ```powershell
   cd "C:\Users\User PC\Desktop\HNG 13\Ticket-flow-twig"
   ```

2. **Verify folder structure:**
   ```
   Ticket-flow-twig/
   ├── public/
   │   └── index.php
   ├── src/
   ├── templates/
   └── vendor/ (if using Composer)
   ```

3. **Check PHP extensions:**
   - SQLite should be enabled (usually is by default)
   - PDO should be enabled (usually is by default)

4. **Try the demo account first:**
   - Email: demo@ticketflow.com
   - Password: password123

---

**Happy coding! 🚀**

If everything is working, you should see:
1. ✅ Landing page loads
2. ✅ Can sign up
3. ✅ Can log in
4. ✅ Dashboard shows stats
5. ✅ Can create/edit/delete tickets

Enjoy your TicketFlow application! 🎉

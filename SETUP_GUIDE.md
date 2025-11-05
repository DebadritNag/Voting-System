# Voter's Club - Setup & Installation Guide

## System Requirements

- Windows with XAMPP (PHP 8.2+, MySQL)
- Composer
- Node.js & npm (optional, for building assets)
- Gmail account with App Password (for email verification)

## Step 1: Initial Setup

### 1.1 Clone/Download the Project
```bash
cd c:\xampp\htdocs\
# Copy project files to 'Voters Club' directory
```

### 1.2 Install Dependencies
```bash
cd "Voters Club"
composer install
```

### 1.3 Generate Application Key
```bash
php artisan key:generate
```

### 1.4 Create Database
```bash
# Start MySQL from XAMPP Control Panel
# Create database using phpMyAdmin or command line:
# mysql -u root
# CREATE DATABASE voters_club;
# EXIT;
```

### 1.5 Run Migrations
```bash
php artisan migrate
```

### 1.6 Seed Sample Data (Optional)
```bash
php artisan db:seed --class=ChatResponseSeeder
```

## Step 2: Email Configuration (Important for 2FA)

### Option A: Using Gmail (Recommended)

1. **Generate Gmail App Password:**
   - Go to https://myaccount.google.com/apppasswords
   - Select "Mail" and "Windows Computer"
   - Google will generate a 16-character password
   - Copy this password

2. **Update `.env` file:**
   ```env
   MAIL_MAILER=smtp
   MAIL_SCHEME=tls
   MAIL_HOST=smtp.gmail.com
   MAIL_PORT=587
   MAIL_USERNAME=your_email@gmail.com
   MAIL_PASSWORD=xxxx xxxx xxxx xxxx
   MAIL_FROM_ADDRESS="admin@votersclub.com"
   MAIL_FROM_NAME="Voter's Club"
   ```

3. **Test Email Configuration:**
   ```bash
   php artisan tinker
   > Mail::send([], [], fn($msg) => $msg->to('test@example.com')->subject('Test')->html('Hello'));
   > exit
   ```

### Option B: Using Local Development (Log Driver)

For testing without email:
```env
MAIL_MAILER=log
```
Emails will be logged to `storage/logs/laravel.log`

### Option C: Using Mailtrap

1. Create account at https://mailtrap.io
2. Get SMTP credentials
3. Update `.env`:
   ```env
   MAIL_MAILER=smtp
   MAIL_SCHEME=tls
   MAIL_HOST=smtp.mailtrap.io
   MAIL_PORT=2525
   MAIL_USERNAME=your_username
   MAIL_PASSWORD=your_password
   ```

## Step 3: Start the Application

```bash
# Terminal 1: Start Laravel Development Server
cd "c:\xampp\htdocs\Voters Club"
php artisan serve --host=127.0.0.1 --port=8000

# Terminal 2 (if using Vite): Build assets
npm run dev
```

Access the application at: **http://127.0.0.1:8000**

## Step 4: Create Test Accounts

### Via Web Interface:
1. Go to Registration page
2. Choose role: "Voter" or "Admin"
3. Choose security: "Normal Registration" or "2FA Email Verification"
4. Fill in details and submit

### Via Tinker:
```bash
php artisan tinker

# Create a test voter
> App\Models\User::create([
    'name' => 'John Voter',
    'email' => 'voter@test.com',
    'password' => bcrypt('password'),
    'role' => 'voter',
    'email_verified_at' => now(),
  ]);

# Create a test admin
> App\Models\User::create([
    'name' => 'Admin User',
    'email' => 'admin@test.com',
    'password' => bcrypt('password'),
    'role' => 'admin',
    'email_verified_at' => now(),
  ]);

> exit
```

## Step 5: Feature Configuration

### Theme Toggle
- Located in navigation bar (sun/moon icon)
- Persisted using localStorage
- Works in light and dark modes

### Language Support
- Supported languages: English, हिन्दी (Hindi), বাংলা (Bengali)
- Select from language dropdown in navigation
- Preference saved to localStorage

### Email Verification (2FA)

#### For Normal Registration:
- User is auto-logged in after signup
- No email verification required

#### For 2FA Email Verification:
1. User registers with "2FA Email Verification" option
2. Redirected to verification notice page
3. Email is sent with verification link
4. User clicks link in email
5. Email is marked as verified
6. User can login

**If using Log driver:**
- Check `storage/logs/laravel.log` for verification link
- Copy the link and paste in browser

### Vibe Coder Chat Assistant
- Floating chat bubble (💬 icon) in bottom right
- Provides keyword-based responses
- Available to authenticated users
- Admin can manage responses in dashboard

### Admin Features
- Create/manage elections
- Add candidates to elections  
- View analytics and voting participation
- Manage user reports
- Configure chat responses

### Voter Features
- Browse active elections
- Cast votes (one vote per election)
- View voting results
- Submit issue reports
- Customize theme and language

## Step 6: Database Backup

```bash
# Backup database
mysqldump -u root voters_club > backup.sql

# Restore database
mysql -u root voters_club < backup.sql
```

## Troubleshooting

### "SQLSTATE[HY000]: General error: 1030" Error
- Increase stack size in PHP configuration
- Edit `C:\xampp\php\php.ini`:
  ```ini
  memory_limit = 512M
  ```

### Email Not Sending
1. Check `.env` configuration
2. Verify Gmail App Password is correct
3. Ensure less secure apps is enabled (if applicable)
4. Check `storage/logs/laravel.log` for errors

### Dark Mode Not Working
- Clear browser cache (Ctrl+Shift+Delete)
- Check localStorage in DevTools (F12)
- Theme should be under "theme" key

### Language Not Changing
- Language preference is saved but full i18n requires additional implementation
- Currently shows UI in English with text stored for translation

### 2FA Email Not Received
- Check spam/junk folder
- Verify MAIL_FROM_ADDRESS is correct
- Check application logs: `storage/logs/laravel.log`

## Security Notes

- Store `.env` file securely - never commit to git
- Use strong passwords
- Enable 2FA for production
- Regularly backup database
- Keep Laravel and dependencies updated

## Production Deployment

```bash
# Build assets
npm run build

# Optimize application
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Run migrations (fresh database)
php artisan migrate:fresh --seed
```

## Support & Documentation

- Laravel: https://laravel.com/docs
- Tailwind CSS: https://tailwindcss.com
- phpMailer: https://github.com/PHPMailer/PHPMailer

## Common Commands

```bash
# Run tests
php artisan test

# Clear caches
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# View database tables
php artisan tinker
> DB::connection()->getPdo()->query("SHOW TABLES")->fetchAll();

# Troubleshoot
php artisan tinker
> DB::table('users')->get();
```

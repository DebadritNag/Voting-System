# Ngrok Setup Guide for Voter's Club Laravel App

This guide explains how to properly configure your Laravel application to work with ngrok while preserving CSS, JavaScript, and image assets.

## ✅ What's Been Done

The following changes have been automatically applied to fix ngrok-related CSS/JS loading issues:

### 1. **Updated .env File**
- Added `TRUST_PROXIES=*` configuration
- Added `TRUST_HOSTS=localhost,127.0.0.1,.ngrok.io` for trusted proxy headers

### 2. **Updated Vite Configuration** (`vite.config.js`)
- Added ngrok URL detection
- Configured HMR (Hot Module Replacement) for ngrok HTTPS connections
- Properly handles WebSocket connections via WSS (WebSocket Secure)

### 3. **Updated Bootstrap Configuration** (`bootstrap/app.php`)
- Added `trustProxies()` middleware with proper headers
- Ensures ngrok HTTPS requests are properly handled

### 4. **Enhanced AppServiceProvider** (`app/Providers/AppServiceProvider.php`)
- Automatic ngrok URL detection from request headers
- Forces HTTPS scheme for asset URLs when running through ngrok
- Handles both `.ngrok.io` and `.ngrok-free.app` domains

### 5. **Asset Helpers**
- All CSS/JS/image paths use Laravel's `asset()` helper
- No hardcoded `/css/` or `/js/` paths in templates

---

## 🚀 How to Use with Ngrok

### Step 1: Start Your Laravel Development Server

```bash
composer run dev
```

This command starts:
- Laravel development server (localhost:8000)
- Vite dev server (for asset compilation)
- Queue listener
- Pail logger

### Step 2: Start Ngrok in a New Terminal

```bash
ngrok http 8000
```

This will output something like:
```
Session Status    online
Account           [your account]
Version           3.0.0
Region            us
Forwarding        https://your-random-id.ngrok.io -> http://localhost:8000
```

### Step 3: Configure Your Environment (IMPORTANT)

Update your `.env` file with the ngrok URL:

```env
# Example - replace with your actual ngrok URL
NGROK_URL=https://your-random-id.ngrok.io
```

### Step 4: Clear Configuration Cache

Run these commands in your Laravel project directory:

```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
```

### Step 5: Access Your App

Open your browser and visit: `https://your-random-id.ngrok.io`

---

## ✅ Verification Checklist

After completing the setup, verify that everything works:

- [ ] **CSS loads** - The page has proper styling (dark/light theme works)
- [ ] **JavaScript works** - Sidebar toggle, theme toggle, language selector all function
- [ ] **Images load** - All icons from Font Awesome display correctly
- [ ] **No 404 errors** - Open DevTools (F12) → Network tab and check for failed requests
- [ ] **No console errors** - Check DevTools → Console for JavaScript errors

### Debug Console Errors

If you see 404 errors in the Network tab:

1. Check if URLs are loading from the ngrok domain (e.g., `https://your-id.ngrok.io/css/...`)
2. Verify that `NGROK_URL` is set correctly in `.env`
3. Run `php artisan config:clear` again
4. Restart your `composer run dev` server

---

## 🔧 Troubleshooting

### Problem: CSS/JS files return 404

**Solution:**
1. Ensure `NGROK_URL` is set in `.env`
2. Run `php artisan config:clear`
3. Clear browser cache (Ctrl+Shift+Delete)
4. Restart `composer run dev`

### Problem: Vite hot reload not working

**Solution:**
1. The `vite.config.js` is configured to handle ngrok HMR
2. Make sure `NGROK_URL` includes the full HTTPS URL
3. The HMR will connect via WSS (WebSocket Secure) through ngrok

### Problem: Trusted Host errors in Laravel logs

**Solution:**
1. Verify `TRUST_HOSTS` includes `.ngrok.io` or `.ngrok-free.app`
2. Check your actual ngrok domain and add it if different
3. `TRUST_PROXIES=*` should accept all proxies (safe in development)

### Problem: Session/Cookie issues

**Solution:**
1. Sessions are stored in the database (configured in `.env`)
2. Cookies should work across ngrok with same-site settings
3. If issues persist, check `SESSION_DOMAIN` in `.env` - leave it empty for ngrok

---

## 📝 Configuration Reference

### .env Settings for Ngrok

```env
# Your actual ngrok URL
NGROK_URL=https://your-random-id.ngrok.io

# Trust all proxies (safe for development)
TRUST_PROXIES=*

# Trusted hosts for ngrok
TRUST_HOSTS=localhost,127.0.0.1,.ngrok.io

# Keep session secure
SESSION_DOMAIN=        # Leave empty for ngrok
SESSION_SECURE=false   # ngrok handles HTTPS
SESSION_SAME_SITE=lax
```

### Important: When Ngrok URL Changes

Every time you restart ngrok, you get a new URL. You'll need to:

1. Update `NGROK_URL` in `.env`
2. Run `php artisan config:clear`
3. Clear browser cache
4. Refresh the page

**Pro Tip:** Use ngrok paid plan to get a static URL and avoid this step.

---

## 🌐 How It Works

1. **Browser requests** come through ngrok HTTPS to your Laravel app
2. **AppServiceProvider** detects ngrok domain and forces HTTPS for `asset()` URLs
3. **Trusted Proxies** middleware extracts real client IP from ngrok headers
4. **Vite** is configured to connect via WSS for hot reload
5. **Assets** are served from your Laravel app with correct HTTPS URLs

---

## 📚 Additional Resources

- [Ngrok Official Documentation](https://ngrok.com/docs)
- [Laravel Asset Helper](https://laravel.com/docs/11.x/helpers#method-asset)
- [Laravel Trusted Proxies](https://laravel.com/docs/11.x/requests#configuring-trusted-proxies)
- [Vite Documentation](https://vitejs.dev)

---

## Need Help?

If you encounter issues:

1. Check the DevTools Network tab for failed requests
2. Check Laravel logs: `storage/logs/laravel.log`
3. Verify all configuration steps above were completed
4. Ensure `NGROK_URL` is set and `config:clear` was run


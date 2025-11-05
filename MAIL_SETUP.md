# Email & PHPMailer Configuration Guide

## Quick Setup (5 Minutes)

### Using Gmail (Free & Recommended)

1. **Enable 2-Step Verification on Gmail**
   - Go to: https://myaccount.google.com/security
   - Scroll to "How you sign in to Google"
   - Enable "2-Step Verification"

2. **Generate App Password**
   - Go to: https://myaccount.google.com/apppasswords
   - Select App: "Mail"
   - Select Device: "Windows Computer"
   - Click "Generate"
   - Copy the 16-character password shown

3. **Update `.env` File**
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

4. **Test Connection**
   ```bash
   php artisan tinker
   > Mail::raw('Test Email', fn($msg) => $msg->to('test@gmail.com')->subject('Test'));
   > exit
   ```

---

## Alternative: Mailtrap (Free Testing Service)

1. **Create Account**
   - Go to: https://mailtrap.io
   - Sign up with email
   - Verify email

2. **Get SMTP Credentials**
   - Dashboard → Select Inbox
   - Click "Show Credentials"
   - Select "Laravel" from dropdown

3. **Update `.env` File**
   ```env
   MAIL_MAILER=smtp
   MAIL_SCHEME=tls
   MAIL_HOST=smtp.mailtrap.io
   MAIL_PORT=465
   MAIL_USERNAME=your_mailtrap_username
   MAIL_PASSWORD=your_mailtrap_password
   MAIL_FROM_ADDRESS="admin@votersclub.com"
   MAIL_FROM_NAME="Voter's Club"
   ```

4. **View Sent Emails**
   - Check Mailtrap Inbox
   - All emails sent will appear there
   - Copy verification links from email body

---

## Local Development (Log Driver)

For testing without sending real emails:

1. **Update `.env` File**
   ```env
   MAIL_MAILER=log
   ```

2. **Find Verification Link**
   - Check `storage/logs/laravel.log`
   - Search for "verification"
   - Copy the URL and open in browser

---

## PHPMailer Integration (Advanced)

### What is PHPMailer?

PHPMailer is a widely-used library for sending emails in PHP. Laravel uses it internally via its Mail facade.

### Using PHPMailer Directly

If you want more control, create a custom notification class:

```php
<?php
// app/Mail/VerificationEmail.php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class VerificationEmail extends Mailable
{
    use SerializesModels;

    public $user;
    public $verificationUrl;

    public function __construct($user, $verificationUrl)
    {
        $this->user = $user;
        $this->verificationUrl = $verificationUrl;
    }

    public function build()
    {
        return $this->markdown('emails.verify-email')
                    ->subject('Verify Your Email Address')
                    ->with([
                        'user' => $this->user,
                        'url' => $this->verificationUrl,
                    ]);
    }
}
```

### Send Custom Email

```php
// In your controller or job
use App\Mail\VerificationEmail;
use Illuminate\Support\Facades\Mail;

Mail::send(new VerificationEmail($user, $verificationUrl));
```

---

## Troubleshooting

### "SMTP connection refused"
- Check if XAMPP is running
- Verify MAIL_HOST and MAIL_PORT
- Firewall might be blocking port 587

### "Authentication failed"
- Gmail: Ensure App Password is 16 characters (with spaces)
- Mailtrap: Use credentials from dashboard
- Check for typos in MAIL_USERNAME

### "Email Not Received"
1. Check spam folder
2. Review application logs: `storage/logs/laravel.log`
3. Test with `php artisan tinker`
4. Verify sender address (MAIL_FROM_ADDRESS)

### "Too many login attempts"
- Gmail blocks multiple failed login attempts
- Wait 30 minutes or generate new App Password
- Use Mailtrap for testing instead

### "Local (Log) Driver Not Working"
- Ensure `storage/logs/` directory is writable
- Check file permissions: `chmod 777 storage/logs/`
- Check `storage/logs/laravel.log` for content

---

## Mail Configuration Checklist

- [ ] Choose mail service (Gmail/Mailtrap/Local)
- [ ] Update `.env` with credentials
- [ ] Restart Laravel server (`Ctrl+C` then run `php artisan serve` again)
- [ ] Test sending email
- [ ] Clear Laravel config cache: `php artisan config:clear`
- [ ] Test 2FA registration
- [ ] Verify emails are received

---

## Environment Variables Reference

```env
# SMTP Configuration
MAIL_MAILER=smtp           # Driver: smtp, log, mailgun, sendmail
MAIL_SCHEME=tls            # Encryption: tls, ssl, or null
MAIL_HOST=smtp.gmail.com   # SMTP server
MAIL_PORT=587              # Port: 587 (TLS), 465 (SSL)
MAIL_USERNAME=email        # Email or username
MAIL_PASSWORD=password     # Password or app password
MAIL_FROM_ADDRESS=admin@votersclub.com  # Sender email
MAIL_FROM_NAME="Voter's Club"           # Sender name
```

---

## Gmail Security Settings

### Allow Less Secure Apps (If Needed)
- Go to: https://myaccount.google.com/security
- Look for "Less secure app access"
- Enable if App Passwords don't work

### Disable 2FA (Not Recommended)
- If you can't generate App Password
- Settings → Security → 2-Step Verification → Disable
- Not recommended for production

---

## Testing Email Functionality

### Command Line Test
```bash
php artisan tinker

# Send test email
> Mail::raw('This is a test email', function($msg) {
  $msg->to('your_email@gmail.com')
      ->subject('Test Email from Voter\'s Club');
});

# Should output: true
> exit
```

### Verify Email Verification
1. Register with "2FA Email Verification"
2. Check email inbox or logs
3. Click verification link
4. You should be logged in

---

## Production Recommendations

- Use Gmail App Passwords
- Don't store passwords in code
- Use `.env` for sensitive data
- Enable 2FA on email account
- Monitor mail logs regularly
- Set up email alerts for failures
- Use verified sender addresses

---

## Resources

- Laravel Mail: https://laravel.com/docs/mail
- PHPMailer: https://github.com/PHPMailer/PHPMailer
- Gmail App Passwords: https://support.google.com/accounts/answer/185833
- Mailtrap: https://mailtrap.io/docs

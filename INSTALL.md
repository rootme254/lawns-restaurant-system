# ═══════════════════════════════════════════════════
#  THE LAWNS RESTAURANT AUTOMATION SYSTEM
#  Complete Fresh Installation Guide
# ═══════════════════════════════════════════════════

## WHAT THIS SYSTEM INCLUDES
- Online booking form (guests can book without logging in)
- Admin dashboard with all bookings
- Email confirmations, reminders, upsell, follow-up
- WhatsApp notifications via CallMeBot
- SMS via Africa's Talking
- Loyalty points system (Bronze / Silver / Gold)
- Staff shift scheduler (14-day view)
- Analytics dashboard with charts
- Email marketing campaigns
- Google Reviews automation (4-5 star guests get a review link)
- Table capacity management (no overbooking)
- Real PHP authentication (no hardcoded passwords)
- Auto daily reminders via Windows Task Scheduler

---

## BEFORE YOU START — Install These

| Software | Where to download | Notes |
|---|---|---|
| XAMPP | https://www.apachefriends.org | Choose PHP 8.x version |
| Node.js | https://nodejs.org | Choose LTS version |

Install both before continuing.

---

## ═══ STEP 1 — Copy Project Files ═══

1. Unzip this file — you get a folder called `lawns-complete`
2. Rename the folder from `lawns-complete` to `lawns`
3. Copy the `lawns` folder into:
   ```
   C:\xampp\htdocs\
   ```

Final result:
```
C:\xampp\htdocs\lawns\
  api\
  cron\
  frontend\
  book.php
  booking-confirmation.php
  cancel.php
  feedback.php
  database_setup.sql
  composer.json
  INSTALL.md
```

---

## ═══ STEP 2 — Start XAMPP ═══

1. Open XAMPP Control Panel (search it in Windows Start)
2. Click START next to Apache
3. Click START next to MySQL
4. Both must show green lights

---

## ═══ STEP 3 — Create the Database ═══

1. Open your browser and go to:
   http://localhost/phpmyadmin

2. Click the SQL tab at the very top

3. Open `database_setup.sql` from your lawns folder
   (right-click → Open with → Notepad)

4. Press Ctrl+A to select all, then Ctrl+C to copy

5. Click inside the SQL box in phpMyAdmin and press Ctrl+V to paste

6. Click the Go button

7. You should see `lawns_db` appear in the left sidebar with 11 tables

---

## ═══ STEP 4 — Install PHPMailer ═══

1. Open Command Prompt
   (press Windows key, type "cmd", press Enter)

2. Run these commands one by one:
   ```
   cd C:\xampp\htdocs\lawns
   php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
   php composer-setup.php
   php composer.phar install
   ```

3. Wait until it finishes — you will see a `vendor\` folder appear

   If you already have composer installed globally, just run:
   ```
   cd C:\xampp\htdocs\lawns
   composer install
   ```

---

## ═══ STEP 5 — Configure Your Email ═══

1. Open:
   ```
   C:\xampp\htdocs\lawns\api\mailer.php
   ```

2. Find these lines and update them:
   ```php
   $mail->Username = 'your-gmail@gmail.com';
   $mail->Password = 'your-app-password';
   ```
   Also update:
   ```php
   $mail->setFrom('your-gmail@gmail.com', 'The Lawns Restaurant');
   ```

### How to get a Gmail App Password:
1. Go to https://myaccount.google.com
2. Click Security in the left menu
3. Turn on 2-Step Verification (if not already on)
4. Search "App passwords" in the search bar
5. Click App passwords
6. Select Mail → Generate
7. Copy the 16-character password (with spaces e.g. "abcd efgh ijkl mnop")
8. Paste it as the Password in mailer.php

---

## ═══ STEP 6 — Build the React Frontend ═══

1. Open Command Prompt

2. Run these commands:
   ```
   cd C:\xampp\htdocs\lawns\frontend
   npm install
   npm run build
   ```

3. Wait for "build complete" message (takes 1-2 minutes)

4. Copy the built files to the lawns root:
   ```
   xcopy C:\xampp\htdocs\lawns\dist\* C:\xampp\htdocs\lawns\ /E /Y /I
   ```

---

## ═══ STEP 7 — Open the App ═══

Go to: http://localhost/lawns/

You should see the login screen.

Login credentials:
| Role | Email | Password |
|---|---|---|
| Admin | admin@thelawns.co.ke | admin123 |
| Staff | staff@thelawns.co.ke | staff123 |

---

## ═══ STEP 8 — Test Email ═══

Go to: http://localhost/lawns/api/test_mail.php

You should see a green SUCCESS message and receive a test email.

---

## ═══ STEP 9 — Set Up WhatsApp (CallMeBot) ═══

1. Save this number in your phone contacts:
   +34 644 59 78 04
   (name it "CallMeBot")

2. Send this exact message to that number via WhatsApp:
   I allow callmebot to send me messages

3. Wait 1-2 minutes — you will receive your API key

4. Open phpMyAdmin → lawns_db → settings table
5. Update these two rows:
   - callmebot_phone  → your WhatsApp number (e.g. +254712345678)
   - callmebot_apikey → the key you received from CallMeBot

---

## ═══ STEP 10 — Set Up Google Reviews (optional) ═══

1. Go to https://business.google.com
2. Find your restaurant listing
3. Click "Get more reviews" → copy the short review link
4. Open phpMyAdmin → lawns_db → settings table
5. Update `google_reviews_url` with your link

After this, any guest who leaves 4 or 5 stars on the feedback form
will automatically receive an email with a Google Reviews link.

---

## ═══ STEP 11 — Set Up Daily Auto-Reminders ═══

This makes reminders send automatically every day at 9am.

1. Press Windows key → search "Task Scheduler" → open it
2. Click "Create Basic Task" in the right panel
3. Fill in:
   - Name: The Lawns Daily Reminders
   - Trigger: Daily
   - Start time: 9:00 AM
   - Action: Start a program
   - Program: C:\xampp\php\php.exe
   - Arguments: C:\xampp\htdocs\lawns\cron\reminders.php
   - Start in: C:\xampp\htdocs\lawns\cron
4. Click Finish

To test manually (open Command Prompt and run):
```
C:\xampp\php\php.exe C:\xampp\htdocs\lawns\cron\reminders.php
```

---

## ═══ STEP 12 — Set Capacity Limit ═══

Default is 20 guests per time slot.
To change it:
Open phpMyAdmin → lawns_db → settings table
Update `max_covers_per_slot` to your desired number.

---

## USEFUL URLS

| Page | URL |
|---|---|
| Main App | http://localhost/lawns/ |
| Public Booking | http://localhost/lawns/book.php |
| phpMyAdmin | http://localhost/phpmyadmin |
| Email Test | http://localhost/lawns/api/test_mail.php |

---

## TROUBLESHOOTING

### Blank screen at http://localhost/lawns/
Run the build again:
```
cd C:\xampp\htdocs\lawns\frontend
npm run build
xcopy C:\xampp\htdocs\lawns\dist\* C:\xampp\htdocs\lawns\ /E /Y /I
```
Then press Ctrl+Shift+R to hard refresh.

### "Booking failed — check PHP server"
- Make sure MySQL is running (green) in XAMPP
- Make sure lawns_db exists in phpMyAdmin
- If missing, repeat Step 3

### "assets not found" / JS 404 error
Run the xcopy command again from Step 6.

### Email not sending
- Check Gmail App Password is correct in mailer.php
- Check vendor\ folder exists (repeat Step 4)
- Visit http://localhost/lawns/api/test_mail.php for exact error

### WhatsApp not sending
- Make sure you sent the activation message to CallMeBot first
- Check callmebot_apikey is set in the settings table
- Phone number must include country code: +254...

### Database connection failed
Open api\db.php and confirm:
```php
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'lawns_db';
```

---

## SYSTEM OVERVIEW

### Tabs in the Admin Dashboard
| Tab | Access | Description |
|---|---|---|
| Dashboard | Admin + Staff | Overview, pipeline, upcoming bookings |
| Bookings | Admin + Staff | All bookings, automation triggers |
| Email Marketing | Admin only | Send campaigns to subscriber list |
| Analytics | Admin only | Charts — peak hours, busiest days, occasions |
| Shifts | Admin + Staff | 14-day staff scheduling |
| Loyalty | Admin only | Points leaderboard, redeem points |
| New Booking | All | Create a booking |

### Loyalty Tiers
| Tier | Points Required |
|---|---|
| Bronze | 0 – 399 |
| Silver | 400 – 999 |
| Gold | 1000+ |

Points earned: 10 per guest per visit (minimum 10)
Redemption: 1 point = KES 0.50 discount

### Automation Steps Per Booking
1. Instant confirmation (email + WhatsApp if configured)
2. 24-hour reminder (email + WhatsApp, auto via cron)
3. Occasion upsell (for birthdays, anniversaries etc)
4. Post-visit follow-up + feedback form + 10% off next visit
5. Google Reviews email (auto for 4-5 star feedback)

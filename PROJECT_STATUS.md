# The Lawns Restaurant Automation System
## Project Status — April 2026

---

## 🟢 System Status: LIVE (localhost)

The system is fully operational on XAMPP local development.
Hosting migration to live server is the next milestone.

---

## ✅ Completed Features

### Core System
- [x] React + Vite frontend (warm white & gold theme)
- [x] PHP 8 / MySQL backend on XAMPP
- [x] `lawns_db` database with 11 tables
- [x] `ob_start()` buffer management — clean JSON responses
- [x] CORS headers configured
- [x] Vite base path set to `/lawns/` for subdirectory deployment

### Authentication & Access Control
- [x] Real PHP session-based authentication (replaces hardcoded credentials)
- [x] 4-role access system: Admin / Manager / Staff / Waiter
- [x] Invite code system for staff self-registration
- [x] Admin: create, edit, reset password, delete users
- [x] Role-based tab visibility per user role
- [x] Dark moody login page (split layout — cocktail photo + form)
- [x] "Create Account" tab with invite code validation

### Booking System
- [x] Public booking page (`book.php`) — no login required
- [x] Online booking form with occasion selection
- [x] Table capacity management — max covers per time slot
- [x] Deposit requirement for groups of 6+ guests
- [x] Cancel token generated per booking
- [x] Booking confirmation landing page (`booking-confirmation.php`)
- [x] Guest cancellation page (`cancel.php`) — token-based
- [x] Booking delete with cascade (automations, subscribers, message_log)

### Email Automation (PHPMailer + Gmail SMTP)
- [x] Instant confirmation email on booking
- [x] 24-hour reminder email
- [x] Occasion upsell email (birthdays, anniversaries)
- [x] Post-visit follow-up email + 10% discount offer
- [x] Feedback form (`feedback.php`) — star ratings per category
- [x] Google Reviews auto-email for 4-5 star ratings
- [x] Email campaign system (5 types: newsletter, birthday, re-engagement, festival, new menu)
- [x] Subscriber list auto-built from bookings

### WhatsApp (CallMeBot API)
- [x] `whatsapp.php` built
- [x] Confirmation message template
- [x] Reminder message template
- [x] Fires on booking creation if API key configured
- [ ] Admin WhatsApp API key entry UI (currently set via DB/settings table)

### SMS (Africa's Talking)
- [x] `sms.php` built
- [x] Confirmation SMS template
- [x] Reminder SMS template
- [ ] Africa's Talking account live (pending client setup)

### Loyalty System
- [x] Points auto-awarded on every booking (10 pts per guest)
- [x] Bronze / Silver / Gold tier thresholds
- [x] Tier auto-calculated on every booking
- [x] Loyalty tab — guest leaderboard sorted by points
- [x] Transaction history (earn + redeem)
- [x] Admin can redeem points for guest at table
- [x] Loyalty data integrated into booking flow (no separate API call)

### Staff Shift Scheduler
- [x] 14-day forward view
- [x] Booking count + guest count per day
- [x] ⚠️ Warning when bookings exist but no staff scheduled
- [x] Admin can add / delete shifts
- [x] Staff can view shifts (read-only)

### Analytics Dashboard
- [x] KPI cards (total bookings, this month, guests served, group bookings)
- [x] 30-day area chart (booking trend)
- [x] Peak hours bar chart (gold highlight on peak hour)
- [x] Busiest days bar chart
- [x] Occasions donut chart
- [x] Cancellation rate
- [x] Recharts library integrated

### Automated Cron Reminders
- [x] `cron/reminders.php` built
- [x] Sends email + WhatsApp reminders for tomorrow's bookings
- [x] Only fires for bookings where reminder not yet sent
- [ ] Windows Task Scheduler configured (pending per-client setup)

### Settings System
- [x] `settings` table in DB (key-value store)
- [x] `settings.php` API (GET + POST)
- [x] Keys: max_covers_per_slot, restaurant_name, restaurant_phone, google_reviews_url, callmebot_phone, callmebot_apikey, africastalking_key

### User Management (Admin tab)
- [x] Full user table with name, email, role, active status, last login
- [x] Create user form (name, email, password, role)
- [x] Edit user (name, email, role, active/inactive toggle)
- [x] Reset any user's password
- [x] Delete any user (cannot delete self)
- [x] Invite codes — generate per role with usage limits and expiry
- [x] Invite code revocation
- [x] Role permissions guide card

---

## 🔴 Known Issues

| Issue | Status | Fix |
|---|---|---|
| Login returns "Invalid email or password" | Investigating | Run `generate_hash.php` to regenerate correct bcrypt hash for `admin123` |
| WhatsApp not sending | Pending setup | Add `callmebot_apikey` to settings table in phpMyAdmin |
| Cron reminders manual only | Pending | Configure Windows Task Scheduler per INSTALL.md Step 11 |

---

## 📁 File Structure

```
C:\xampp\htdocs\lawns\
  api\
    auth.php                ← PHP session login / register / logout
    bookings.php            ← Booking CRUD + capacity check + loyalty
    automations.php         ← Manual email trigger per step
    analytics.php           ← Dashboard chart data
    campaigns.php           ← Email marketing campaigns
    capacity.php            ← Slot availability check
    db.php                  ← MySQL connection + CORS + ob_start
    delete.php              ← Cascade delete booking
    loyalty.php             ← Points earn / redeem
    mailer.php              ← PHPMailer email templates
    settings.php            ← Restaurant settings CRUD
    shifts.php              ← Staff shift CRUD
    sms.php                 ← Africa's Talking SMS
    subscribers.php         ← Email subscriber list
    users.php               ← Admin user management CRUD
    whatsapp.php            ← CallMeBot WhatsApp
    test_mail.php           ← SMTP diagnostic
    test_auth.php           ← Auth diagnostic (12-point check)
    generate_hash.php       ← bcrypt hash generator
  cron\
    reminders.php           ← Daily automated reminder script
  frontend\
    src\
      App.jsx               ← Full React app (1787 lines)
      main.jsx              ← React entry point
    index.html              ← Google Fonts + root div
    vite.config.js          ← base: '/lawns/' for subdirectory
    package.json            ← React + Recharts dependencies
  book.php                  ← Public booking page (no login)
  booking-confirmation.php  ← Guest confirmation landing page
  cancel.php                ← Token-based cancellation
  feedback.php              ← Post-visit feedback + Google Reviews
  composer.json             ← PHPMailer dependency
  database_setup.sql        ← Complete DB setup (11 tables)
  auth_upgrade.sql          ← Users + invite_codes tables
  INSTALL.md                ← Full installation guide
```

---

## 🗄️ Database (lawns_db) — 11 Tables

| Table | Purpose |
|---|---|
| `users` | Staff accounts with roles and bcrypt passwords |
| `invite_codes` | Self-registration codes with role + usage limits |
| `bookings` | All reservations with cancel token + deposit flag |
| `automations` | Email/WhatsApp/SMS sent flags per booking |
| `subscribers` | Auto-built email marketing list |
| `campaigns` | Sent campaign log |
| `message_log` | Full audit trail of every message sent |
| `feedback` | Guest star ratings + Google review sent flag |
| `shifts` | Staff scheduling (14-day view) |
| `loyalty` | Guest points + tier (Bronze/Silver/Gold) |
| `loyalty_transactions` | Points earn/redeem history |
| `settings` | Restaurant configuration key-value store |

---

## 💰 Pricing (SaaS Model)

| Plan | Monthly | Setup Fee | Key Features |
|---|---|---|---|
| Starter | KES 8,000 | KES 20,000 | Booking page, emails, dashboard |
| Growth | KES 15,000 | KES 25,000 | + Loyalty, analytics, shifts, campaigns |
| Premium | KES 25,000 | KES 30,000 | + WhatsApp, SMS, custom domain, branding |

---

## 🎯 Active Pipeline

### Nakuru Targets
| Restaurant | Rating | Status |
|---|---|---|
| Hillcourt Resort & Spa | 4.3★ | Priority #1 — to contact |
| Kijani Kafe | 4.5★ | Priority #2 — to contact |
| Fika & Feast by Ashaki | 4.4★ | Priority #3 — to contact |
| Bava Restaurant | 4.4★ | Secondary target |
| Majid Restaurant | 4.3★ | Secondary target |
| Rozina's at Westside Mall | 4.2★ | Secondary target |

### Enterprise Pipeline
| Prospect | Status | Proposal |
|---|---|---|
| Two Rivers Mall (Nairobi) | Proposal built | 12-slide deck ready |

---

## 📦 Deliverables Built

| File | Description |
|---|---|
| `lawns-COMPLETE-SYSTEM.zip` | Full fresh-install package |
| `lawns-auth-upgrade.zip` | Auth + user management upgrade |
| `lawns-auth-fix.zip` | Fixed auth.php + users.php + hash generator |
| `lawns-v2-upgrades.zip` | WhatsApp + SMS + capacity + Google Reviews |
| `Lawns-Pitch-Deck.pptx` | 9-slide general pitch deck |
| `TwoRivers-Dining-Platform-Proposal.pptx` | 12-slide Two Rivers Mall proposal |
| `database_setup.sql` | Complete DB setup |
| `auth_upgrade.sql` | Auth tables upgrade |

---

## 🔜 Next Steps

### Immediate (This Week)
- [ ] Fix login issue — run `generate_hash.php` and update DB
- [ ] Push project to GitHub
- [ ] Configure WhatsApp via CallMeBot setup
- [ ] Test full booking flow end-to-end on new XAMPP

### Short Term (This Month)
- [ ] Move to live hosting (Hostinger / DigitalOcean)
- [ ] Contact Hillcourt Resort — book demo
- [ ] Contact Kijani Kafe — book demo
- [ ] Contact Two Rivers Mall commercial team
- [ ] Configure Windows Task Scheduler for daily cron

### Medium Term
- [ ] No-show tracking (button to mark guest as no-show)
- [ ] Revenue tracking (bill amount per booking)
- [ ] Cancellation follow-up email
- [ ] Progressive Web App (PWA) — `manifest.json`
- [ ] Multi-restaurant mode (`restaurant_id` in DB)
- [ ] M-Pesa deposit collection integration

---

## 🛠️ Tech Stack

| Layer | Technology |
|---|---|
| Frontend | React 18 + Vite + Recharts |
| Backend | PHP 8.2 |
| Database | MySQL via XAMPP |
| Email | PHPMailer + Gmail SMTP |
| WhatsApp | CallMeBot API |
| SMS | Africa's Talking |
| Auth | PHP sessions + bcrypt |
| Charts | Recharts (AreaChart, BarChart, PieChart) |
| Fonts | Playfair Display + DM Sans |
| Dev environment | XAMPP (Apache 2.4.58, PHP 8.2.12) |

---

## 👤 Developer

**Gerson Maina (Johutsu)**
Email: gersonmaina@gmail.com
Location: Nakuru, Kenya
GitHub: github.com/gersonmaina

---

*Last updated: April 2026*

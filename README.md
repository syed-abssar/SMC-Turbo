# SMC Turbo — Multi-Level Marketing Platform

A complete MLM (Multi-Level Marketing) investment platform built with PHP and MySQL. Users can register, purchase investment plans, earn daily rewards, build a referral network, deposit/withdraw funds, and track earnings through a dashboard.

> **Note:** This project was originally developed in 2023 as an early client project and has been modernized to demonstrate engineering growth, security improvements, and maintainability best practices. The core business logic remains authentic to preserve the project's history.

---

## Features

### User Features
- User registration with email verification
- Secure login/logout with session management
- Investment plan catalog with dynamic plan cards
- Plan purchase using wallet balance
- Multi-level referral commission (5 levels: 8%, 3%, 2%, 1%, 1%)
- Daily reward accrual (0.53% of plan price per day)
- Wallet with deposit/withdraw functionality
- Deposit via USDT TRC20 with transaction screenshot upload
- Withdraw to USDT TRC20 wallet address
- Transaction history and pending request tracking
- Profile management with avatar upload
- Password change and forgot password flow
- Team/Downline viewer

### Admin Features
- Material Dashboard design
- View registered users (with verification status)
- Create, update, and delete investment plans
- Manage deposit requests (accept/decline with email notification)
- Manage withdrawal requests
- Admin password reset flow with email verification

---

## Business Modules

### Multi-Level Referral Commission
| Level | Commission |
|-------|-----------|
| Direct (L1) | 8% of purchase price |
| Level 2 | 3% |
| Level 3 | 2% |
| Level 4 | 1% |
| Level 5 | 1% |

### Daily Reward
- 0.53% of the purchased plan price is credited daily
- Reward is applied on first login of each day
- Credited to both `daily_reward` and `total_amount`

### Wallet
- Total Balance (spendable)
- Deposit Amount (cumulative deposits)
- Withdraw Amount (cumulative withdrawals)
- Minimum deposit: $30
- Minimum withdrawal: $50
- Deposit requires transaction screenshot (image upload)

---

## Architecture

```
smcturbo/
├── admin/             # Admin panel (Material Dashboard)
├── assets/            # Frontend theme assets (HTML5 UP Landed)
├── config/            # Centralized configuration
├── database/          # Schema, seed, migration docs
├── docs/              # Architecture and engineering documentation
├── images/            # Static images and icons
├── partials/          # Deposit/withdraw processing pages
├── profile/           # Authentication, profile, email templates
├── src/               # Shared PHP helpers and utilities
├── uploads/           # User avatar and transaction screenshots
├── index.php          # Landing page
├── dashboard.php      # User dashboard
├── wallet.php         # User wallet
├── my-team.php        # Referral team viewer
├── plans.php          # Investment plans catalog
├── purchaseplan.php   # Plan checkout/purchase
├── support.php        # Contact/support page
├── experience.php     # Business experience page
├── style.css          # Custom styles
├── main.css           # Theme styles (HTML5 UP)
└── card.css           # Plan card styles
```

---

## Technology Stack

| Layer | Technology |
|-------|-----------|
| Backend | PHP 7.4+ (procedural) |
| Database | MySQL 5.7+ / MariaDB 10.3+ |
| Frontend | Bootstrap 5, HTML5, CSS3 |
| JavaScript | Vanilla JS, GSAP, AOS |
| Icons | Font Awesome 6 |
| Email | PHPMailer with SMTP |
| Admin Template | Material Dashboard |

---

## Installation

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher / MariaDB 10.3+
- A web server (Apache / Nginx)
- Composer (optional, for PHPMailer)

### Steps

1. **Clone the repository**
   ```bash
   git clone https://github.com/yourusername/smc-turbo.git
   cd smc-turbo
   ```

2. **Configure environment**
   ```bash
   cp .env.example .env
   # Edit .env with your database and SMTP credentials
   ```

3. **Create the database**
   ```bash
   mysql -u root -p < database/schema.sql
   mysql -u root -p < database/seed.sql
   ```

4. **Configure web server**
   - Point your document root to the project directory
   - Ensure `uploads/` is writable by the web server
   - Enable `mod_rewrite` if using Apache

5. **Install PHPMailer** (if not already present)
   ```bash
   composer require phpmailer/phpmailer
   ```

6. **Access the application**
   - Frontend: `http://localhost/smcturbo/`
   - Admin: `http://localhost/smcturbo/admin/login.php`
   - Default admin: `admin@smcturbo.com` / `admin123`

---

## Configuration

All configuration is centralized in `config/database.php` and `.env`:

| Variable | Default | Description |
|----------|---------|-------------|
| `DB_HOST` | localhost | Database host |
| `DB_USER` | root | Database username |
| `DB_PASS` | (empty) | Database password |
| `DB_NAME` | smc_turbo | Database name |
| `SMTP_HOST` | smtp.gmail.com | SMTP server |
| `SMTP_PORT` | 587 | SMTP port |
| `SMTP_USER` | - | SMTP username |
| `SMTP_PASS` | - | SMTP password |

---

## Screenshots

> Screenshots to be added. Refer to `images/` directory for available assets.

---

## Troubleshooting

| Problem | Solution |
|---------|----------|
| Database connection fails | Verify credentials in `.env` |
| Email not sending | Check SMTP credentials (use Gmail App Password) |
| File upload fails | Ensure `uploads/` is writable (chmod 755) |
| Blank page on admin | Check PHP error logs; ensure `config/database.php` is readable |

---

## Known Limitations

1. **Plain text passwords** — The original code stored passwords in plaintext. A future release will migrate to `password_hash()` and `password_verify()`.
2. **No CSRF tokens** — Forms lack CSRF protection. Ensure admin panel is not publicly accessible.
3. **Procedural PHP** — The codebase uses procedural style without an MVC framework.
4. **Table naming** — The original table names contain typos (`sgin_up`, `trasaction_details`, `withdrwa_details`) that are preserved for backward compatibility.
5. **No prepared statements** — Queries use `mysqli_real_escape_string` rather than prepared statements (partially mitigated).

---

## Roadmap

- [ ] Password hashing migration (bcrypt)
- [ ] CSRF protection
- [ ] Prepared statements / PDO refactor
- [ ] Unit and integration tests
- [ ] REST API endpoints
- [ ] Vue.js or React frontend (optional)
- [ ] Docker setup
- [ ] CI/CD pipeline

---

## License

This project is licensed under the MIT License — see the [LICENSE](LICENSE) file for details.

---

## Acknowledgements

- HTML5 UP for the "Landed" theme
- Creative Tim for the Material Dashboard
- PHPMailer team
- Bootstrap, Font Awesome, GSAP, AOS communities

---

## Version History

| Version | Date | Notes |
|---------|------|-------|
| 1.0.0 | 2023 | Original release (early client project) |
| 1.1.0 | 2026 | Modernization: security, docs, config, cleanup |

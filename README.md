# Government Services Portal

A multi-language web application that allows citizens to apply for government services online. Built with PHP, MySQL, and plain CSS as a graduation project at Salahaddin University — Faculty of Science, Erbil (2026).

---

## Features

- **Multi-role system**: Citizen, Staff, and Admin — each with a dedicated dashboard
- **Multi-language support**: Arabic, Kurdish (Sorani), and English with RTL/LTR switching
- **Service applications**: Citizens can apply for government services and upload supporting documents
- **Request management**: Staff review, approve, or reject citizen applications with notes
- **Admin panel**: Manage services, users, news, and announcements
- **Secure authentication**: PDO prepared statements, `password_hash()`, session protection

## Tech Stack

| Layer    | Technology          |
|----------|---------------------|
| Backend  | PHP 8+ (procedural) |
| Database | MySQL 8 / MariaDB   |
| Frontend | HTML5, CSS3         |
| Server   | Apache + .htaccess  |

## Project Structure

```
government-services-portal/
├── admin/          # Admin dashboard pages
├── auth/           # Login & registration
├── citizen/        # Citizen dashboard & service application
├── staff/          # Staff request review panel
├── includes/       # config.php, auth-check, nav, header, footer
├── languages/      # ar.php, ku.php, en.php
├── css/            # style.css
├── uploads/        # User-uploaded documents (excluded from Git)
└── Government_Services_Portal.sql
```

## Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com//government-services-portal.git
   ```

2. **Move to your web server root** (e.g. `htdocs` or `www`)

3. **Create the database**
   - Open phpMyAdmin or MySQL CLI
   - Import `Government_Services_Portal.sql`

4. **Configure database connection**
   - Open `includes/config.php`
   - Update `$db_host`, `$db_name`, `$db_user`, `$db_pass` to match your environment

5. **Create uploads folder** (if missing)
   ```bash
   mkdir -p uploads/documents
   chmod 755 uploads/documents
   ```

6. **Access the portal**
   ```
   http://localhost/government-services-portal/
   ```

## Demo Accounts

| Role    | Email            | Password    |
|---------|------------------|-------------|
| Admin   | admin@demo.com   | Admin@1234  |
| Staff   | staff@demo.com   | Staff@1234  |

> Register a new account from the homepage to access the Citizen role.

## Screenshots

> *(Add screenshots here after deployment)*

## Roadmap

- [ ] Migrate backend from PHP to Laravel (in progress)
- [ ] Add email notifications for request status updates
- [ ] Add pagination to admin tables
- [ ] Improve mobile responsiveness

## License

This project is open source and available for educational purposes.

---

*Developed by Ahmed Khashman Darwesh — Computer Science, Salahaddin University, Erbil*

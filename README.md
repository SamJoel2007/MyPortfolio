<p align="center">
  <img src="https://capsule-render.vercel.app/api?type=waving&color=0:00C9A7,45:4D8CFF,100:9B5DE5&height=230&section=header&text=DevWithSam&fontSize=68&fontColor=ffffff&animation=fadeIn&desc=Portfolio%20%7C%20Engineering%20%7C%20Creative%20Technology&descAlignY=72" alt="DevWithSam colorful banner" width="100%">
</p>

<p align="center">
  <a href="https://www.php.net/"><img alt="PHP 8+" src="https://img.shields.io/badge/PHP-8%2B-777BB4?style=for-the-badge&logo=php&logoColor=white"></a>
  <a href="https://www.mysql.com/"><img alt="MySQL" src="https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white"></a>
  <a href="https://tailwindcss.com/"><img alt="Tailwind CSS" src="https://img.shields.io/badge/Tailwind_CSS-UI-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white"></a>
  <img alt="Responsive" src="https://img.shields.io/badge/Design-Responsive-14B8A6?style=for-the-badge&logo=googlechrome&logoColor=white">
  <img alt="Admin CMS" src="https://img.shields.io/badge/Admin-CMS-F97316?style=for-the-badge&logo=windowsterminal&logoColor=white">
</p>

<h3 align="center">A personal portfolio and content dashboard for Samraj V</h3>

<p align="center">
  A responsive portfolio for selected projects, engineering experience, technical skills, education, and direct contact.<br>
  Portfolio content is managed through a PHP and MySQL admin dashboard.
</p>

---

## At A Glance

| Area | Details |
| --- | --- |
| Portfolio | About, experience, projects, technical skills, education, and contact |
| Admin | Add, edit, reorder, and delete portfolio entries |
| Contact | Contact form submissions saved in MySQL and viewable in the admin inbox |
| Frontend | HTML, Tailwind CSS, JavaScript, responsive layouts, and motion effects |
| Backend | PHP, MySQLi prepared statements, and PHP sessions |

## Features

- **Portfolio sections:** editable work history, projects, skill groups, and education records.
- **Project browsing:** category filters update automatically from the projects in the database.
- **Contact form:** saves visitor name, topic, and message to the `contact` table.
- **Admin dashboard:** authenticated forms for managing portfolio entries and viewing contact submissions.
- **Seeded content:** the existing portfolio content is imported into CMS tables on first load, only once.
- **Responsive interface:** designed for desktop and mobile screens.

## Technology

<p>
  <img alt="HTML5" src="https://img.shields.io/badge/HTML5-E34F26?style=flat-square&logo=html5&logoColor=white">
  <img alt="JavaScript" src="https://img.shields.io/badge/JavaScript-F7DF1E?style=flat-square&logo=javascript&logoColor=222222">
  <img alt="PHP" src="https://img.shields.io/badge/PHP-777BB4?style=flat-square&logo=php&logoColor=white">
  <img alt="MySQL" src="https://img.shields.io/badge/MySQL-4479A1?style=flat-square&logo=mysql&logoColor=white">
  <img alt="Tailwind CSS" src="https://img.shields.io/badge/Tailwind_CSS-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white">
  <img alt="Font Awesome" src="https://img.shields.io/badge/Font_Awesome-528DD7?style=flat-square&logo=fontawesome&logoColor=white">
</p>

## Run Locally

### Requirements

- PHP 8.0 or newer with `mysqli` enabled
- MySQL or MariaDB
- Apache (XAMPP is an easy local option)

### Setup

1. Place the project folder in your web server document root, such as `C:\xampp\htdocs\SamSpace`.
2. Start Apache and MySQL.
3. Create the database and contact table in phpMyAdmin or the MySQL console:

   ```sql
   CREATE DATABASE IF NOT EXISTS devwithsam
     CHARACTER SET utf8mb4
     COLLATE utf8mb4_unicode_ci;

   USE devwithsam;

   CREATE TABLE IF NOT EXISTS contact (
     id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
     name VARCHAR(255) NOT NULL,
     topic INT NOT NULL,
     message TEXT NOT NULL
   ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
   ```

4. Open `http://localhost/SamSpace/` in your browser. The portfolio content tables are created and populated automatically on the first request.
5. Open `http://localhost/SamSpace/admin/` to manage the portfolio.

The database connection defaults to `localhost`, user `root`, an empty password, and database `devwithsam`. Configure these environment variables for a different MySQL setup:

| Variable | Default |
| --- | --- |
| `SAMSPACE_DB_HOST` | `localhost` |
| `SAMSPACE_DB_USER` | `root` |
| `SAMSPACE_DB_PASSWORD` | empty |
| `SAMSPACE_DB_NAME` | `devwithsam` |

## Admin Access

The initial local admin email is `samgladson07@gmail.com`. The development password is configured as a hash in `admin/index.php`.

> **Security:** The current development password is intentionally weak and must not be used on a public deployment. Before publishing, replace the `ADMIN_PASSWORD_HASH` value in `admin/index.php` with a hash for a strong, unique password. Generate one with PHP:
>
> ```sh
> php -r "echo password_hash('your-strong-password', PASSWORD_DEFAULT), PHP_EOL;"
> ```

The dashboard is available at `/admin/` and includes separate tabs for experience, projects, skills, education, and contact submissions.

## Project Structure

```text
SamSpace/
├── admin/
│   └── index.php          # Admin login and dashboard
├── content_store.php      # Database connection, schemas, and initial content seed
├── index.php              # Public portfolio
├── manage.php             # Contact form handler
├── me.jpg                 # Hero portrait
└── README.md
```

## Contact

- **Email:** [samgladson07@gmail.com](mailto:samgladson07@gmail.com)
- **GitHub:** [SamJoel2007](https://github.com/SamJoel2007)

<p align="center">
  <img src="https://capsule-render.vercel.app/api?type=waving&color=0:9B5DE5,50:4D8CFF,100:00C9A7&height=110&section=footer" alt="Colorful footer banner" width="100%">
</p>

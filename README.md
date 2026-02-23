## CalendarManager – Personal Calendar Web App

Web application for managing personal events and schedules with **PHP**, **MySQL** and a simple front‑end.

### Contents

- `CalendarManger/`
  - `index.html` – main landing page / entry point
  - `homepage.html`, `registration.html`, `createSchedule.html`, `schedule.html`, `verifyEmail.html` – UI pages
  - `js/` – client‑side JavaScript
  - `php/` – server‑side PHP scripts (registration, login, schedule management, etc.)
  - `config/` – configuration (e.g. DB connection)
  - `sql/` – SQL script(s) for creating and populating the database
  - `CalendarManager.docx` / `.pdf` – project documentation (Bulgarian)

### Features (conceptual)

- User registration and login
- E‑mail verification flow
- Creating and viewing schedules / events
- Simple responsive UI with HTML, CSS and JavaScript

### How to run locally

1. Set up a local web server with PHP and MySQL (e.g. XAMPP, WAMP, Docker).
2. Create a new MySQL database and import the SQL file(s) from the `sql/` folder.
3. Update the database credentials in the `config/` files.
4. Place the project folder inside your web server’s document root (e.g. `htdocs/`).
5. Open `http://localhost/CalendarManger_62585_62645_62568_62594/index.html` in your browser.

### Portfolio focus

This project is suitable for showcasing:

- Full‑stack PHP + MySQL web development
- Basic authentication and schedule management logic
- Separation of concerns between front‑end, PHP backend and SQL schema


# IT 110 Portfolio

A personal portfolio built with Laravel, Vue, Inertia.js, and FormKit. It displays my profile, skills, and saved projects. The owner can add, edit, and delete projects.

## Repository

[View the GitHub repository](https://github.com/hashchaosen24/portfolio-project_ckh)

## Requirements

- PHP 8.3 or later
- Composer
- Node.js and npm
- Laravel Herd
- SQLite

## Setup and run

These commands are for a fresh clone in PowerShell:

```powershell
git clone https://github.com/hashchaosen24/portfolio-project_ckh.git
cd portfolio-project_ckh

composer install
Copy-Item .env.example .env

if (-not (Test-Path .\database\database.sqlite)) {
    New-Item -ItemType File .\database\database.sqlite | Out-Null
}

php artisan key:generate
php artisan migrate
php artisan db:seed --class=ProjectSeeder

npm install
npm run build
composer run dev
```

Open [http://localhost:8000](http://localhost:8000) in your browser.

The app uses SQLite. The database is created at `database/database.sqlite`. Migrations create its tables, and `ProjectSeeder` adds sample projects. The SQLite database file and `.env` are excluded from Git; the migrations and seeder are included in the repository.

## Create a demo owner account

1. Start the app and open [http://localhost:8000/register](http://localhost:8000/register).
2. Register a demo account using an email and password you control.
3. In a separate PowerShell terminal opened at the project folder, run:

    ```powershell
    php artisan tinker
    ```

4. At Tinker’s `>` prompt, enter the following lines, replacing the example email with the address you registered:

    ```php
    $user = \App\Models\User::where('email', 'your-email@example.com')->firstOrFail();
    $user->is_owner = true;
    $user->email_verified_at = now();
    $user->save();
    ```

    This marks the local demo account as the portfolio owner and verified. Use this shortcut only for the local demo.

5. Enter `exit` to close Tinker, then sign in at [http://localhost:8000/login](http://localhost:8000/login).
6. Open [http://localhost:8000/projects](http://localhost:8000/projects) to manage projects.

Do not put your password, `.env` file, or real credentials in this README or in Git.

## Screenshots

### Public portfolio

![Public portfolio](docs/screenshots/public-portfolio.png)

### Project management dashboard

![Project management dashboard](docs/screenshots/dashboard.png)

## Browser checks

- Added, edited, and deleted projects from the management page.
- Confirmed saved projects appear on the public portfolio.
- Confirmed a signed-out visitor is redirected to login when opening `/projects`.
- Confirmed an authenticated non-owner receives a 403 response on `/projects`.
- Checked required-field validation on the Add Project form.
- Checked the public portfolio at a mobile viewport; the profile, skills, and project cards fit without sideways scrolling.

## Bonus: Contact and Inbox

Visitors can submit their name, email address, and message through the Contact form on the public portfolio. The portfolio owner can view submitted messages in the private Contact Inbox and mark them as read.

### Contact and inbox checks

- Submitted a test message through the public Contact form.
- Confirmed the message appeared in the owner’s Contact Inbox.
- Marked the message as read.
- Confirmed the inbox routes require authentication and owner access.

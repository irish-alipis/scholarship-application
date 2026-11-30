# ScholarPath: Scholarship Application System

A Laravel web app where registered students browse scholarships, check eligibility and apply online. Admins manage users and scholarships, and evaluators review applications and decide.

Built with PHP, Laravel, MySQL, Blade and Tailwind CSS (Valex template).

## Roles
- **Admin**: manages users, scholarships, requirements and documents; assigns evaluators; reports; audit logs
- **Evaluator**: reviews assigned applications and records a score and a decision
- **Applicant**: browses scholarships, applies, uploads documents, tracks status

## Requirements
PHP 8.2+, Composer, Node.js + npm, MySQL (Laragon works), Git

## Setup
```bash
git clone https://github.com/irish-alipis/scholarship-application
cd scholarship-application
composer install
npm install
copy .env.example .env        # Windows (use cp on Mac/Linux)
php artisan key:generate
```
Create an empty MySQL database named `scholarship_db`, then check these values in `.env`:
```
DB_DATABASE=scholarship_db
DB_USERNAME=root
DB_PASSWORD=
```
Then:
```bash
php artisan migrate:fresh --seed
php artisan storage:link
npm run build
php artisan serve
```
Open http://127.0.0.1:8000

## Test accounts
Created by `database/seeders/UserSeeder.php`. Every seeded account uses the password `password`:

| Role | Email | Password |
|---|---|---|
| Admin | admin@example.com | password |
| Evaluator | evaluator1@example.com | password |
| Evaluator | evaluator2@example.com | password |
| Applicant | maria@example.com | password |
| Applicant | juan@example.com | password |
| Applicant | ana@example.com | password |

`evaluator3@example.com` is a pending evaluator request. Approve it from the admin Users page.

## Tests
```bash
php artisan test
```

## Team
| Member | Role |
|---|---|
| Irish James F. Alipis | Admin module |
| Hannah Precious Gebero | Evaluator module |
| Hance Steven Subaldo | Applicant module |
Job Board Application (Laravel 11)

A full-stack Job Listing web application built with Laravel 11 and Tailwind CSS. This project demonstrates core backend development concepts including authentication, authorization policies, Eloquent relationships, database seeding, and automated testing.

Features

• User Authentication: Custom user registration and session-based login/logout functionality with session regeneration.
• Job Management (CRUD): Create, read, update, and delete job listings with pagination and eager loading to prevent N+1 queries.
• Authorization & Security: Protected routes using middleware and fine-grained access control via JobPolicy (ensuring users can only edit or delete their own job listings).
• Eloquent Relationships: Implemented One-to-Many (Employer to Jobs) and Many-to-Many (Jobs to Tags) relationships.
• Database Seeding & Factories: Pre-configured factories and seeders to populate realistic dummy data for testing.
• Automated Testing: Feature tests built with Pest/PHPUnit to verify core behaviors such as job deletion permissions.

Tech Stack

• Backend: PHP 8.2+, Laravel 11
• Frontend: Blade Templates, Tailwind CSS, Vite
• Database: SQLite / MySQL
• Testing: Pest / PHPUnit

Installation & Setup

Follow these steps to run the project locally:
1. Install PHP & Frontend dependencies:bash
composer install
npm install

2. Configure environment variables:bash
cp .env.example .env
php artisan key:generate

3. Run database migrations and seeders:bash
php artisan migrate --seed

4. Start the development servers:bash
php artisan serve
npm run dev


License

This project is open-source and created for educational and portfolio purposes.
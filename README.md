
# Laravel Learn

A beginner-friendly learning path for Laravel. Browse short lessons on routes, controllers, Blade, databases, Eloquent, validation, authentication, and testing. Create an account to track completed lessons; signed-in learners can also keep personal notes.

## Installation

1. Install PHP 8.2+, Composer, and Node.js.
2. Clone the project and navigate to its root.
3. Copy `.env.example` to `.env`.
4. Install dependencies with `composer install` and `npm install`.
5. Generate an application key with `php artisan key:generate`.
6. Create the database and lesson catalogue with `php artisan migrate --seed`.
7. In one terminal run `npm run dev`; in another run `php artisan serve`.
8. Open the URL printed by Artisan and start with the public learning path.

## Learning path

The seeded curriculum covers:

- Laravel and the request lifecycle
- Project structure and Artisan
- Routes, controllers, and Blade
- Migrations and Eloquent
- Forms, validation, and CSRF
- Authentication, middleware, and feature tests

Lessons are public. Learners can search the curriculum, try short scored quizzes, and use dark mode. Signing in lets them bookmark lessons, mark lessons complete, and see their progress. The existing personal notes feature remains available to authenticated users.

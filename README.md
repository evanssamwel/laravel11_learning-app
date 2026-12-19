
# Laravel Learn

**Repository:** [evanssamwel/laravel-learn](https://github.com/evanssamwel/laravel-learn)

A beginner-friendly Laravel learning app. Follow short lessons on routes, controllers, Blade, databases, Eloquent, validation, authentication, and testing. Lessons combine examples and exercises with quizzes, active-recall flashcards, and lesson discussions.

## Installation

1. Install PHP 8.2+, Composer, and Node.js.
2. Clone the repository and enter its folder:
   ```sh
   git clone https://github.com/evanssamwel/laravel-learn.git
   cd laravel-learn
   ```
3. Copy `.env.example` to `.env`.
4. Install dependencies with `composer install` and `npm install`.
5. Generate an application key with `php artisan key:generate`.
6. Create the database and lesson catalogue with `php artisan migrate --seed`.
7. In one terminal run `npm run dev`; in another run `php artisan serve`.
8. Open the URL printed by Artisan and start with the public learning path.

## Learning features

The seeded curriculum covers:

- Laravel and the request lifecycle
- Project structure and Artisan
- Routes, controllers, and Blade
- Migrations and Eloquent
- Forms, validation, and CSRF
- Authentication, middleware, and feature tests

Lessons are public. Learners can search the curriculum, take quizzes, review lesson flashcards, and use dark mode. Quizzes can be retaken; signed-in learners get a private attempt history. Signing in also enables:

- Lesson bookmarks and completion tracking.
- A learning streak based on quiz attempts and lesson completions, plus earned achievements.
- Questions and replies on each lesson.
- A print-ready completion certificate after every lesson is complete. It recognizes self-directed study and is not an accredited qualification.
- The existing personal notes feature.

## Feature inspiration

These features take general inspiration from established learning tools; the app's lessons, questions, and interface are original:

- [Anki manual: background](https://docs.ankiweb.net/manual/background) describes active recall and spaced repetition. Laravel Learn uses reveal-and-recall flashcards with a retry option.
- [Duolingo Help Center: streaks](https://www.duolingo.com/help/what-is-a-streak) describes tracking consecutive days of learning. Laravel Learn derives a learner's current streak from dated quiz attempts and lesson completions.
- [MoodleDocs: Forum activity](https://docs.moodle.org/en/Forum_activity) describes threaded course discussions. Laravel Learn provides lesson-specific questions and replies.
- [Open edX: course certificates](https://docs.openedx.org/en/latest/educators/how-tos/set_up_course/manage_certificates.html) describes certificates for learners who meet course requirements. Laravel Learn provides a local, print-ready self-study certificate after all lessons are completed.

<?php

namespace Database\Seeders;

use App\Models\Lesson;
use Illuminate\Database\Seeder;

class LessonSeeder extends Seeder
{
    public function run(): void
    {
        $lessons = [
            [
                'slug' => 'laravel-and-mvc',
                'module' => 'Getting started',
                'module_order' => 1,
                'position' => 1,
                'title' => 'Meet Laravel and the request lifecycle',
                'summary' => 'Learn what Laravel does and how a web request moves through an application.',
                'content' => "Laravel is a PHP framework: it gives you reliable building blocks for common web-app work, including routing, database access, validation, authentication, and HTML views.\n\nA browser request enters through the public front controller, is matched to a route, and is handled by application code. The application returns a response, often a Blade view rendered as HTML.\n\nLaravel follows familiar MVC ideas. Routes connect URLs to controllers, models represent data, and views present that data. You can start with a small route and introduce the other pieces as the app grows.",
                'code_example' => <<<'PHP'
use Illuminate\Support\Facades\Route;

Route::get('/hello', function () {
    return 'Hello, Laravel!';
});
PHP,
                'exercise' => 'Open routes/web.php and add a GET route at /hello. Visit it in your browser and follow the route from URL to response.',
                'quiz' => [
                    [
                        'question' => 'Which Laravel feature maps a URL and HTTP method to application behavior?',
                        'options' => ['A route', 'A migration', 'A Blade component'],
                        'answer' => 0,
                        'explanation' => 'Routes match incoming requests to the code that should handle them.',
                    ],
                    [
                        'question' => 'What does a Laravel application send back after handling a request?',
                        'options' => ['A response', 'A migration', 'A model factory'],
                        'answer' => 0,
                        'explanation' => 'The application returns a response, such as HTML rendered from a view.',
                    ],
                ],
                'duration_minutes' => 6,
            ],
            [
                'slug' => 'project-setup-and-artisan',
                'module' => 'Getting started',
                'module_order' => 1,
                'position' => 2,
                'title' => 'Explore the project and Artisan',
                'summary' => 'Find the files you will use most and learn how Artisan speeds up development.',
                'content' => "The app/ directory holds application code, routes/ defines HTTP endpoints, resources/views/ contains Blade templates, and database/ stores migrations and seeders. The public/ directory is the web server's document root.\n\nArtisan is Laravel's command-line helper. It can start the local server, list routes, create classes, run migrations, and execute tests. Use help to discover the options for any command.\n\nLocal configuration belongs in .env. Keep secrets there, and commit only .env.example so other developers know which settings they need.",
                'code_example' => <<<'SHELL'
php artisan list
php artisan route:list
php artisan make:controller WelcomeController
SHELL,
                'exercise' => 'Run php artisan route:list and locate the route that serves the learning path. Use php artisan make:controller to generate a practice controller.',
                'quiz' => [
                    [
                        'question' => 'What is Artisan?',
                        'options' => ['Laravel’s command-line tool', 'A database engine', 'A Blade layout'],
                        'answer' => 0,
                        'explanation' => 'Artisan provides commands for common development and maintenance tasks.',
                    ],
                    [
                        'question' => 'Where should local environment settings and secrets go?',
                        'options' => ['The .env file', 'A public Blade view', 'The routes file'],
                        'answer' => 0,
                        'explanation' => 'Keep local configuration in .env and share only the example template.',
                    ],
                ],
                'duration_minutes' => 5,
            ],
            [
                'slug' => 'routes-and-controllers',
                'module' => 'Core concepts',
                'module_order' => 2,
                'position' => 1,
                'title' => 'Connect routes to controllers',
                'summary' => 'Move request handling out of route files and into focused controller methods.',
                'content' => "A route pairs an HTTP method and URL with the code that should handle the request. Use named routes so links and redirects can refer to a route by intent instead of repeating a URL.\n\nWhen a route needs more than a tiny response, point it to a controller. Controllers receive the request, call the domain logic they need, and return a response. Route parameters can be resolved into models with implicit route model binding.",
                'code_example' => <<<'PHP'
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/posts/{post}', [PostController::class, 'show'])
    ->name('posts.show');

// In a Blade view:
<a href="{{ route('posts.show', $post) }}">Read post</a>
PHP,
                'exercise' => 'Create a controller with php artisan make:controller and move your /hello response into an index method. Give the route a name and generate its URL with route().',
                'quiz' => [
                    [
                        'question' => 'Why give a route a name?',
                        'options' => ['To generate its URL without hard-coding it', 'To create its database table', 'To validate a form'],
                        'answer' => 0,
                        'explanation' => 'Named routes make links and redirects resilient to URL changes.',
                    ],
                    [
                        'question' => 'What can implicit route model binding resolve for a controller?',
                        'options' => ['A model from a route parameter', 'A CSS stylesheet', 'A database migration'],
                        'answer' => 0,
                        'explanation' => 'Laravel can resolve a route parameter to its corresponding model.',
                    ],
                ],
                'duration_minutes' => 7,
            ],
            [
                'slug' => 'blade-views',
                'module' => 'Core concepts',
                'module_order' => 2,
                'position' => 2,
                'title' => 'Build pages with Blade',
                'summary' => 'Render dynamic, reusable HTML with Blade templates and components.',
                'content' => "Blade templates live in resources/views and use the .blade.php extension. Return one from a controller with view('posts.index', ['posts' => \$posts]).\n\nUse double braces to print escaped values; escaping protects HTML output from being interpreted as markup. Blade also provides conditionals, loops, layouts, and components so repeated interface elements stay consistent.\n\nKeep presentation in views and pass them the data they need. Avoid putting database queries directly in a template.",
                'code_example' => <<<'BLADE'
<h1>{{ $post->title }}</h1>

@if ($posts->isEmpty())
    <p>No posts yet.</p>
@else
    @foreach ($posts as $post)
        <a href="{{ route('posts.show', $post) }}">
            {{ $post->title }}
        </a>
    @endforeach
@endif
BLADE,
                'exercise' => 'Create a Blade view that greets a name passed from a controller. Add an empty state and a loop for a collection.',
                'quiz' => [
                    [
                        'question' => 'What do Blade’s {{ }} braces do by default?',
                        'options' => ['Escape output', 'Run a database migration', 'Register a route'],
                        'answer' => 0,
                        'explanation' => 'Escaping output helps prevent untrusted text from being interpreted as HTML.',
                    ],
                    [
                        'question' => 'Where do Laravel Blade view files normally live?',
                        'options' => ['resources/views', 'database/migrations', 'public/build'],
                        'answer' => 0,
                        'explanation' => 'Blade templates are organized under resources/views.',
                    ],
                ],
                'duration_minutes' => 6,
            ],
            [
                'slug' => 'migrations-and-databases',
                'module' => 'Working with data',
                'module_order' => 3,
                'position' => 1,
                'title' => 'Shape your database with migrations',
                'summary' => 'Version database structure in code so changes are repeatable.',
                'content' => "A migration describes a database change in a file that can be shared and run in order. Create one with Artisan, define columns using Laravel's schema builder, then apply it with migrate.\n\nMigrations are useful for both creating tables and evolving them later. Keep each change focused, and provide a down method so Laravel can roll it back when appropriate.\n\nFor this app, SQLite is configured for local development. The same migration API works with other supported database engines.",
                'code_example' => <<<'PHP'
Schema::create('posts', function (Blueprint $table) {
    $table->id();
    $table->string('title');
    $table->text('body');
    $table->timestamps();
});

// Create and apply a migration:
// php artisan make:migration create_posts_table
// php artisan migrate
PHP,
                'exercise' => 'Create a posts migration with a title and body, run it, then use php artisan migrate:status to confirm it was applied.',
                'quiz' => [
                    [
                        'question' => 'What is a migration primarily used to describe?',
                        'options' => ['A versioned database schema change', 'A browser route', 'A Blade component'],
                        'answer' => 0,
                        'explanation' => 'Migrations version database structure so changes can be shared and applied consistently.',
                    ],
                    [
                        'question' => 'Which command applies pending migrations?',
                        'options' => ['php artisan migrate', 'php artisan route:list', 'npm run dev'],
                        'answer' => 0,
                        'explanation' => 'The migrate command applies database migrations that have not yet run.',
                    ],
                ],
                'duration_minutes' => 7,
            ],
            [
                'slug' => 'eloquent-models',
                'module' => 'Working with data',
                'module_order' => 3,
                'position' => 2,
                'title' => 'Query data with Eloquent',
                'summary' => 'Use models and relationships to work with database records expressively.',
                'content' => "Eloquent is Laravel's object-relational mapper. A model represents a table, and model instances represent rows. The conventional Post model maps to the posts table.\n\nQueries are chainable and expressive. Define relationships such as belongsTo and hasMany on models to describe how records relate. Use eager loading with with() when you need related data for a list, which helps avoid repeated queries.\n\nValidate user input before creating or updating models, and only allow intended attributes to be mass assigned.",
                'code_example' => <<<'PHP'
// Find recent posts and load each author's data.
$posts = Post::with('author')
    ->latest()
    ->get();

// A relationship on the Post model:
public function author(): BelongsTo
{
    return $this->belongsTo(User::class);
}
PHP,
                'exercise' => 'Create a Post model with a migration. Add a hasMany relationship from User to Post and retrieve a user’s posts.',
                'quiz' => [
                    [
                        'question' => 'What does an Eloquent model usually represent?',
                        'options' => ['A database table and its records', 'A browser session only', 'A CSS utility'],
                        'answer' => 0,
                        'explanation' => 'Eloquent models provide an object-oriented way to work with database records.',
                    ],
                    [
                        'question' => 'What does with(\'author\') help with?',
                        'options' => ['Eager loading a relationship', 'Creating a route', 'Escaping Blade output'],
                        'answer' => 0,
                        'explanation' => 'Eager loading retrieves related models efficiently alongside the main query.',
                    ],
                ],
                'duration_minutes' => 8,
            ],
            [
                'slug' => 'forms-validation-and-csrf',
                'module' => 'Build safely',
                'module_order' => 4,
                'position' => 1,
                'title' => 'Handle forms, validation, and CSRF',
                'summary' => 'Accept user input safely and return useful validation errors.',
                'content' => "Validate input on the server before using it. The request validate method checks the data and automatically redirects back with errors when validation fails. On success, it returns only the validated values.\n\nEvery state-changing HTML form should include Blade's @csrf directive. Laravel checks the token to help protect your app from cross-site request forgery.\n\nShow validation messages beside the relevant field so people can correct mistakes without losing their work.",
                'code_example' => <<<'PHP'
$validated = $request->validate([
    'title' => ['required', 'string', 'max:120'],
    'body' => ['required', 'string'],
]);

$post = $request->user()->posts()->create($validated);
PHP,
                'exercise' => 'Add a form that creates a post. Require a title, validate it on the server, include @csrf, and display the title error in the view.',
                'quiz' => [
                    [
                        'question' => 'What does Request::validate return when validation succeeds?',
                        'options' => ['The validated input', 'Every environment variable', 'A rendered Blade view'],
                        'answer' => 0,
                        'explanation' => 'The validated array contains only the input that passed the specified rules.',
                    ],
                    [
                        'question' => 'Which Blade directive adds a CSRF token to a form?',
                        'options' => ['@csrf', '@route', '@model'],
                        'answer' => 0,
                        'explanation' => 'Include @csrf in state-changing forms so Laravel can verify the request token.',
                    ],
                ],
                'duration_minutes' => 7,
            ],
            [
                'slug' => 'authentication-and-middleware',
                'module' => 'Build safely',
                'module_order' => 4,
                'position' => 2,
                'title' => 'Protect pages with authentication',
                'summary' => 'Use Laravel authentication and middleware to control access.',
                'content' => "Authentication answers who a user is; authorization answers what that user may do. Laravel's auth middleware protects routes so only signed-in users can reach them.\n\nMiddleware runs around a request and can inspect or reject it before the controller executes. Route groups let you apply the same middleware to several routes.\n\nUse the authenticated user from the request or auth() helper. For private records, scope database queries to that user instead of trusting an ID supplied by the browser.",
                'code_example' => <<<'PHP'
Route::middleware('auth')->group(function () {
    Route::get('/my-posts', [PostController::class, 'index'])
        ->name('posts.index');
});

// Inside a controller:
$posts = $request->user()->posts()->latest()->get();
PHP,
                'exercise' => 'Protect a /my-posts route with auth middleware and ensure its query returns only the signed-in user’s posts.',
                'quiz' => [
                    [
                        'question' => 'What does the auth middleware normally check?',
                        'options' => ['Whether the user is signed in', 'Whether the database is migrated', 'Whether the view has CSS'],
                        'answer' => 0,
                        'explanation' => 'The auth middleware protects routes from unauthenticated requests.',
                    ],
                    [
                        'question' => 'What does authorization determine?',
                        'options' => ['What an authenticated user may do', 'Which URL is requested', 'How a migration is named'],
                        'answer' => 0,
                        'explanation' => 'Authorization checks permissions after the user’s identity is known.',
                    ],
                ],
                'duration_minutes' => 6,
            ],
            [
                'slug' => 'testing-your-app',
                'module' => 'Build safely',
                'module_order' => 4,
                'position' => 3,
                'title' => 'Test behavior with feature tests',
                'summary' => 'Write tests that exercise routes and verify important user outcomes.',
                'content' => "Feature tests send requests through your Laravel application and assert on the response, database, or session. They are a practical way to check that a complete user flow still works after a change.\n\nUse factories to create realistic test records and RefreshDatabase to give each test a clean database. Test the behavior users rely on, including validation failures and access control.\n\nRun the suite with php artisan test. A focused test gives fast feedback; the full suite helps catch regressions across the app.",
                'code_example' => <<<'PHP'
public function test_a_guest_cannot_open_my_posts(): void
{
    $this->get('/my-posts')
        ->assertRedirect('/login');
}

// Run the tests:
// php artisan test
PHP,
                'exercise' => 'Write a feature test for your post form. Assert that valid data is saved and invalid data produces a validation error.',
                'quiz' => [
                    [
                        'question' => 'What does a feature test exercise?',
                        'options' => ['A complete application behavior such as an HTTP request', 'Only a CSS color', 'A Git remote'],
                        'answer' => 0,
                        'explanation' => 'Feature tests can send requests through the app and check responses and database effects.',
                    ],
                    [
                        'question' => 'What does RefreshDatabase help provide to tests?',
                        'options' => ['A clean database state', 'A public URL', 'A JavaScript bundle'],
                        'answer' => 0,
                        'explanation' => 'RefreshDatabase resets the test schema so tests do not depend on prior data.',
                    ],
                ],
                'duration_minutes' => 7,
            ],
        ];

        $flashcards = [
            'laravel-and-mvc' => [
                ['question' => 'What problem does a framework like Laravel help solve?', 'answer' => 'It provides reusable building blocks for common application tasks such as routing, database access, validation, and authentication.'],
                ['question' => 'What is the role of a route in the request lifecycle?', 'answer' => 'A route matches an HTTP method and URL to the code that should handle the request.'],
            ],
            'project-setup-and-artisan' => [
                ['question' => 'Where should local environment settings and secrets be stored?', 'answer' => 'In the local .env file, which should not be committed.'],
                ['question' => 'Name two tasks Artisan can perform.', 'answer' => 'It can list routes, create classes, run migrations, start the local server, and execute tests.'],
            ],
            'routes-and-controllers' => [
                ['question' => 'When should request handling move from a route closure into a controller?', 'answer' => 'When the route needs more than a small, simple response or benefits from focused, reusable request-handling logic.'],
                ['question' => 'Why use named routes?', 'answer' => 'They let links and redirects generate URLs by route intent instead of repeating hard-coded paths.'],
            ],
            'blade-views' => [
                ['question' => 'What do Blade double braces do by default?', 'answer' => 'They escape output so untrusted text is not interpreted as HTML.'],
                ['question' => 'Where do Blade templates live by default?', 'answer' => 'In the resources/views directory.'],
            ],
            'migrations-and-databases' => [
                ['question' => 'What does a migration describe?', 'answer' => 'A versioned database schema change that can be shared and applied consistently.'],
                ['question' => 'Which Artisan command applies pending migrations?', 'answer' => 'php artisan migrate'],
            ],
            'eloquent-models' => [
                ['question' => 'What does an Eloquent model represent?', 'answer' => 'A model represents a database table and provides an object-oriented way to work with its records.'],
                ['question' => 'What is eager loading used for?', 'answer' => 'It loads related records alongside the main query to avoid repeated queries when displaying a collection.'],
            ],
            'forms-validation-and-csrf' => [
                ['question' => 'Why validate input on the server?', 'answer' => 'To ensure submitted data meets the application’s rules before it is used or stored.'],
                ['question' => 'Which Blade directive adds a CSRF token to a form?', 'answer' => '@csrf'],
            ],
            'authentication-and-middleware' => [
                ['question' => 'What does authentication answer?', 'answer' => 'Who the current user is.'],
                ['question' => 'Why scope private-record queries to the signed-in user?', 'answer' => 'It ensures users can only access their own records instead of trusting an ID supplied by the browser.'],
            ],
            'testing-your-app' => [
                ['question' => 'What can a Laravel feature test verify?', 'answer' => 'A full application behavior, such as an HTTP response, database change, or access-control result.'],
                ['question' => 'What does RefreshDatabase help ensure?', 'answer' => 'Tests start with a clean database state rather than depending on previous test data.'],
            ],
        ];

        foreach ($lessons as &$lesson) {
            $lesson['flashcards'] = $flashcards[$lesson['slug']];
        }
        unset($lesson);

        foreach ($lessons as $lesson) {
            Lesson::updateOrCreate(
                ['slug' => $lesson['slug']],
                $lesson,
            );
        }
    }
}

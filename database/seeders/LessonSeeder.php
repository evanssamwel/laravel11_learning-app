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
                'duration_minutes' => 7,
            ],
        ];

        foreach ($lessons as $lesson) {
            Lesson::updateOrCreate(
                ['slug' => $lesson['slug']],
                $lesson,
            );
        }
    }
}

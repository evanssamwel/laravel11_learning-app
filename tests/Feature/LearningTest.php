<?php

namespace Tests\Feature;

use App\Models\Lesson;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LearningTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_learning_path_and_lesson_are_public(): void
    {
        $lesson = $this->createLesson();

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Your path to Laravel confidence')
            ->assertSee($lesson->title)
            ->assertSee('Dark mode');

        $this->get(route('learn.show', $lesson))
            ->assertOk()
            ->assertSee($lesson->title)
            ->assertSee($lesson->exercise);
    }

    public function test_search_filters_lessons_by_title_and_summary(): void
    {
        $this->createLesson();
        $matchingLesson = $this->createLesson([
            'slug' => 'blade-views',
            'title' => 'Build pages with Blade',
            'summary' => 'Render reusable templates.',
            'position' => 2,
        ]);

        $this->get(route('learn.index', ['q' => 'Blade']))
            ->assertOk()
            ->assertSee($matchingLesson->title)
            ->assertDontSee('Create your first route');
    }

    public function test_authenticated_user_can_complete_a_lesson_once(): void
    {
        $user = User::factory()->create();
        $lesson = $this->createLesson();

        $this->actingAs($user)
            ->post(route('learn.complete', $lesson))
            ->assertRedirect(route('learn.show', $lesson));

        $this->actingAs($user)
            ->post(route('learn.complete', $lesson))
            ->assertRedirect(route('learn.show', $lesson));

        $this->assertDatabaseCount('lesson_progress', 1);
        $this->assertDatabaseHas('lesson_progress', [
            'user_id' => $user->id,
            'lesson_id' => $lesson->id,
        ]);
    }

    public function test_learner_can_check_a_quiz_and_get_a_score(): void
    {
        $lesson = $this->createLesson([
            'quiz' => [
                [
                    'question' => 'Which feature maps a URL to behavior?',
                    'options' => ['A route', 'A migration'],
                    'answer' => 0,
                    'explanation' => 'Routes map URLs to application behavior.',
                ],
                [
                    'question' => 'Where are Blade views stored?',
                    'options' => ['resources/views', 'database/seeders'],
                    'answer' => 0,
                    'explanation' => 'Blade templates live in resources/views.',
                ],
            ],
        ]);

        $this->post(route('learn.quiz', $lesson), [
            'answers' => [0, 0],
        ])->assertRedirect(route('learn.show', $lesson));

        $this->get(route('learn.show', $lesson))
            ->assertOk()
            ->assertSee('Score: 2 / 2')
            ->assertSee('Routes map URLs to application behavior.');
    }

    public function test_learner_can_bookmark_and_remove_a_lesson(): void
    {
        $user = User::factory()->create();
        $lesson = $this->createLesson();

        $this->actingAs($user)
            ->post(route('learn.bookmark', $lesson))
            ->assertRedirect();

        $this->assertDatabaseHas('lesson_bookmarks', [
            'user_id' => $user->id,
            'lesson_id' => $lesson->id,
        ]);

        $this->get(route('learn.bookmarks'))
            ->assertOk()
            ->assertSee($lesson->title);

        $this->delete(route('learn.bookmark.destroy', $lesson))
            ->assertRedirect();

        $this->assertDatabaseMissing('lesson_bookmarks', [
            'user_id' => $user->id,
            'lesson_id' => $lesson->id,
        ]);
    }

    public function test_guest_cannot_view_saved_lessons(): void
    {
        $this->get(route('learn.bookmarks'))
            ->assertRedirect(route('login'));
    }

    public function test_guest_must_sign_in_to_save_lesson_progress(): void
    {
        $lesson = $this->createLesson();

        $this->post(route('learn.complete', $lesson))
            ->assertRedirect(route('login'));

        $this->assertDatabaseCount('lesson_progress', 0);
    }

    private function createLesson(array $attributes = []): Lesson
    {
        return Lesson::create(array_merge([
            'slug' => 'first-route',
            'module' => 'Getting started',
            'module_order' => 1,
            'position' => 1,
            'title' => 'Create your first route',
            'summary' => 'Connect a URL to a response.',
            'content' => 'A route connects a URL to the code that handles a request.',
            'code_example' => "Route::get('/hello', fn () => 'Hello');",
            'exercise' => 'Add a route and visit it.',
            'quiz' => [],
            'duration_minutes' => 5,
        ], $attributes));
    }
}

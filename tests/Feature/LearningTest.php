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
            ->assertSee($lesson->title);

        $this->get(route('learn.show', $lesson))
            ->assertOk()
            ->assertSee($lesson->title)
            ->assertSee($lesson->exercise);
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

    public function test_guest_must_sign_in_to_save_lesson_progress(): void
    {
        $lesson = $this->createLesson();

        $this->post(route('learn.complete', $lesson))
            ->assertRedirect(route('login'));

        $this->assertDatabaseCount('lesson_progress', 0);
    }

    private function createLesson(): Lesson
    {
        return Lesson::create([
            'slug' => 'first-route',
            'module' => 'Getting started',
            'module_order' => 1,
            'position' => 1,
            'title' => 'Create your first route',
            'summary' => 'Connect a URL to a response.',
            'content' => 'A route connects a URL to the code that handles a request.',
            'code_example' => "Route::get('/hello', fn () => 'Hello');",
            'exercise' => 'Add a route and visit it.',
            'duration_minutes' => 5,
        ]);
    }
}

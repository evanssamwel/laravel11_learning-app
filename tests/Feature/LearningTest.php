<?php

namespace Tests\Feature;

use App\Models\Lesson;
use App\Models\LessonDiscussion;
use App\Models\QuizAttempt;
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

    public function test_lesson_shows_flashcards_for_active_recall(): void
    {
        $lesson = $this->createLesson([
            'flashcards' => [
                ['question' => 'What does a route match?', 'answer' => 'An HTTP method and URL.'],
            ],
        ]);

        $this->get(route('learn.show', $lesson))
            ->assertOk()
            ->assertSee('Flashcard review')
            ->assertSee('What does a route match?')
            ->assertSee('An HTTP method and URL.');
    }

    public function test_authenticated_quiz_attempts_are_saved_in_private_history(): void
    {
        $user = User::factory()->create();
        $lesson = $this->createLesson([
            'quiz' => [[
                'question' => 'Which feature maps a URL to behavior?',
                'options' => ['A route', 'A migration'],
                'answer' => 0,
                'explanation' => 'Routes map URLs to application behavior.',
            ]],
        ]);

        $this->actingAs($user)
            ->post(route('learn.quiz', $lesson), ['answers' => [0]])
            ->assertRedirect(route('learn.show', $lesson));

        $this->assertDatabaseHas('quiz_attempts', [
            'user_id' => $user->id,
            'lesson_id' => $lesson->id,
            'score' => 1,
            'total' => 1,
        ]);

        $this->get(route('learn.quiz-history'))
            ->assertOk()
            ->assertSee($lesson->title)
            ->assertSee('1 / 1');

        $otherUser = User::factory()->create();
        $this->actingAs($otherUser)
            ->get(route('learn.quiz-history'))
            ->assertOk()
            ->assertDontSee($lesson->title);
    }

    public function test_learning_streak_counts_consecutive_active_days(): void
    {
        $this->travelTo(now()->startOfDay()->addHours(12));
        $user = User::factory()->create();
        $lesson = $this->createLesson();

        foreach (range(0, 2) as $daysAgo) {
            $activityAt = now()->startOfDay()->subDays($daysAgo)->addHours(10);
            $attempt = new QuizAttempt([
                'lesson_id' => $lesson->id,
                'score' => 1,
                'total' => 1,
            ]);
            $attempt->created_at = $activityAt;
            $attempt->updated_at = $activityAt;
            $user->quizAttempts()->save($attempt);
        }

        $this->actingAs($user)
            ->get(route('learn.index'))
            ->assertOk()
            ->assertSee('Current learning streak: 3 days')
            ->assertSee('Three-day streak')
            ->assertSee('Earned');

        $this->travelBack();
    }

    public function test_learners_can_ask_questions_and_reply_to_questions_for_the_same_lesson(): void
    {
        $user = User::factory()->create();
        $lesson = $this->createLesson();
        $otherLesson = $this->createLesson([
            'slug' => 'other-lesson',
            'title' => 'Another lesson',
            'position' => 2,
        ]);

        $this->actingAs($user)
            ->post(route('learn.discussions.store', $lesson), [
                'body' => 'How does route model binding work?',
            ])
            ->assertRedirect(route('learn.show', $lesson));

        $question = LessonDiscussion::query()->firstOrFail();

        $this->actingAs($user)
            ->post(route('learn.discussions.reply', [$lesson, $question]), [
                'reply_body' => 'Laravel resolves the route parameter to a model.',
            ])
            ->assertRedirect(route('learn.show', $lesson));

        $this->get(route('learn.show', $lesson))
            ->assertOk()
            ->assertSee('How does route model binding work?')
            ->assertSee('Laravel resolves the route parameter to a model.');

        $this->post(route('learn.discussions.reply', [$otherLesson, $question]), [
            'reply_body' => 'This reply belongs to a different lesson.',
        ])->assertNotFound();

        $reply = $question->replies()->firstOrFail();
        $this->post(route('learn.discussions.reply', [$lesson, $reply]), [
            'reply_body' => 'Replies cannot be nested.',
        ])->assertNotFound();
    }

    public function test_guests_cannot_post_lesson_discussions(): void
    {
        $lesson = $this->createLesson();

        $this->post(route('learn.discussions.store', $lesson), [
            'body' => 'I have a question.',
        ])->assertRedirect(route('login'));

        $this->assertDatabaseCount('lesson_discussions', 0);
    }

    public function test_completion_certificate_requires_every_lesson_to_be_completed(): void
    {
        $user = User::factory()->create();
        $firstLesson = $this->createLesson();
        $secondLesson = $this->createLesson([
            'slug' => 'second-lesson',
            'title' => 'Second lesson',
            'position' => 2,
        ]);

        $this->actingAs($user)
            ->get(route('learn.certificate'))
            ->assertForbidden();

        $user->lessonProgress()->create([
            'lesson_id' => $firstLesson->id,
            'completed_at' => now(),
        ]);
        $user->lessonProgress()->create([
            'lesson_id' => $secondLesson->id,
            'completed_at' => now(),
        ]);

        $this->get(route('learn.certificate'))
            ->assertOk()
            ->assertSee('Certificate of Completion')
            ->assertSee($user->name)
            ->assertSee('completed all 2 lessons');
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

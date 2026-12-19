<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Models\LessonDiscussion;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LearningController extends Controller
{
    public function index(Request $request): View
    {
        return $this->learningPath($request);
    }

    public function bookmarks(Request $request): View
    {
        return $this->learningPath($request, true);
    }

    private function learningPath(Request $request, bool $bookmarkedOnly = false): View
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
        ]);
        $search = trim($validated['q'] ?? '');

        $query = Lesson::query()
            ->withCount([
                'progress as is_completed' => fn (Builder $query) => $query->where('user_id', Auth::id()),
                'bookmarks as is_bookmarked' => fn (Builder $query) => $query->where('user_id', Auth::id()),
            ]);

        if ($search !== '') {
            $query->where(function (Builder $query) use ($search) {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('summary', 'like', "%{$search}%")
                    ->orWhere('module', 'like', "%{$search}%");
            });
        }

        if ($bookmarkedOnly) {
            $query->whereHas('bookmarks', fn (Builder $query) => $query->where('user_id', Auth::id()));
        }

        $lessons = $query
            ->orderBy('module_order')
            ->orderBy('position')
            ->get();

        $totalLessonCount = Lesson::count();
        $completedCount = Auth::user()?->lessonProgress()->count() ?? 0;
        $progressPercent = $totalLessonCount === 0
            ? 0
            : (int) round(($completedCount / $totalLessonCount) * 100);
        $learningStats = $this->learningStats(Auth::user(), $completedCount, $totalLessonCount);
        $nextLesson = Lesson::query()
            ->whereDoesntHave('progress', fn (Builder $query) => $query->where('user_id', Auth::id()))
            ->orderBy('module_order')
            ->orderBy('position')
            ->first();

        return view('learn.index', [
            'modules' => $lessons->groupBy('module'),
            'lessons' => $lessons,
            'search' => $search,
            'bookmarkedOnly' => $bookmarkedOnly,
            'moduleCount' => Lesson::query()->distinct()->count('module'),
            'totalLessonCount' => $totalLessonCount,
            'completedCount' => $completedCount,
            'progressPercent' => $progressPercent,
            'currentStreak' => $learningStats['currentStreak'],
            'achievements' => $learningStats['achievements'],
            'nextLesson' => $nextLesson,
            'continueLesson' => $bookmarkedOnly || $search !== ''
                ? $lessons->first()
                : ($nextLesson ?? $lessons->last()),
        ]);
    }

    public function show(Lesson $lesson): View
    {
        $lessons = Lesson::query()
            ->orderBy('module_order')
            ->orderBy('position')
            ->get();

        $currentIndex = $lessons->search(fn (Lesson $item) => $item->is($lesson));
        $progress = Auth::user()?->lessonProgress()
            ->where('lesson_id', $lesson->id)
            ->first();
        $isBookmarked = Auth::user()?->lessonBookmarks()
            ->where('lesson_id', $lesson->id)
            ->exists() ?? false;
        $quizAttempts = Auth::user()?->quizAttempts()
            ->where('lesson_id', $lesson->id)
            ->latest()
            ->take(5)
            ->get() ?? collect();
        $discussions = $lesson->discussions()
            ->whereNull('parent_id')
            ->with(['user:id,name', 'replies.user:id,name'])
            ->latest()
            ->get();

        return view('learn.show', [
            'lesson' => $lesson,
            'progress' => $progress,
            'isBookmarked' => $isBookmarked,
            'quizAttempts' => $quizAttempts,
            'discussions' => $discussions,
            'previousLesson' => $currentIndex === false || $currentIndex === 0
                ? null
                : $lessons->get($currentIndex - 1),
            'nextLesson' => $currentIndex === false
                ? null
                : $lessons->get($currentIndex + 1),
            'lessonNumber' => $currentIndex === false ? null : $currentIndex + 1,
            'lessonCount' => $lessons->count(),
        ]);
    }

    public function complete(Request $request, Lesson $lesson): RedirectResponse
    {
        $request->user()->lessonProgress()->firstOrCreate(
            ['lesson_id' => $lesson->id],
            ['completed_at' => now()],
        );

        return to_route('learn.show', $lesson)
            ->with('status', 'Lesson marked as complete.');
    }

    public function submitQuiz(Request $request, Lesson $lesson): RedirectResponse
    {
        $quiz = $lesson->quiz ?? [];
        $rules = [
            'answers' => ['required', 'array', 'size:'.count($quiz)],
        ];

        foreach ($quiz as $index => $question) {
            $rules["answers.{$index}"] = [
                'required',
                'integer',
                Rule::in(array_keys($question['options'])),
            ];
        }

        $answers = $request->validate($rules)['answers'];
        $correctCount = 0;
        $feedback = [];

        foreach ($quiz as $index => $question) {
            $correct = (int) $answers[$index] === (int) $question['answer'];
            $correctCount += $correct ? 1 : 0;
            $feedback[] = [
                'correct' => $correct,
                'explanation' => $question['explanation'],
            ];
        }

        $request->user()?->quizAttempts()->create([
            'lesson_id' => $lesson->id,
            'score' => $correctCount,
            'total' => count($quiz),
        ]);

        return to_route('learn.show', $lesson)->with('quiz_result', [
            'score' => $correctCount,
            'total' => count($quiz),
            'feedback' => $feedback,
        ]);
    }

    public function quizHistory(Request $request): View
    {
        return view('learn.quiz-history', [
            'attempts' => $request->user()
                ->quizAttempts()
                ->with('lesson')
                ->latest()
                ->paginate(20),
        ]);
    }

    public function certificate(Request $request): View
    {
        $totalLessons = Lesson::count();
        $completedCount = $request->user()->lessonProgress()->count();

        abort_unless($totalLessons > 0 && $completedCount >= $totalLessons, 403);

        return view('learn.certificate', [
            'user' => $request->user(),
            'completedAt' => Carbon::parse($request->user()->lessonProgress()->max('completed_at')),
            'totalLessons' => $totalLessons,
        ]);
    }

    public function storeQuestion(Request $request, Lesson $lesson): RedirectResponse
    {
        $validated = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ]);

        $request->user()->lessonDiscussions()->create([
            'lesson_id' => $lesson->id,
            'body' => $validated['body'],
        ]);

        return to_route('learn.show', $lesson)->with('status', 'Your question was posted.');
    }

    public function storeReply(Request $request, Lesson $lesson, LessonDiscussion $discussion): RedirectResponse
    {
        abort_unless($discussion->lesson_id === $lesson->id && $discussion->parent_id === null, 404);

        $validated = $request->validate([
            'reply_body' => ['required', 'string', 'max:2000'],
        ]);

        $request->user()->lessonDiscussions()->create([
            'lesson_id' => $lesson->id,
            'parent_id' => $discussion->id,
            'body' => $validated['reply_body'],
        ]);

        return to_route('learn.show', $lesson)->with('status', 'Your reply was posted.');
    }

    public function bookmark(Request $request, Lesson $lesson): RedirectResponse
    {
        $request->user()->lessonBookmarks()->firstOrCreate([
            'lesson_id' => $lesson->id,
        ]);

        return back()->with('status', 'Lesson saved to your bookmarks.');
    }

    public function removeBookmark(Request $request, Lesson $lesson): RedirectResponse
    {
        $request->user()->lessonBookmarks()
            ->where('lesson_id', $lesson->id)
            ->delete();

        return back()->with('status', 'Lesson removed from your bookmarks.');
    }

    private function learningStats(?User $user, int $completedCount, int $totalLessonCount): array
    {
        if (! $user) {
            return [
                'currentStreak' => 0,
                'achievements' => [],
            ];
        }

        $activityDates = $user->lessonProgress()->pluck('completed_at')
            ->merge($user->quizAttempts()->pluck('created_at'))
            ->map(fn ($date) => Carbon::parse($date)->toDateString())
            ->unique()
            ->sortDesc()
            ->values();
        $currentStreak = 0;

        if ($activityDates->isNotEmpty()) {
            $latestActivity = Carbon::parse($activityDates->first())->startOfDay();
            $today = Carbon::today();

            if ($latestActivity->equalTo($today) || $latestActivity->equalTo($today->copy()->subDay())) {
                $expectedDate = $latestActivity->copy();

                foreach ($activityDates as $activityDate) {
                    if ($activityDate !== $expectedDate->toDateString()) {
                        break;
                    }

                    $currentStreak++;
                    $expectedDate->subDay();
                }
            }
        }

        return [
            'currentStreak' => $currentStreak,
            'achievements' => [
                [
                    'title' => 'First lesson',
                    'description' => 'Complete your first lesson.',
                    'earned' => $completedCount > 0,
                ],
                [
                    'title' => 'Quiz ace',
                    'description' => 'Get a perfect score on a quiz.',
                    'earned' => $user->quizAttempts()->whereColumn('score', 'total')->exists(),
                ],
                [
                    'title' => 'Three-day streak',
                    'description' => 'Learn on three consecutive days.',
                    'earned' => $currentStreak >= 3,
                ],
                [
                    'title' => 'Laravel graduate',
                    'description' => 'Complete every lesson in the learning path.',
                    'earned' => $totalLessonCount > 0 && $completedCount >= $totalLessonCount,
                ],
            ],
        ];
    }
}

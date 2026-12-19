<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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

        return view('learn.show', [
            'lesson' => $lesson,
            'progress' => $progress,
            'isBookmarked' => $isBookmarked,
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

        return to_route('learn.show', $lesson)->with('quiz_result', [
            'score' => $correctCount,
            'total' => count($quiz),
            'feedback' => $feedback,
        ]);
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
}

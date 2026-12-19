<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LearningController extends Controller
{
    public function index(): View
    {
        $lessons = Lesson::query()
            ->withCount([
                'progress as is_completed' => fn (Builder $query) => $query->where('user_id', Auth::id()),
            ])
            ->orderBy('module_order')
            ->orderBy('position')
            ->get();

        $completedCount = $lessons->where('is_completed', '>', 0)->count();
        $progressPercent = $lessons->isEmpty()
            ? 0
            : (int) round(($completedCount / $lessons->count()) * 100);
        $nextLesson = $lessons->first(fn (Lesson $lesson) => $lesson->is_completed == 0);

        return view('learn.index', [
            'modules' => $lessons->groupBy('module'),
            'lessons' => $lessons,
            'completedCount' => $completedCount,
            'progressPercent' => $progressPercent,
            'nextLesson' => $nextLesson,
            'continueLesson' => $nextLesson ?? $lessons->last(),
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

        return view('learn.show', [
            'lesson' => $lesson,
            'progress' => $progress,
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
}

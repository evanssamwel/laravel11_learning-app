<x-app-layout>
    <div class="mx-auto max-w-7xl space-y-10 px-4 py-10 sm:px-6 lg:px-8">
        <section class="learning-hero overflow-hidden rounded-3xl px-6 py-10 text-white shadow-xl sm:px-10 lg:px-12">
            <div class="grid items-center gap-10 lg:grid-cols-[1fr_auto]">
                <div class="max-w-3xl">
                    <p class="text-sm font-bold uppercase tracking-[0.2em] text-emerald-300">A practical Laravel learning path</p>
                    <h1 class="mt-4 text-4xl font-bold tracking-tight sm:text-5xl">Learn Laravel by building your understanding.</h1>
                    <p class="mt-5 max-w-2xl text-lg leading-8 text-slate-300">
                        Follow short, focused lessons from your first route to testing a secure application. Learn the idea, study the code, then try it yourself.
                    </p>
                    @if ($continueLesson)
                        <a href="{{ route('learn.show', $continueLesson) }}" class="mt-8 inline-flex items-center gap-2 rounded-xl bg-emerald-400 px-5 py-3 font-bold text-slate-950 transition hover:bg-emerald-300">
                            {{ $nextLesson ? ($completedCount ? 'Continue learning' : 'Start learning') : 'Review the lessons' }}
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    @endif
                </div>

                <div class="grid grid-cols-2 gap-3 lg:w-72">
                    <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                        <p class="text-3xl font-bold">{{ $moduleCount }}</p>
                        <p class="mt-1 text-sm text-slate-300">learning modules</p>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                        <p class="text-3xl font-bold">{{ $lessons->sum('duration_minutes') }}</p>
                        <p class="mt-1 text-sm text-slate-300">minutes of lessons</p>
                    </div>
                    <div class="col-span-2 rounded-2xl border border-white/10 bg-white/5 p-4">
                        <div class="flex items-center justify-between text-sm">
                            <span class="font-semibold text-slate-200">Your progress</span>
                            <span class="font-bold text-emerald-300">{{ $progressPercent }}%</span>
                        </div>
                        <div class="mt-3 h-2 overflow-hidden rounded-full bg-slate-700">
                            <div class="h-full rounded-full bg-emerald-400 transition-all" style="width: {{ $progressPercent }}%"></div>
                        </div>
                        @auth
                            <p class="mt-2 text-xs text-slate-400">{{ $completedCount }} of {{ $totalLessonCount }} lessons complete</p>
                            <p class="mt-1 text-xs text-slate-400">Current learning streak: {{ $currentStreak }} {{ Str::plural('day', $currentStreak) }}</p>
                        @else
                            <p class="mt-2 text-xs text-slate-400">Sign in to save your progress as you learn.</p>
                        @endauth
                    </div>
                </div>
            </div>
        </section>

        @auth
            <section aria-labelledby="achievement-heading">
                <div class="mb-4 flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <p class="text-sm font-bold uppercase tracking-wider text-emerald-700">Keep learning</p>
                        <h2 id="achievement-heading" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Your achievements</h2>
                    </div>
                    @if ($totalLessonCount > 0 && $completedCount >= $totalLessonCount)
                        <a href="{{ route('learn.certificate') }}" class="rounded-xl bg-emerald-600 px-4 py-3 text-sm font-bold text-white transition hover:bg-emerald-700">View completion certificate</a>
                    @endif
                </div>
                <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($achievements as $achievement)
                        <article class="rounded-2xl border {{ $achievement['earned'] ? 'border-emerald-200 bg-emerald-50' : 'border-slate-200 bg-white' }} p-4">
                            <p class="font-bold {{ $achievement['earned'] ? 'text-emerald-800' : 'text-slate-700' }}">{{ $achievement['title'] }}</p>
                            <p class="mt-1 text-sm leading-6 text-slate-600">{{ $achievement['description'] }}</p>
                            <p class="mt-2 text-xs font-semibold uppercase tracking-wide {{ $achievement['earned'] ? 'text-emerald-700' : 'text-slate-400' }}">{{ $achievement['earned'] ? 'Earned' : 'In progress' }}</p>
                        </article>
                    @endforeach
                </div>
            </section>
        @endauth

        <section>
            <div class="mb-6 flex flex-wrap items-end justify-between gap-3">
                <div>
                    <p class="text-sm font-bold uppercase tracking-wider text-emerald-700">The curriculum</p>
                    <h2 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">{{ $bookmarkedOnly ? 'Saved for later' : 'Your path to Laravel confidence' }}</h2>
                </div>
                @guest
                    <a href="{{ route('register') }}" class="text-sm font-semibold text-emerald-700 hover:text-emerald-800">Create a free account to track progress &rarr;</a>
                @endguest
            </div>

            <form method="GET" action="{{ $bookmarkedOnly ? route('learn.bookmarks') : route('learn.index') }}" class="mb-6 flex flex-col gap-3 sm:flex-row">
                <label for="lesson-search" class="sr-only">Search lessons</label>
                <input id="lesson-search" name="q" value="{{ $search }}" type="search" placeholder="Search lessons, topics, or modules..." class="min-h-12 flex-1 rounded-xl border-slate-300 bg-white px-4 text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-emerald-500 focus:ring-emerald-500">
                <button type="submit" class="rounded-xl bg-slate-900 px-5 py-3 text-sm font-bold text-white transition hover:bg-slate-700">Search lessons</button>
                @if ($search !== '')
                    <a href="{{ $bookmarkedOnly ? route('learn.bookmarks') : route('learn.index') }}" class="rounded-xl border border-slate-200 px-5 py-3 text-center text-sm font-semibold text-slate-600 transition hover:bg-slate-50">Clear</a>
                @endif
            </form>

            @forelse ($modules as $moduleName => $moduleLessons)
                <section class="mb-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <header class="flex items-center gap-4 border-b border-slate-100 bg-slate-50/70 px-5 py-4 sm:px-6">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-100 font-bold text-emerald-800">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <div>
                            <h3 class="font-bold text-slate-900">{{ $moduleName }}</h3>
                            <p class="text-sm text-slate-500">{{ $moduleLessons->count() }} {{ Str::plural('lesson', $moduleLessons->count()) }}</p>
                        </div>
                    </header>

                    <div class="divide-y divide-slate-100">
                        @foreach ($moduleLessons as $lesson)
                            @php($isComplete = $lesson->is_completed > 0)
                            <a href="{{ route('learn.show', $lesson) }}" class="group flex items-center gap-4 px-5 py-4 transition hover:bg-emerald-50/50 sm:px-6">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full {{ $isComplete ? 'bg-emerald-100 text-emerald-700' : 'border border-slate-200 bg-white text-slate-500 group-hover:border-emerald-300 group-hover:text-emerald-700' }}">
                                    @if ($isComplete)
                                        <span aria-label="Completed">&#10003;</span>
                                    @else
                                        <span class="text-sm font-semibold">{{ $loop->iteration }}</span>
                                    @endif
                                </span>
                                <span class="min-w-0 flex-1">
                                    <span class="block font-semibold text-slate-900 group-hover:text-emerald-800">{{ $lesson->title }}</span>
                                    <span class="mt-1 block text-sm leading-6 text-slate-500">{{ $lesson->summary }}</span>
                                </span>
                                @if ($lesson->is_bookmarked > 0)
                                    <span class="hidden rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-800 sm:block">Saved</span>
                                @endif
                                <span class="hidden shrink-0 text-sm text-slate-400 sm:block">{{ $lesson->duration_minutes }} min</span>
                                <span class="shrink-0 text-slate-400 transition group-hover:translate-x-1 group-hover:text-emerald-700" aria-hidden="true">&rarr;</span>
                            </a>
                        @endforeach
                    </div>
                </section>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-slate-600">
                    @if ($bookmarkedOnly)
                        <p class="font-semibold text-slate-800">No bookmarked lessons yet.</p>
                        <a href="{{ route('learn.index') }}" class="mt-2 inline-flex font-semibold text-emerald-700 hover:text-emerald-800">Browse the learning path &rarr;</a>
                    @elseif ($search !== '')
                        <p class="font-semibold text-slate-800">No lessons match “{{ $search }}”.</p>
                        <a href="{{ route('learn.index') }}" class="mt-2 inline-flex font-semibold text-emerald-700 hover:text-emerald-800">Clear your search &rarr;</a>
                    @else
                        The learning path is being prepared. Please check back soon.
                    @endif
                </div>
            @endforelse
        </section>
    </div>
</x-app-layout>

<x-app-layout>
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <a href="{{ route('learn.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 transition hover:text-emerald-700">
            <span aria-hidden="true">&larr;</span> All lessons
        </a>

        @php($quizResult = session('quiz_result'))

        <div class="mt-6 grid items-start gap-8 lg:grid-cols-[minmax(0,1fr)_18rem]">
            <article class="min-w-0 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-10">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-2 text-sm font-semibold">
                        <span class="rounded-full bg-emerald-50 px-3 py-1 text-emerald-800">{{ $lesson->module }}</span>
                        @if ($lessonNumber)
                            <span class="text-slate-400">Lesson {{ $lessonNumber }} of {{ $lessonCount }}</span>
                        @endif
                        <span class="text-slate-400">&middot; {{ $lesson->duration_minutes }} min</span>
                    </div>
                    @auth
                        @if ($isBookmarked)
                            <form method="POST" action="{{ route('learn.bookmark.destroy', $lesson) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-lg border border-amber-200 px-3 py-2 text-sm font-semibold text-amber-800 transition hover:bg-amber-50">Remove bookmark</button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('learn.bookmark', $lesson) }}">
                                @csrf
                                <button type="submit" class="rounded-lg border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-600 transition hover:border-amber-300 hover:text-amber-800">Save lesson</button>
                            </form>
                        @endif
                    @endauth
                </div>

                <h1 class="mt-5 text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl">{{ $lesson->title }}</h1>
                <p class="mt-4 text-lg leading-8 text-slate-600">{{ $lesson->summary }}</p>

                @if (session('status'))
                    <div class="mt-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800" role="status">
                        {{ session('status') }}
                    </div>
                @endif

                <div class="lesson-prose mt-8 space-y-5 text-base leading-8 text-slate-700">
                    @foreach (explode("\n\n", $lesson->content) as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>

                @if ($lesson->code_example)
                    <section class="mt-9">
                        <h2 class="mb-3 text-lg font-bold text-slate-900">Example</h2>
                        <pre class="lesson-code"><code>{{ $lesson->code_example }}</code></pre>
                    </section>
                @endif

                @if ($lesson->quiz)
                    <section class="mt-9 rounded-2xl border border-slate-200 bg-slate-50 p-5 sm:p-6">
                        <div>
                            <p class="text-sm font-bold uppercase tracking-wider text-emerald-700">Quick knowledge check</p>
                            <h2 class="mt-1 text-xl font-bold text-slate-900">Test what you learned</h2>
                            <p class="mt-1 text-sm text-slate-500">Answer each question to see your score and explanations.</p>
                        </div>

                        @if ($quizResult)
                            <div class="mt-5 rounded-xl border {{ $quizResult['score'] === $quizResult['total'] ? 'border-emerald-200 bg-emerald-50' : 'border-slate-200 bg-white' }} p-4" role="status">
                                <p class="font-bold text-slate-900">Score: {{ $quizResult['score'] }} / {{ $quizResult['total'] }}</p>
                                <div class="mt-3 space-y-3">
                                    @foreach ($quizResult['feedback'] as $item)
                                        <div class="text-sm leading-6">
                                            <p class="font-semibold {{ $item['correct'] ? 'text-emerald-700' : 'text-amber-800' }}">
                                                Question {{ $loop->iteration }}: {{ $item['correct'] ? 'Correct' : 'Review this one' }}
                                            </p>
                                            <p class="text-slate-600">{{ $item['explanation'] }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('learn.quiz', $lesson) }}" class="mt-5 space-y-6">
                            @csrf
                            @foreach ($lesson->quiz as $questionIndex => $question)
                                <fieldset>
                                    <legend class="font-semibold leading-6 text-slate-900">{{ $loop->iteration }}. {{ $question['question'] }}</legend>
                                    <div class="mt-3 space-y-2">
                                        @foreach ($question['options'] as $optionIndex => $option)
                                            <label for="quiz-{{ $questionIndex }}-{{ $optionIndex }}" class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 transition hover:border-emerald-300">
                                                <input id="quiz-{{ $questionIndex }}-{{ $optionIndex }}" type="radio" name="answers[{{ $questionIndex }}]" value="{{ $optionIndex }}" class="mt-1 accent-emerald-600" @checked(old('answers.'.$questionIndex) == $optionIndex) required>
                                                <span>{{ $option }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                    @error("answers.$questionIndex")
                                        <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p>
                                    @enderror
                                </fieldset>
                            @endforeach
                            <button type="submit" class="rounded-xl bg-slate-900 px-5 py-3 text-sm font-bold text-white transition hover:bg-slate-700">Check my answers</button>
                        </form>

                        @auth
                            @if ($quizAttempts->isNotEmpty())
                                <div class="mt-6 border-t border-slate-200 pt-5">
                                    <h3 class="font-bold text-slate-900">Your recent attempts</h3>
                                    <ul class="mt-2 space-y-2 text-sm text-slate-600">
                                        @foreach ($quizAttempts as $attempt)
                                            <li class="flex justify-between gap-3">
                                                <span>{{ $attempt->created_at->format('M j, Y g:i A') }}</span>
                                                <span class="font-semibold text-slate-800">{{ $attempt->score }} / {{ $attempt->total }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                    <a href="{{ route('learn.quiz-history') }}" class="mt-3 inline-flex text-sm font-semibold text-emerald-700 hover:text-emerald-800">View all quiz attempts &rarr;</a>
                                </div>
                            @endif
                        @endauth
                    </section>
                @endif

                @if ($lesson->flashcards)
                    <section class="mt-9 rounded-2xl border border-indigo-200 bg-indigo-50 p-5 sm:p-6" x-data="flashcardDeck(JSON.parse($el.dataset.flashcards))" data-flashcards="{{ json_encode($lesson->flashcards, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_HEX_TAG) }}">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <p class="text-sm font-bold uppercase tracking-wider text-indigo-700">Active recall</p>
                                <h2 class="mt-1 text-xl font-bold text-slate-900">Flashcard review</h2>
                                <p class="mt-1 text-sm text-slate-600">Try to recall the answer before revealing it. Mark tricky cards to see them again.</p>
                            </div>
                            <span class="rounded-full bg-white px-3 py-1 text-sm font-semibold text-indigo-700" x-text="`${queue.length} cards left`"></span>
                        </div>

                        <template x-if="!complete">
                            <div class="mt-5 rounded-xl border border-indigo-100 bg-white p-5">
                                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Question</p>
                                <p class="mt-2 text-lg font-semibold leading-7 text-slate-900" x-text="current.question"></p>
                                <div x-show="showAnswer" x-cloak class="mt-5 border-t border-slate-100 pt-4">
                                    <p class="text-xs font-bold uppercase tracking-wider text-emerald-700">Answer</p>
                                    <p class="mt-2 leading-7 text-slate-700" x-text="current.answer"></p>
                                </div>
                                <button type="button" x-show="!showAnswer" @click="showAnswer = true" class="mt-5 rounded-xl bg-indigo-700 px-4 py-3 text-sm font-bold text-white transition hover:bg-indigo-800">Show answer</button>
                                <div x-show="showAnswer" x-cloak class="mt-5 flex flex-wrap gap-3">
                                    <button type="button" @click="reviewAgain()" class="rounded-xl border border-slate-300 px-4 py-3 text-sm font-bold text-slate-700 transition hover:bg-slate-50">Review again</button>
                                    <button type="button" @click="gotIt()" class="rounded-xl bg-emerald-600 px-4 py-3 text-sm font-bold text-white transition hover:bg-emerald-700">Got it</button>
                                </div>
                            </div>
                        </template>
                        <p x-show="complete" x-cloak class="mt-5 rounded-xl bg-white p-5 font-semibold text-emerald-800" role="status">Review complete. Great work!</p>
                    </section>
                @endif

                <section class="mt-9 rounded-2xl border border-amber-200 bg-amber-50 p-5 sm:p-6">
                    <p class="text-sm font-bold uppercase tracking-wider text-amber-800">Try it yourself</p>
                    <p class="mt-2 leading-7 text-amber-950">{{ $lesson->exercise }}</p>
                </section>

                <section class="mt-9" id="discussions">
                    <div class="mb-5">
                        <p class="text-sm font-bold uppercase tracking-wider text-emerald-700">Learn together</p>
                        <h2 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Questions and answers</h2>
                        <p class="mt-2 text-sm text-slate-500">Ask about this lesson or help another learner with a reply.</p>
                    </div>

                    @auth
                        <form method="POST" action="{{ route('learn.discussions.store', $lesson) }}" class="mb-6 rounded-2xl border border-slate-200 bg-slate-50 p-5">
                            @csrf
                            <label for="discussion-question" class="font-semibold text-slate-800">Ask a question</label>
                            <textarea id="discussion-question" name="body" rows="3" maxlength="2000" required class="mt-2 block w-full rounded-xl border-slate-300 bg-white text-slate-900 shadow-sm focus:border-emerald-500 focus:ring-emerald-500" placeholder="What would you like help understanding?">{{ old('body') }}</textarea>
                            @error('body')
                                <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p>
                            @enderror
                            <button type="submit" class="mt-3 rounded-xl bg-emerald-600 px-4 py-3 text-sm font-bold text-white transition hover:bg-emerald-700">Post question</button>
                        </form>
                    @else
                        <p class="mb-6 rounded-xl bg-slate-50 p-4 text-sm text-slate-600">
                            <a href="{{ route('login') }}" class="font-bold text-emerald-700 hover:text-emerald-800">Sign in</a> to ask a question or reply.
                        </p>
                    @endauth

                    <div class="space-y-4">
                        @forelse ($discussions as $discussion)
                            <article class="rounded-2xl border border-slate-200 bg-white p-5">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <p class="font-bold text-slate-900">{{ $discussion->user->name }}</p>
                                    <time class="text-xs text-slate-500" datetime="{{ $discussion->created_at->toIso8601String() }}">{{ $discussion->created_at->format('M j, Y g:i A') }}</time>
                                </div>
                                <p class="mt-3 whitespace-pre-line leading-7 text-slate-700">{{ $discussion->body }}</p>

                                @foreach ($discussion->replies as $reply)
                                    <div class="ml-4 mt-4 border-l-2 border-emerald-200 pl-4 sm:ml-6">
                                        <div class="flex flex-wrap items-center justify-between gap-2">
                                            <p class="font-semibold text-slate-800">{{ $reply->user->name }}</p>
                                            <time class="text-xs text-slate-500" datetime="{{ $reply->created_at->toIso8601String() }}">{{ $reply->created_at->format('M j, Y g:i A') }}</time>
                                        </div>
                                        <p class="mt-2 whitespace-pre-line leading-7 text-slate-600">{{ $reply->body }}</p>
                                    </div>
                                @endforeach

                                @auth
                                    <form method="POST" action="{{ route('learn.discussions.reply', [$lesson, $discussion]) }}" class="mt-5 border-t border-slate-100 pt-4">
                                        @csrf
                                        <label for="reply-{{ $discussion->id }}" class="text-sm font-semibold text-slate-700">Write a reply</label>
                                        <textarea id="reply-{{ $discussion->id }}" name="reply_body" rows="2" maxlength="2000" required class="mt-2 block w-full rounded-xl border-slate-300 bg-white text-slate-900 shadow-sm focus:border-emerald-500 focus:ring-emerald-500" placeholder="Share a helpful explanation..."></textarea>
                                        @error('reply_body')
                                            <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p>
                                        @enderror
                                        <button type="submit" class="mt-2 rounded-lg border border-slate-200 px-4 py-2 text-sm font-bold text-slate-700 transition hover:bg-slate-50">Reply</button>
                                    </form>
                                @endauth
                            </article>
                        @empty
                            <p class="rounded-xl border border-dashed border-slate-300 p-5 text-sm text-slate-500">No questions yet. Start the discussion for this lesson.</p>
                        @endforelse
                    </div>
                </section>

                <div class="mt-8 flex flex-wrap items-center justify-between gap-4 border-t border-slate-100 pt-6">
                    @auth
                        @if ($progress)
                            <p class="inline-flex items-center gap-2 text-sm font-semibold text-emerald-700">
                                <span aria-hidden="true">&#10003;</span>
                                Completed {{ $progress->completed_at->format('M j, Y') }}
                            </p>
                        @else
                            <form method="POST" action="{{ route('learn.complete', $lesson) }}">
                                @csrf
                                <button type="submit" class="rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">
                                    Mark lesson complete
                                </button>
                            </form>
                        @endif
                    @else
                        <p class="text-sm text-slate-500">
                            <a href="{{ route('login') }}" class="font-bold text-emerald-700 hover:text-emerald-800">Sign in</a>
                            or
                            <a href="{{ route('register') }}" class="font-bold text-emerald-700 hover:text-emerald-800">create an account</a>
                            to track your progress.
                        </p>
                    @endauth

                    <div class="flex gap-3">
                        @if ($previousLesson)
                            <a href="{{ route('learn.show', $previousLesson) }}" class="rounded-xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-700 transition hover:border-slate-300 hover:bg-slate-50">Previous</a>
                        @endif
                        @if ($nextLesson)
                            <a href="{{ route('learn.show', $nextLesson) }}" class="rounded-xl bg-slate-900 px-4 py-3 text-sm font-semibold text-white transition hover:bg-slate-700">Next lesson &rarr;</a>
                        @endif
                    </div>
                </div>
            </article>

            <aside class="space-y-4">
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-bold uppercase tracking-wider text-slate-400">In this module</p>
                    <h2 class="mt-2 text-lg font-bold text-slate-900">{{ $lesson->module }}</h2>
                    <p class="mt-2 text-sm leading-6 text-slate-500">Build your skills step by step. Try the exercise before moving on.</p>
                    <a href="{{ route('learn.index') }}" class="mt-4 inline-flex text-sm font-semibold text-emerald-700 hover:text-emerald-800">View the full learning path &rarr;</a>
                </div>

                @auth
                    <div class="rounded-2xl bg-slate-900 p-5 text-white">
                        <p class="text-sm font-semibold text-emerald-300">Keep going</p>
                        <p class="mt-2 text-sm leading-6 text-slate-300">Mark lessons complete to build your personal progress record.</p>
                    </div>
                @endauth
            </aside>
        </div>
    </div>
</x-app-layout>

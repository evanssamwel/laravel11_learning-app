<x-app-layout>
    <div class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="mb-8">
            <p class="text-sm font-bold uppercase tracking-wider text-emerald-700">Your learning record</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950">Quiz history</h1>
            <p class="mt-2 text-slate-600">Your saved attempts are private to your account. You can retake any lesson quiz at any time.</p>
        </div>

        @forelse ($attempts as $attempt)
            <article class="mb-3 flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div>
                    <h2 class="font-bold text-slate-900">{{ $attempt->lesson->title }}</h2>
                    <p class="mt-1 text-sm text-slate-500">{{ $attempt->created_at->format('M j, Y \a\t g:i A') }}</p>
                </div>
                <div class="flex items-center gap-4">
                    <p class="font-bold text-emerald-700">Score: {{ $attempt->score }} / {{ $attempt->total }}</p>
                    <a href="{{ route('learn.show', $attempt->lesson) }}" class="text-sm font-semibold text-slate-700 underline decoration-slate-300 underline-offset-4 hover:text-emerald-700">Review lesson</a>
                </div>
            </article>
        @empty
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center">
                <p class="font-semibold text-slate-800">No quiz attempts saved yet.</p>
                <p class="mt-2 text-sm text-slate-500">Take a lesson quiz while signed in and your score will appear here.</p>
                <a href="{{ route('learn.index') }}" class="mt-4 inline-flex font-semibold text-emerald-700 hover:text-emerald-800">Browse lessons &rarr;</a>
            </div>
        @endforelse

        <div class="mt-6">{{ $attempts->links() }}</div>
    </div>
</x-app-layout>

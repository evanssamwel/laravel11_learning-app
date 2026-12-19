<x-app-layout>
    <div class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="no-print mb-6 flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('learn.index') }}" class="text-sm font-semibold text-slate-600 hover:text-emerald-700">&larr; Back to learning path</a>
            <button type="button" onclick="window.print()" class="rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-emerald-700">Print or save as PDF</button>
        </div>

        <article class="border-8 border-double border-emerald-700 bg-white p-8 text-center shadow-xl sm:p-16">
            <p class="text-sm font-bold uppercase tracking-[0.3em] text-emerald-700">Laravel Learn</p>
            <h1 class="mt-10 text-4xl font-bold tracking-tight text-slate-950 sm:text-5xl">Certificate of Completion</h1>
            <p class="mt-8 text-lg text-slate-600">This recognizes that</p>
            <p class="mt-3 border-b border-slate-300 pb-4 text-3xl font-semibold text-slate-900">{{ $user->name }}</p>
            <p class="mx-auto mt-6 max-w-2xl text-lg leading-8 text-slate-600">
                completed all {{ $totalLessons }} lessons in the Laravel Learn self-study curriculum.
            </p>
            <p class="mt-10 text-sm font-semibold uppercase tracking-wider text-slate-500">Completed {{ $completedAt->format('F j, Y') }}</p>
            <p class="mt-8 text-xs text-slate-400">A record of self-directed learning. This is not an accredited professional qualification.</p>
        </article>
    </div>
</x-app-layout>

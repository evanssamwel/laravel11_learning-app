<nav x-data="{ open: false }" class="border-b border-slate-200 bg-white {{ request()->routeIs('learn.certificate') ? 'no-print' : '' }}">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 justify-between">
            <div class="flex items-center gap-8">
                <a href="{{ route('learn.index') }}" class="flex items-center gap-3">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-600 text-lg font-bold text-white">L</span>
                    <span class="text-lg font-bold tracking-tight text-slate-900">Laravel <span class="text-emerald-600">Learn</span></span>
                </a>

                <div class="hidden items-center gap-6 sm:flex">
                    <x-nav-link :href="route('learn.index')" :active="request()->routeIs('learn.*', 'dashboard')">
                        Learning path
                    </x-nav-link>
                    @auth
                        <x-nav-link :href="route('note.index')" :active="request()->routeIs('note.*')">
                            My notes
                        </x-nav-link>
                        <x-nav-link :href="route('learn.bookmarks')" :active="request()->routeIs('learn.bookmarks')">
                            Saved lessons
                        </x-nav-link>
                        <x-nav-link :href="route('learn.quiz-history')" :active="request()->routeIs('learn.quiz-history')">
                            Quiz history
                        </x-nav-link>
                    @endauth
                </div>
            </div>

            <div class="hidden items-center gap-3 sm:flex">
                <button x-data="themeToggle" @click="toggle()" :aria-pressed="dark.toString()" class="rounded-lg px-3 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-100 hover:text-slate-900" aria-label="Toggle color theme">
                    <span x-text="dark ? 'Light mode' : 'Dark mode'"></span>
                </button>
                @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-50 hover:text-slate-900 focus:outline-none">
                                {{ Auth::user()->name }}
                                <svg class="h-4 w-4 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">Profile</x-dropdown-link>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                    Log out
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <a href="{{ route('login') }}" class="rounded-lg px-3 py-2 text-sm font-semibold text-slate-600 transition hover:text-slate-900">Sign in</a>
                    <a href="{{ route('register') }}" class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-700">Create free account</a>
                @endauth
            </div>

            <div class="flex items-center sm:hidden">
                <button @click="open = !open" class="inline-flex items-center justify-center rounded-lg p-2 text-slate-500 transition hover:bg-slate-100 hover:text-slate-700 focus:outline-none" aria-label="Toggle navigation">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                        <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div x-show="open" x-cloak class="border-t border-slate-100 bg-white sm:hidden">
        <div class="space-y-1 px-4 py-3">
            <x-responsive-nav-link :href="route('learn.index')" :active="request()->routeIs('learn.*', 'dashboard')">
                Learning path
            </x-responsive-nav-link>
            <button x-data="themeToggle" @click="toggle()" :aria-pressed="dark.toString()" class="block w-full rounded-lg px-4 py-2 text-left text-sm font-semibold text-slate-600 transition hover:bg-slate-100 hover:text-slate-900" aria-label="Toggle color theme">
                <span x-text="dark ? 'Switch to light mode' : 'Switch to dark mode'"></span>
            </button>
            @auth
                <x-responsive-nav-link :href="route('note.index')" :active="request()->routeIs('note.*')">
                    My notes
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('learn.bookmarks')" :active="request()->routeIs('learn.bookmarks')">
                    Saved lessons
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('learn.quiz-history')" :active="request()->routeIs('learn.quiz-history')">
                    Quiz history
                </x-responsive-nav-link>
            @else
                <x-responsive-nav-link :href="route('login')">Sign in</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('register')">Create free account</x-responsive-nav-link>
            @endauth
        </div>

        @auth
            <div class="border-t border-slate-100 px-4 py-3">
                <div class="font-medium text-slate-900">{{ Auth::user()->name }}</div>
                <div class="text-sm text-slate-500">{{ Auth::user()->email }}</div>
                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('profile.edit')">Profile</x-responsive-nav-link>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                            Log out
                        </x-responsive-nav-link>
                    </form>
                </div>
            </div>
        @endauth
    </div>
</nav>

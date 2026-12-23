<div class="nav-backdrop" data-nav-close hidden></div>

<aside class="sidebar" id="app-navigation" data-sidebar aria-label="Main navigation">
    <button class="nav-toggle" type="button" data-nav-toggle aria-controls="app-navigation" aria-expanded="false" aria-label="Open navigation" title="Open navigation">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16" /></svg>
    </button>

    <p class="nav-caption">Workspace</p>
    <nav class="nav-links" aria-label="Workspace">
        <a class="nav-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}" href="{{ route('dashboard') }}" aria-label="Overview" title="Overview" @if (request()->routeIs('dashboard')) aria-current="page" @endif>
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3.5 10 8.5-7 8.5 7v10.5h-6v-6h-5v6h-6z" /></svg>
            <span class="nav-label">Overview</span>
        </a>
        @foreach ([
            ['route' => 'book-categories.index', 'label' => 'Categories', 'prefix' => 'book-categories', 'icon' => 'category'],
            ['route' => 'books.index', 'label' => 'Books', 'prefix' => 'books', 'icon' => 'books'],
            ['route' => 'member-types.index', 'label' => 'Member types', 'prefix' => 'member-types', 'icon' => 'member-type'],
            ['route' => 'library-members.index', 'label' => 'Members', 'prefix' => 'library-members', 'icon' => 'members'],
            ['route' => 'reservations.index', 'label' => 'Reservations', 'prefix' => 'reservations', 'icon' => 'calendar'],
            ['route' => 'borrowings.index', 'label' => 'Borrowings', 'prefix' => 'borrowings', 'icon' => 'borrowings'],
            ['route' => 'fine-payments.index', 'label' => 'Fine payments', 'prefix' => 'fine-payments', 'icon' => 'receipt'],
        ] as $link)
            @if (Route::has($link['route']))
                <a class="nav-link {{ request()->routeIs($link['prefix'].'.*') ? 'is-active' : '' }}" href="{{ route($link['route']) }}" aria-label="{{ $link['label'] }}" title="{{ $link['label'] }}" @if (request()->routeIs($link['prefix'].'.*')) aria-current="page" @endif>
                    @switch($link['icon'])
                        @case('category')
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 4.5h8.5L20 12l-8 8-8-8z" /><circle cx="9" cy="9.5" r="1.25" /></svg>
                            @break
                        @case('books')
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 4.5h13a2 2 0 0 1 2 2v13H7a2 2 0 0 1-2-2zM5 4.5v13a2 2 0 0 0 2 2M9 8h7M9 12h7M9 16h5" /></svg>
                            @break
                        @case('member-type')
                            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3.5" y="5" width="17" height="14" rx="3" /><circle cx="9" cy="10" r="2" /><path d="M5.5 16a3.5 3.5 0 0 1 7 0M14.5 9h3M14.5 13h3" /></svg>
                            @break
                        @case('members')
                            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3" /><path d="M3.5 19a5.5 5.5 0 0 1 11 0M16 5.5a3 3 0 0 1 0 5.8M17 14a5 5 0 0 1 3.5 5" /></svg>
                            @break
                        @case('calendar')
                            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3.5" y="5" width="17" height="16" rx="3" /><path d="M7.5 3v4M16.5 3v4M3.5 10h17M8 14h.01M12 14h.01M16 14h.01M8 17h.01M12 17h.01" /></svg>
                            @break
                        @case('borrowings')
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 7h13l-3-3M17 17H4l3 3M20 7l-3 3M4 17l3-3" /></svg>
                            @break
                        @case('receipt')
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 3.5h12v17l-3-2-3 2-3-2-3 2zM9 8h6M9 12h6M9 16h3" /></svg>
                            @break
                    @endswitch
                    <span class="nav-label">{{ $link['label'] }}</span>
                </a>
            @endif
        @endforeach
    </nav>

    <div class="sidebar-footer">
        <button class="nav-link theme-toggle" type="button" data-theme-toggle role="switch" aria-checked="false" aria-label="Dark mode" title="Dark mode">
            <svg class="theme-sun" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4" /><path d="M12 2.5v2M12 19.5v2M4.93 4.93l1.42 1.42M17.65 17.65l1.42 1.42M2.5 12h2M19.5 12h2M4.93 19.07l1.42-1.42M17.65 6.35l1.42-1.42" /></svg>
            <svg class="theme-moon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 15.2A8.4 8.4 0 0 1 8.8 4 8.5 8.5 0 1 0 20 15.2Z" /></svg>
            <span class="nav-label">Dark mode</span>
        </button>
        <a class="nav-link {{ request()->routeIs('profile.*') ? 'is-active' : '' }}" href="{{ route('profile.edit') }}" aria-label="Profile" title="Profile" @if (request()->routeIs('profile.*')) aria-current="page" @endif>
            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="3.5" /><path d="M4.5 20a7.5 7.5 0 0 1 15 0" /></svg>
            <span class="nav-label">Profile</span>
        </a>
    </div>
</aside>

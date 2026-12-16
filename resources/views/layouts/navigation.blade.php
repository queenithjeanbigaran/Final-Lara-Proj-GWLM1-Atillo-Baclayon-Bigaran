<aside class="sidebar">
    <a class="brand-lockup" href="{{ route('dashboard') }}">
        <x-application-logo />
        <span>
            <strong>ShelfWise</strong>
            <small>Library management</small>
        </span>
    </a>

    <div class="nav-caption">Workspace</div>
    <nav class="nav-links" aria-label="Main navigation">
        <a class="nav-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}" href="{{ route('dashboard') }}">
            <span class="nav-glyph" aria-hidden="true">⌂</span>
            <span>Overview</span>
        </a>
        @foreach ([
            ['route' => 'books.index', 'label' => 'Books', 'prefix' => 'books'],
            ['route' => 'library-members.index', 'label' => 'Members', 'prefix' => 'library-members'],
            ['route' => 'reservations.index', 'label' => 'Reservations', 'prefix' => 'reservations'],
            ['route' => 'borrowings.index', 'label' => 'Borrowings', 'prefix' => 'borrowings'],
            ['route' => 'fine-payments.index', 'label' => 'Fine payments', 'prefix' => 'fine-payments'],
        ] as $link)
            @if (Route::has($link['route']))
                <a class="nav-link {{ request()->routeIs($link['prefix'].'.*') ? 'is-active' : '' }}" href="{{ route($link['route']) }}">
                    <span class="nav-glyph" aria-hidden="true">·</span>
                    <span>{{ $link['label'] }}</span>
                </a>
            @endif
        @endforeach
        <a class="nav-link {{ request()->routeIs('profile.*') ? 'is-active' : '' }}" href="{{ route('profile.edit') }}">
            <span class="nav-glyph" aria-hidden="true">○</span>
            <span>Profile</span>
        </a>
    </nav>

    <div class="sidebar-note">
        <span class="sidebar-note-mark" aria-hidden="true">✦</span>
        <p>Keep your library organized, one record at a time.</p>
    </div>
</aside>

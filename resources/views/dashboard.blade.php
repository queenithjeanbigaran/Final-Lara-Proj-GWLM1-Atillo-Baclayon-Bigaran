<x-app-layout>
    <x-slot name="header">
        <div class="header-title">
            <span class="eyebrow">ShelfWise / Overview</span>
            <h1>Library dashboard</h1>
        </div>
    </x-slot>

    <section class="welcome-row">
        <div>
            <p class="eyebrow">{{ now()->format('l, F j, Y') }}</p>
            <h2>Your library, at a glance.</h2>
            <p class="welcome-copy">A calm place to keep books, members, and borrowing activity in view.</p>
        </div>
        <div class="welcome-stamp" aria-hidden="true">
            <span>READ</span>
            <strong>·</strong>
            <span>RETURN</span>
            <strong>·</strong>
            <span>REPEAT</span>
        </div>
    </section>

    @unless ($modulesReady)
        <p class="module-notice" role="status">Library counts will appear as the Books, Members, and Borrowings modules are added.</p>
    @endunless

    <section class="metrics-grid" aria-label="Library summary">
        <article class="metric-card metric-forest">
            <div class="metric-topline"><span class="metric-mark" aria-hidden="true">B</span><span class="metric-label">Book titles</span></div>
            <strong class="metric-value">{{ number_format($bookCount) }}</strong>
            <p>Titles in the collection</p>
        </article>
        <article class="metric-card metric-gold">
            <div class="metric-topline"><span class="metric-mark" aria-hidden="true">M</span><span class="metric-label">Library members</span></div>
            <strong class="metric-value">{{ number_format($memberCount) }}</strong>
            <p>Students and instructors</p>
        </article>
        <article class="metric-card metric-sand">
            <div class="metric-topline"><span class="metric-mark" aria-hidden="true">↗</span><span class="metric-label">Open loans</span></div>
            <strong class="metric-value">{{ number_format($openLoanCount) }}</strong>
            <p>Items not yet returned</p>
        </article>
        <article class="metric-card metric-clay">
            <div class="metric-topline"><span class="metric-mark" aria-hidden="true">!</span><span class="metric-label">Overdue loans</span></div>
            <strong class="metric-value">{{ number_format($overdueLoanCount) }}</strong>
            <p>Past their due date</p>
        </article>
    </section>

    <section class="panel chart-panel" aria-labelledby="borrowing-chart-title">
        <div class="panel-heading">
            <div>
                <span class="eyebrow">Borrowing activity</span>
                <h2 id="borrowing-chart-title">Loans by month</h2>
            </div>
            <span class="period-tag">Last 6 months</span>
        </div>
        <div class="chart-wrap">
            <canvas data-borrowing-chart='@json($chartData)' aria-label="Borrowing count by month" role="img"></canvas>
        </div>
    </section>
</x-app-layout>

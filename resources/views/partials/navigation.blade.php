<header class="site-header" data-site-header>
    <nav class="site-nav shell" aria-label="Primary navigation">
        <a class="wordmark" href="{{ route('home') }}" aria-label="The Band Lab home">
            <span>TBL</span>
            <small>The Band Lab</small>
        </a>

        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-menu" data-nav-toggle>
            <i class="ph ph-list" aria-hidden="true"></i>
            <span class="sr-only">Open navigation</span>
        </button>

        <div class="nav-menu" id="primary-menu" data-nav-menu>
            <div class="nav-links">
                <div class="nav-group">
                    <button class="nav-link nav-group-trigger" type="button" aria-expanded="false">
                        Labs <i class="ph ph-caret-down" aria-hidden="true"></i>
                    </button>
                    <div class="nav-dropdown">
                        <a href="{{ route('labs.show', 'tbl') }}">The Band Lab</a>
                        <a href="{{ route('labs.show', 'tsl') }}">The Strings Lab</a>
                        <a href="{{ route('labs.show', 'tvl') }}">The Voice Lab</a>
                        <a href="{{ route('labs.show', 'tel') }}">The Event Lab</a>
                    </div>
                </div>
                <div class="nav-group">
                    <button class="nav-link nav-group-trigger" type="button" aria-expanded="false">
                        About <i class="ph ph-caret-down" aria-hidden="true"></i>
                    </button>
                    <div class="nav-dropdown">
                        <a href="{{ route('story') }}">Our Story</a>
                        <a href="{{ route('objectives') }}">Our Objectives</a>
                        <a href="{{ route('milestones') }}">Milestones</a>
                        <a href="{{ route('partners') }}">Partners</a>
                    </div>
                </div>
                <a class="nav-link" href="{{ route('services') }}">Services</a>
                <a class="nav-link" href="{{ route('events.index') }}">Events</a>
                <a class="nav-link" href="{{ route('contact') }}">Contact</a>
            </div>
            <div class="nav-actions">
                <a class="text-link" href="{{ route('join') }}">Join</a>
                <a class="button button-light button-small" href="{{ route('donate') }}">Donate</a>
            </div>
        </div>
    </nav>
</header>

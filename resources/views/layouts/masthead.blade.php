<header class="gotry-masthead">
    <a class="gotry-masthead-logo" href="{{ route('home') }}" aria-label="GoTry home">
        <span class="preview-wordmark" aria-hidden="true">Go<span>Try</span><svg viewBox="0 0 24 24" fill="currentColor"><path d="m12 2 3.1 6.3 6.9 1-5 4.8 1.2 6.9-6.2-3.3L5.8 21 7 14.1 2 9.3l6.9-1z"/></svg></span>
    </a>
    <nav class="preview-primary-nav" aria-label="Explore GoTry">
        <a href="{{ route('activities.index') }}" @if(request()->routeIs('home', 'activities.*')) aria-current="page" @endif>Find activities</a>
        @if(auth()->guest() || auth()->user()->role === 'parent')
            <a href="{{ route('parent.dashboard') }}" @if(request()->routeIs('parent.*')) aria-current="page" @endif>My List</a>
        @else
            <a href="{{ route('dashboard') }}">Dashboard</a>
        @endif
        <a href="{{ route('home') }}#for-parents">For parents</a>
    </nav>
    <div class="gotry-masthead-actions">
        <details class="gotry-menu">
            <summary aria-label="{{ auth()->check() ? 'Account menu' : 'Navigation menu' }}">
                @include('layouts.navigation-icon', ['icon' => 'user'])
                <span>{{ auth()->check() ? 'My account' : 'Sign in' }}</span><span class="account-chevron" aria-hidden="true">@include('layouts.navigation-icon', ['icon' => 'chevron'])</span>
            </summary>
            @include('layouts.preview-account')
        </details>
    </div>
</header>

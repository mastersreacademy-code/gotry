<header class="gotry-masthead">
    @if(View::hasSection('auth-layout'))<div class="auth-brand-lockup">@endif
    <a class="gotry-masthead-logo" href="{{ route('home') }}" aria-label="GoTry home">
        <img src="{{ asset('images/gotry-activity-logo.webp') }}" alt="GoTry" width="146" height="97">
    </a>
    @if(View::hasSection('auth-layout'))
        <div class="auth-brand-caption"><strong>Try before you enrol</strong><span>A little trial. A big discovery.</span></div>
        </div>
        <a class="auth-back-link" href="{{ route('activities.index') }}"><span aria-hidden="true">←</span> Back to activities</a>
    @else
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
    @endif
</header>

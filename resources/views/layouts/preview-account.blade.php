<div class="preview-account-popover">
    <div class="preview-account-identity">
        <span class="preview-account-avatar">@include('layouts.navigation-icon', ['icon' => 'user'])</span>
        <div><strong>{{ auth()->user()?->name ?? 'Welcome to GoTry' }}</strong><span>{{ auth()->check() ? ucfirst(auth()->user()->role).' account' : 'Their next adventure starts here' }}</span></div>
    </div>
    <nav aria-label="Account navigation">
        @auth
            @if(auth()->user()->role === 'parent')
                <a href="{{ route('parent.dashboard') }}">@include('layouts.navigation-icon', ['icon' => 'list'])<span>My List</span></a>
                <a href="{{ route('parent.children') }}">@include('layouts.navigation-icon', ['icon' => 'users'])<span>My children</span></a>
            @else
                <a href="{{ route('dashboard') }}">@include('layouts.navigation-icon', ['icon' => 'dashboard'])<span>Dashboard</span></a>
            @endif
            <a href="{{ route('notifications.index') }}">@include('layouts.navigation-icon', ['icon' => 'bell'])<span>Notifications</span></a>
            <form method="post" action="{{ route('logout') }}">@csrf<button type="submit">@include('layouts.navigation-icon', ['icon' => 'logout'])<span>Sign out</span></button></form>
        @else
            <a href="{{ route('login') }}">@include('layouts.navigation-icon', ['icon' => 'login'])<span>Sign in</span></a>
            <a href="{{ route('register') }}">@include('layouts.navigation-icon', ['icon' => 'add'])<span>Create account</span></a>
        @endauth
    </nav>
</div>

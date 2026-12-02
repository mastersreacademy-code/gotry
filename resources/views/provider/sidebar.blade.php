<nav class="provider-sidebar staff-sidebar" aria-label="Provider workspace">
    <p class="staff-nav-caption">Provider workspace</p>
    <a href="{{ route('provider.dashboard') }}" @if(request()->routeIs('provider.dashboard', 'provider.activity')) aria-current="page" @endif>@include('layouts.navigation-icon', ['icon' => 'list'])<span>My activities</span></a>
    <a href="{{ route('provider.create') }}" @if(!request()->routeIs('provider.dashboard', 'provider.activity')) aria-current="page" @endif>@include('layouts.navigation-icon', ['icon' => 'add'])<span>{{ ($draftStep ?? null) ? 'Continue draft' : 'New activity' }}</span></a>
    <a href="{{ route('notifications.index') }}">@include('layouts.navigation-icon', ['icon' => 'bell'])<span>Notifications</span></a>
    <a href="{{ route('activities.index') }}">@include('layouts.navigation-icon', ['icon' => 'home'])<span>Explore activities</span></a>
</nav>

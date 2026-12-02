<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>@yield('title', 'GoTry — Try before you enrol')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
    <link rel="stylesheet" href="{{ asset('css/redesign.css').'?v=3' }}">
    <link rel="stylesheet" href="{{ asset('css/navigation-preview.css').'?v=1' }}">
    @if(View::hasSection('auth-layout'))
        <link rel="stylesheet" href="{{ asset('css/auth-preview.css').'?v=2' }}">
    @endif
    <link rel="stylesheet" href="{{ asset('css/password-visibility.css') }}">
    @if(request()->routeIs('admin.*', 'provider.*'))
        <link rel="stylesheet" href="{{ asset('css/staff-preview.css').'?v=1' }}">
    @endif
    @if(request()->routeIs('activities.show'))
        <link rel="stylesheet" href="{{ asset('css/trial-summary.css').'?v=2' }}">
    @endif
</head>
<body class="design-preview{{ View::hasSection('auth-layout') ? ' auth-preview' : '' }}">
<a class="skip-link" href="#main-content">Skip to content</a>
@unless (View::hasSection('activity-masthead-navigation'))
@include('layouts.masthead')
@endunless
<main id="main-content" tabindex="-1">
@if(request()->routeIs('provider.*') && !request()->routeIs('provider.dashboard'))
    <div class="provider-workspace staff-provider-detail">
        @include('provider.sidebar')
        <div class="provider-list-content">@yield('content')</div>
    </div>
@else
    @yield('content')
@endif
</main>
<footer>GoTry · Development preview · No live bookings or payments</footer>
<script type="module" src="{{ asset('js/password-visibility.mjs') }}"></script>
</body>
</html>

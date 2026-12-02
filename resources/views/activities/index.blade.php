@extends('layouts.app')
@section('title', 'Explore activities · GoTry')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/discovery.css') }}">
@endpush
@section('content')
<div class="discovery-ui discovery-directory">
    <div class="discovery-heading redesign-home-hero">
        <div class="redesign-home-copy">
        <h1>Find their next<br><span>favourite thing.</span></h1>
        <p>Discover and try children’s activities across Sydney. Explore, register interest and give them a chance to try something new.</p>
    <form id="find-activities" class="discovery-filters panel" method="get" action="{{ route('activities.index') }}">
        <div>
            <label for="activity-search">Activity name</label>
            <input id="activity-search" type="search" name="q" value="{{ $filters['q'] ?? '' }}" maxlength="100" placeholder="Try piano, soccer or swimming">
        </div>
        <div>
            <label for="activity-category">Category</label>
            <select id="activity-category" name="category">
                <option value="">All categories</option>
                @foreach($categories as $category)
                    <option value="{{ $category }}" @selected(($filters['category'] ?? '') === $category)>{{ $category }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit">Find activities</button>
        @if(!empty($filters['q']) || !empty($filters['category']))
            <a class="button secondary" href="{{ route('activities.index') }}">Clear filters</a>
        @endif
    </form>
        <nav class="discovery-category-pills" aria-label="Activity categories">
            @foreach(['' => 'All', 'Sports & Fitness' => 'Sport', 'Music' => 'Music', 'Arts & Crafts' => 'Art'] as $value => $label)
                <a class="category-pill category-pill-{{ strtolower($label) }}" href="{{ route('activities.index', array_filter(['q' => $filters['q'] ?? null, 'category' => $value])) }}" @if(($filters['category'] ?? '') === $value) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
            <a class="category-pill category-pill-swimming" href="{{ route('activities.index', ['q' => 'swim', 'category' => 'Sports & Fitness']) }}">Swimming</a>
        </nav>
        </div>
        <div class="redesign-home-photos" aria-hidden="true">
            <img class="collage-art" src="{{ asset('images/art-trial.webp') }}" alt="" width="600" height="400" fetchpriority="high">
            <img class="collage-music" src="{{ asset('images/music-trial.webp') }}" alt="" width="600" height="400">
            <img class="collage-swimming" src="{{ asset('images/swimming-trial.webp') }}" alt="" width="600" height="400">
            <img class="collage-soccer" src="{{ asset('images/soccer-trial.webp') }}" alt="" width="600" height="400">
        </div>
    </div>
    @if($errors->any())<p class="error" role="alert">{{ $errors->first() }}</p>@endif
    <div class="directory-results-heading">
        <h2>{{ !empty($filters['q']) || !empty($filters['category']) ? 'Search results' : 'Activities to explore' }}</h2>
        <p>{{ $activities->total() }} {{ $activities->total() === 1 ? 'activity' : 'activities' }}</p>
    </div>
    <div class="discovery-grid">
        @forelse($activities as $activity)
            @php
                $slots = collect($availability[$activity->id]);
                $open = $slots->where('open', true)->count();
                $waiting = $slots->contains('can_waitlist', true);
                $individual = ($activity->details['trial_type'] ?? null) === 'individual';
                $photo = match (true) {
                    $activity->category === 'Arts & Crafts' => 'art-trial.webp',
                    $activity->category === 'Music' => 'music-trial.webp',
                    $activity->category === 'Sports & Fitness' && preg_match('/\bswim(?:ming)?\b/i', $activity->title) => 'swimming-trial.webp',
                    $activity->category === 'Sports & Fitness' && preg_match('/\b(?:soccer|football)\b/i', $activity->title) => 'soccer-trial.webp',
                    default => null,
                };
            @endphp
            <article class="discovery-card">
                @if($photo)
                    <img class="directory-card-photo" src="{{ asset('images/'.$photo) }}" alt="" width="640" height="360" loading="lazy">
                @endif
                <div class="directory-card-body">
                <p class="eyebrow">{{ $activity->category }}</p>
                <h2><a href="{{ route('activities.show', $activity) }}">{{ $activity->title }}</a></h2>
                <p>{{ $activity->details['venue'] }} · Ages {{ $activity->details['min_age'] }}–{{ $activity->details['max_age'] }}</p>
                <div class="directory-card-bottom"><span @class(['discovery-badge', 'discovery-badge-open' => $open, 'discovery-badge-wait' => !$open && $waiting])>
                    {{ $open ? ($individual ? 'Enquiries open' : ($open === 1 ? '1 session open' : $open.' sessions open')) : ($waiting ? 'Waitlist open' : 'Registrations closed') }}
                </span>
                @if($open && $waiting)<span class="discovery-badge discovery-badge-wait">Waitlist also open</span>@endif
                <a class="directory-card-action" href="{{ route('activities.show', $activity) }}" aria-label="View {{ $activity->title }}">View activity <span aria-hidden="true">→</span></a></div>
                </div>
            </article>
        @empty
            <article class="discovery-card discovery-empty"><h2>{{ !empty($filters['q']) || !empty($filters['category']) ? 'No activities match these filters.' : 'New activities are coming soon.' }}</h2>@if(!empty($filters['q']) || !empty($filters['category']))
                <p>Try another activity name or choose a different category.</p>
                <a class="button secondary empty-reset" href="{{ route('activities.index') }}">Clear filters <span aria-hidden="true">→</span></a>
                @endif</article>
        @endforelse
    </div>
    {{ $activities->links() }}
    <section class="redesign-parent-guide" id="for-parents" aria-labelledby="parents-guide-title">
        <div><p class="redesign-kicker">For parents</p><h2 id="parents-guide-title">A little trial. A big discovery.</h2></div>
        <ol><li><strong>Find their thing</strong><span>Explore activities that suit your child.</span></li><li><strong>Register interest</strong><span>Select your child and a trial session.</span></li><li><strong>Give it a go</strong><span>Check My List for confirmation and payment updates.</span></li></ol>
    </section>
</div>
@endsection

@extends('layouts.app')
@section('title', $title.' · GoTry')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/discovery.css') }}">
@endpush
@section('activity-masthead-navigation', 'enabled')
@section('content')
<div class="discovery-ui activity-page">
    @php
        $openSessions = array_filter($sessions, fn ($session) => $session['open'] || $session['can_waitlist']);
        $canRegister = $sessions === [] ? $availability['open'] : collect($openSessions)->contains('open', true);
        $canWaitlist = collect($openSessions)->contains('can_waitlist', true);
        $defaultPhoto = match (true) {
            $category === 'Arts & Crafts' => 'art-trial.webp',
            $category === 'Music' => 'music-trial.webp',
            $category === 'Sports & Fitness' && preg_match('/\bswim(?:ming)?\b/i', $title) => 'swimming-trial.webp',
            $category === 'Sports & Fitness' && preg_match('/\b(?:soccer|football)\b/i', $title) => 'soccer-trial.webp',
            default => null,
        };
        $branding = \Illuminate\Support\Facades\Storage::disk('local');
        $logo = $hasDraftLogo || $branding->exists("activity-branding/{$activityId}/logo");
        $background = $hasDraftBackground || $branding->exists("activity-branding/{$activityId}/background");
    @endphp
    @include('layouts.masthead', [
        'mastheadTitle' => $details['business_name'] ?? $title,
        'mastheadSubtitle' => $category,
        'mastheadLogo' => $logo ? route('activities.branding', [$activityId, 'logo']) : asset('images/gotry-activity-logo.webp'),
        'mastheadStatus' => $canRegister ? 'Interest open' : ($canWaitlist ? 'Waitlist open' : 'Trial closed'),
        'mastheadState' => $canRegister ? 'open' : ($canWaitlist ? 'waiting' : 'closed'),
    ])
    <section @class(['activity-hero', 'activity-hero-photo' => $defaultPhoto && ! $background, 'activity-hero-branded' => $background])>
        <div class="activity-hero-copy">
            <p class="preview-provider">{{ $details['business_name'] ?? '' }}</p>
            <p class="activity-category">Try before you enrol</p>
            <h1>{{ $title }}</h1>
            <p class="activity-description preserve-lines">{{ $details['description'] }}</p>
        </div>
        @if($background)
            <img src="{{ route('activities.branding', [$activityId, 'background']) }}" alt="" fetchpriority="high">
        @elseif($defaultPhoto)
            <img src="{{ asset('images/'.$defaultPhoto) }}" alt="" fetchpriority="high">
        @endif
    </section>
    <div class="redesign-activity-layout"><div class="redesign-activity-main">
    <section class="panel activity-overview" aria-label="Programme overview">

    <dl class="activity-facts">
        <div><dt>Ages</dt><dd>{{ $details['min_age'] }}–{{ $details['max_age'] }} years</dd></div>
        <div><dt>Venue</dt><dd>{{ $details['venue'] }}</dd></div>
        <div><dt>Usual lessons</dt><dd>{{ $details['regular_format'] === 'individual' ? 'Individual lessons' : (!empty($details['class_times']) ? 'Multiple class times' : $details['regular_day']) }}</dd></div>
        <div><dt>Programme</dt><dd>{{ $details['regular_format'] === 'group' ? $details['lessons_per_term'].' lessons per term' : 'Ask about availability' }}</dd></div>
    </dl>
    </section>
    <div class="discovery-detail">
    <section class="panel discovery-trial">
        <p class="eyebrow">Free introductory trial</p>
        <h2>{{ $details['trial_type'] === 'group' ? 'Trial class' : 'Individual trial' }}</h2>
        @if($details['trial_type'] === 'group')
            <dl class="activity-trial-facts">
                @if($sessions === [])
                    <div><dt>Trial date</dt><dd><time datetime="{{ $details['trial_date'] }}">{{ \Illuminate\Support\Carbon::parse($details['trial_date'])->format('D, j M Y') }}</time></dd></div>
                    <div><dt>Start time</dt><dd>{{ $details['trial_time'] }} · Sydney</dd></div>
                @endif
                <div><dt>Group size{{ $sessions !== [] ? ' per session' : '' }}</dt><dd>{{ $details['trial_min'] }}–{{ $availability['capacity'] }} children</dd></div>
            </dl>
        @else
            <p class="preserve-lines">Ask provider about availability: {{ $details['trial_availability'] }}</p>
        @endif
        <p><strong>{{ $details['trial_duration'] }} minutes</strong> · One introductory trial per child</p>
        @if($sessions !== [])
            <p>Each session needs at least {{ $details['trial_min'] }} participants.</p>
            <ul class="discovery-sessions">
            @foreach($sessions as $session)
                <li><strong>{{ $session['start'] }} · Sydney</strong>
                    <span @class(['discovery-badge', 'discovery-badge-open' => $session['open'], 'discovery-badge-wait' => $session['can_waitlist']])>
                        {{ $session['open'] ? $session['remaining'].' places remaining' : ($session['can_waitlist'] ? 'Waitlist open' : 'Closed') }}
                    </span>
                    @if(!$session['open'])<small>{{ $session['reason'] }}</small>@endif
                </li>
            @endforeach
            </ul>
        @elseif($availability['capacity'] !== null)
            <p>{{ $availability['count'] }} registered · {{ $availability['remaining'] }} places remaining (maximum {{ $availability['capacity'] }})</p>
            <p>Minimum {{ $details['trial_min'] }} participants needed. {{ $availability['minimum_reached'] ? 'Minimum interest reached; this is not yet a confirmed booking.' : 'The trial will only proceed when the required minimum is reached and confirmed.' }}</p>
        @else<p>Individual trial: register an enquiry and the provider will arrange availability. There is no shared group-seat limit.</p>@endif
    </section>
    <section class="panel discovery-programme">
        <h2>Programme options @if(count($prices) && $details['regular_format'] === 'group')<small>({{ $details['lessons_per_term'] }} lessons)</small>@endif</h2>
        @if(!empty($details['bring']))<p><strong>What to bring</strong><br>{{ $details['bring'] }}</p>@endif
        @if($details['regular_format'] === 'individual')<p class="preserve-lines">{{ $details['usual_availability'] }}</p>
        @elseif(!empty($details['class_times']))<p class="preserve-lines">{{ $details['class_times'] }}</p>
        @else<p>{{ $details['regular_day'] }} · {{ $details['regular_time'] }}</p>@endif
        @if(count($prices))
            <div class="activity-prices activity-price-options">
                @foreach($prices as $price)
                    <div class="activity-price">
                        <div class="activity-price-identity">
                        <h3>{{ $price['label'] }}</h3>
                        @if($price['label'] === 'Standard group' && isset($details['regular_standard'], $details['regular_max']))
                            <small>{{ $details['regular_standard'] }}–{{ $details['regular_max'] }} children</small>
                        @elseif($price['label'] === 'Small group' && isset($details['regular_min'], $details['regular_standard']) && $details['regular_min'] < $details['regular_standard'])
                            <small>{{ $details['regular_min'] }}–{{ $details['regular_standard'] - 1 }} children</small>
                        @endif
                        </div>
                        <p class="activity-price-amount"><strong>${{ number_format($price['total'] / 100, 2) }}</strong><span class="activity-price-period">{{ $price['discount'] > 0 ? strtolower($price['period']) : ($details['regular_format'] === 'group' ? 'per term' : 'per lesson') }}</span></p>
                        @if($price['discount'] > 0)
                            <small class="activity-price-savings">Regular price ${{ number_format($price['regular'] / 100, 2) }} · Save ${{ number_format($price['discount'] / 100, 2) }}</small>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </section>
    </div>
    <section class="trial-deadline-card" aria-labelledby="trial-deadline-title">
        <div class="trial-deadline-heading">
            <span class="trial-deadline-icon" aria-hidden="true">@include('layouts.navigation-icon', ['icon' => 'history'])</span>
            <div><h2 id="trial-deadline-title">Registration closes</h2>
                <time datetime="{{ $details['deadline'] }}">{{ \Illuminate\Support\Carbon::parse($details['deadline'])->format('D, j M Y') }} <span>· Sydney time</span></time>
            </div>
        </div>
        @if($canRegister || $canWaitlist)
            <div class="activity-countdown" data-trial-deadline="{{ \Carbon\CarbonImmutable::parse($details['deadline'], 'Australia/Sydney')->addDay()->startOfDay()->toIso8601String() }}" role="group" aria-label="Time left until the interest deadline" hidden>
                <p class="trial-countdown-label">Time left to register</p>
                <div class="trial-countdown-units">
                    <span><strong data-days></strong><span>Days</span></span>
                    <span><strong data-hours></strong><span>Hours</span></span>
                    <span><strong data-minutes></strong><span>Minutes</span></span>
                </div>
            </div>
        @endif
        @if($details['trial_type'] === 'group')
            <p class="trial-deadline-note"><span aria-hidden="true"></span>At least {{ $details['trial_min'] }} participants per session are needed for the trial to go ahead.</p>
        @else
            <p class="trial-deadline-note">Send your enquiry before the deadline to arrange your individual trial.</p>
        @endif
    </section>
    @if($canRegister || $canWaitlist)
        <section class="trial-journey" aria-labelledby="trial-journey-title">
            <div class="trial-journey-heading"><h2 id="trial-journey-title">Your trial journey</h2><span>Three simple steps</span></div>
            <ol class="trial-journey-steps">
                <li><span class="trial-step-number" aria-hidden="true">01</span><div><h3>{{ $canRegister ? 'Register interest' : 'Join the waitlist' }}</h3><p>Select your child and submit for free.</p></div></li>
                <li><span class="trial-step-number" aria-hidden="true">02</span><div><h3>{{ $details['trial_type'] === 'individual' ? 'Arrange a time' : 'Watch for updates' }}</h3><p>{{ $details['trial_type'] === 'individual' ? 'Find a trial time with the provider.' : 'Follow confirmation and payment updates in My List.' }}</p></div></li>
                <li><span class="trial-step-number" aria-hidden="true">03</span><div><h3>Give it a go</h3><p>Attend your trial once confirmed.</p></div></li>
            </ol>
        </section>
    @endif
    </div><aside class="redesign-registration" aria-label="Trial registration">
    <section class="panel discovery-trial activity-registration" id="trial">
        <h2>{{ $canRegister ? 'Register interest' : ($canWaitlist ? 'Join the waitlist' : 'Trial availability') }}</h2>
        @if($mine->isNotEmpty())<p>Your registrations: @foreach($mine as $interest){{ $interest->child_name }} ({{ $interest->status }})@unless($loop->last), @endunless @endforeach. <a href="{{ route('parent.dashboard') }}">Manage in My List</a>.</p>@endif
        @if($errors->any())<div class="error" role="alert">{{ $errors->first() }}</div>@endif
        @if(!$canRegister && !$canWaitlist)
            <p class="notice">{{ $sessions !== [] ? 'No trial sessions are accepting interest.' : $availability['reason'] }}</p>
        @elseif(auth()->user()?->role === 'parent')
            @if($children->isEmpty())
                <p class="notice">Add a child to your account first, then return here to register.</p>
                <a class="button" href="{{ route('parent.children', ['activity' => $activityId]) }}">Add a child →</a>
            @else
            <form id="trial-registration-form" method="post" data-trial-form action="{{ route('parent.interest', $activityId) }}">@csrf
                <input type="hidden" name="return_to_trial" value="1">
                <input type="hidden" name="expected_activity_version" value="{{ $activityVersion }}">
                @if($sessions !== [])
                    <label for="trial_session">Trial session (Sydney time)</label>
                    <select id="trial_session" name="trial_session" required>
                        <option value="">Choose a session</option>
                        @foreach($openSessions as $number => $session)
                            <option value="{{ $number }}" data-intent="{{ $session['open'] ? 'register' : 'waitlist' }}" @selected((string) old('trial_session') === (string) $number)>{{ $session['start'] }}{{ $session['can_waitlist'] ? ' · Waitlist' : '' }}</option>
                        @endforeach
                    </select>
                @endif
                <p class="notice" data-child-registration-status hidden></p>
                <label for="child_id">Which child is this activity for?</label>
                <select id="child_id" name="child_id" required>
                    <option value="">Select a child</option>
                    @foreach($children as $child)
                        @php
$entry = $mine->first(fn ($entry) => $entry->child_id === $child->id && $entry->status !== 'withdrawn');
@endphp
                        <option data-registration-status="{{ $entry?->status }}" value="{{ $child->id }}" @selected((string) old('child_id', request()->query('child', $children->count() === 1 ? $children->first()->id : null)) === (string) $child->id)>{{ $child->fullName() }} · Age {{ $child->age }}</option>
                    @endforeach
                </select>
                <p><a href="{{ route('parent.children', ['activity' => $activityId]) }}">Add a child to your account</a></p>
                <p class="text-small">Choose your child and trial session, then tick the agreement below to register.</p>
                <label class="check-row"><input type="checkbox" name="interest_terms" value="1" required> I have reviewed the activity details. I understand this is free interest registration, not a confirmed booking or payment.</label>
                @if($canRegister)
                    <button type="submit" data-intent="register">Register interest →</button>
                @endif
                @if($canWaitlist)
                    <button type="submit" data-intent="waitlist" name="waitlist" value="1">Join waitlist →</button>
                @endif
            </form>
            @endif
        @elseif(auth()->guest())<a class="button" href="{{ route('login', ['activity' => $activityId]) }}">Sign in as a parent to continue</a>
        @else<p>Parent accounts can register a child's interest. Your account is {{ auth()->user()->role }}.</p>@endif
    </section>
    </aside></div>
    <a class="activity-back" href="{{ route('activities.index') }}">← Explore activities</a>
</div>
<script type="module" src="{{ asset('js/trial-selection.mjs') }}"></script>
@endsection

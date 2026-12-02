@extends('layouts.app')
@section('title', 'My List · GoTry')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/parent.css') }}">
@endpush
@section('content')
<div class="parent-ui parent-dashboard">
<div class="portal-workspace">
<nav class="portal-navigation" aria-label="My List sections">
    <a href="#all-registrations">@include('layouts.navigation-icon', ['icon' => 'list'])<span>All registrations</span></a>
    <a href="#registered-interest"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M8 6h12M8 12h12M8 18h12M4 6h.01M4 12h.01M4 18h.01"/></svg><span>Registered Interest</span></a>
    <a href="#ready-for-payment"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="M3 10h18M7 15h3"/></svg><span>Ready for Payment</span></a>
    <a href="#confirmed"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/></svg><span>Confirmed</span></a>
    <a href="#waitlist">@include('layouts.navigation-icon', ['icon' => 'user'])<span>Waitlist</span></a>
    <a href="#past-registrations"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3 12a9 9 0 1 0 3-6M3 3v6h6M12 7v5l3 2"/></svg><span>Past registrations</span></a>
</nav>
<div class="portal-list-content">
<section class="parent-banner portal-banner">
    <div>
        <h1>My List</h1>

    </div>
    <div class="portal-actions">
        <a class="button secondary" href="{{ route('parent.children') }}">＋ Add child</a>
    </div>
</section>
@if($upcoming)
<section class="portal-upcoming" aria-labelledby="upcoming-heading">
    @php
$upcomingPhoto = match (true) {
        $upcoming['interest']->activity->category === 'Music' => 'music-trial.webp',
        $upcoming['interest']->activity->category === 'Arts & Crafts' => 'art-trial.webp',
        (bool) preg_match('/\bswim(?:ming)?\b/i', $upcoming['interest']->activity->title) => 'swimming-trial.webp',
        (bool) preg_match('/\b(?:soccer|football)\b/i', $upcoming['interest']->activity->title) => 'soccer-trial.webp',
        default => null,
    };
@endphp
    @if($upcomingPhoto)<img class="preview-upcoming-photo" src="{{ asset('images/'.$upcomingPhoto) }}" width="130" height="85" alt="">@endif
    <div class="portal-upcoming-date" aria-hidden="true">
        <strong>{{ $upcoming['startsAt']->format('d') }}</strong>
        <span>{{ $upcoming['startsAt']->format('M') }}</span>
    </div>
    <div>
        <p id="upcoming-heading">Next confirmed activity</p>
        <h2>{{ $upcoming['interest']->activity->title }}</h2>
        <p>{{ $upcoming['interest']->child_name }} · <time datetime="{{ $upcoming['startsAt']->toIso8601String() }}">{{ $upcoming['startsAt']->format('D, j M · g:i a') }}</time> (Sydney)</p>
    </div>
    <span class="status">{{ $upcoming['label'] }}</span>
</section>
@endif
@if(count($paymentsDue) > 0)
<p class="notice" role="status">
    {{ count($paymentsDue) }} {{ count($paymentsDue) === 1 ? 'trial registration is' : 'trial registrations are' }} ready for payment.
    <a href="{{ route('parent.dashboard') }}#ready-for-payment">Review payments →</a>
</p>
@endif
@if($showPaymentReminder)
<dialog class="portal-payment-dialog" data-payment-reminder aria-labelledby="payment-reminder-title" aria-describedby="payment-reminder-description">
    <h2 id="payment-reminder-title">Your trial is ready for payment</h2>
    <p id="payment-reminder-description">{{ count($paymentsDue) }} {{ count($paymentsDue) === 1 ? 'registration has' : 'registrations have' }} reached the minimum interest needed to proceed. Review the details before paying the AUD 2.00 trial fee.</p>
    <ul>
        @foreach($paymentsDue as $due)
            <li><strong>{{ $due->child_name }}</strong> · {{ $due->activity->title }}</li>
        @endforeach
    </ul>
    <div class="portal-reminder-actions">
        <a class="button" href="{{ route('parent.dashboard') }}#ready-for-payment">Review payments</a>
        <form method="dialog"><button class="secondary" type="submit" autofocus>Later</button></form>
    </div>
</dialog>
<script type="module" src="{{ asset('js/payment-reminder.js') }}"></script>
@endif
<form method="get" action="{{ route('parent.dashboard') }}" class="portal-child-filter">
    @if($activityFilter)
        <input type="hidden" name="activity" value="{{ $activityFilter }}">
    @endif
    <label for="filter-child">Child</label>
    <select id="filter-child" name="child">
        <option value="">All children</option>
        @foreach($children as $child)
            <option value="{{ $child->id }}" @selected((string) $childFilter === (string) $child->id)>{{ $child->fullName() }}</option>
        @endforeach
    </select>
    <button class="secondary" type="submit">Apply</button>
</form>


@if($activityFilter)
    <p><a href="{{ route('parent.dashboard') }}">← All registrations</a></p>
    @if($interests->isEmpty())<p>No registrations for this activity</p>@endif
@endif
@if(session('status'))<p class="notice" role="status">{{ session('status') }}</p>@endif
@if($errors->any())<div class="error" role="alert">{{ $errors->first() }}</div>@endif
@php
    $groups = $interests->getCollection()->groupBy(function ($interest) use ($payments) {
        $activity = $interest->activity;
        $status = $activity->status === 'pending_registrations'
            ? \App\Services\TrialSchedule::status($activity, $interest->trial_session)
            : $activity->status;
        if ($interest->status === 'withdrawn' || str_starts_with($status, 'cancelled_')) return 'Past registrations';
        if ($payments->get($interest->id)?->paid_at) return 'Confirmed';
        if (in_array($interest->status, ['waitlisted', 'offered'], true)) return 'Waitlist';
        return $interest->status === 'interested' && $status === 'proceeding_pending_payments'
            ? 'Ready for Payment' : 'Registered Interest';
    });
@endphp
@foreach(['Registered Interest', 'Ready for Payment', 'Confirmed', 'Waitlist', 'Past registrations'] as $group)
<section class="portal-group" id="{{ \Illuminate\Support\Str::slug($group) }}" data-stage="{{ \Illuminate\Support\Str::slug($group) }}" data-entry-count="{{ $groups->get($group, collect())->count() }}">
<div class="portal-group-heading"><h2>{{ $group }}</h2><span>{{ $groups->get($group, collect())->count() }} on this page</span></div>
<div class="grid portal-registration-grid">
@forelse($groups->get($group, []) as $interest)
    @php
        $activity = $interest->activity;
        $sessionStart = \App\Services\TrialSchedule::sessions($activity)[$interest->trial_session] ?? null;
        $sessionStatus = $activity->status === 'pending_registrations'
            ? \App\Services\TrialSchedule::status($activity, $interest->trial_session)
            : $activity->status;
        $destinations = $openSessions[$activity->id] ?? [];
        unset($destinations[$interest->trial_session]);
        $slot = $availability[$activity->id][$interest->trial_session ?? 0];
        $cancelled = $interest->status !== 'withdrawn' && in_array($sessionStatus, ['cancelled_by_admin', 'cancelled_low_numbers'], true);
        $liveOffer = $interest->status === 'offered' && $interest->offer_expires_at->isFuture();
        $canAccept = $liveOffer && $slot['accepting_offers'];
    @endphp
    <article @class(['parent-card', 'parent-card-offer' => $canAccept])>
        @php
$registrationPhoto = match (true) {
            $activity->category === 'Music' => 'music-trial.webp',
            $activity->category === 'Arts & Crafts' => 'art-trial.webp',
            preg_match('/\bswim(?:ming)?\b/i', $activity->title) => 'swimming-trial.webp',
            preg_match('/\b(?:soccer|football)\b/i', $activity->title) => 'soccer-trial.webp',
            default => null,
        };
@endphp
        @if($registrationPhoto)<img class="redesign-registration-photo" src="{{ asset('images/'.$registrationPhoto) }}" alt="" width="160" height="120" loading="lazy">@endif
        <p class="portal-activity-category">{{ $activity->category }}</p>
        <span class="status {{ ($cancelled || ($interest->status === 'offered' && ! $canAccept)) ? 'parent-status-inactive' : 'parent-status-'.$interest->status }}">{{ $cancelled ? 'Trial cancelled' : match($interest->status) {
            'interested' => 'Interest registered', 'waitlisted' => 'On waitlist',
            'offered' => $canAccept ? 'Seat offered' : ($liveOffer ? 'Offer unavailable' : 'Offer expired'),
            'withdrawn' => match ($interest->latestEvent?->action) {
                'offer_expired' => 'Offer expired',
                'waitlist_left' => $interest->latestEvent->from_status === 'offered' ? 'Offer declined' : 'Left waitlist',
                default => 'Withdrawn',
            },
            default => 'Withdrawn',
        } }}</span>
        <h3>@if($activity->status === 'pending_registrations')<a href="{{ route('activities.show', $activity) }}">{{ $activity->title }}</a>@else{{ $activity->title }}@endif</h3>
        <div class="portal-child"><span class="portal-child-avatar" aria-hidden="true">{{ mb_substr($interest->child_name, 0, 1) }}</span><div><strong>{{ $interest->child_name }}</strong><span>Age {{ $interest->child_age }}</span></div></div>
        @if($sessionStatus === 'pending_registrations' && !$activity->provider?->is_active)
            <p class="notice">The provider is currently unavailable. New registrations and seat-offer acceptance are paused.</p>
        @endif

        @if($sessionStart)
            <p>{{ $sessionStart }} (Sydney) · {{ \App\Models\Activity::STATUSES[$sessionStatus] }}</p>
        @elseif(($activity->details['trial_type'] ?? '')==='group')<p>{{ $activity->details['trial_date'] }} · {{ $activity->details['trial_time'] }} (Sydney) · {{ $activity->statusLabel() }}</p>@else<p>{{ $activity->statusLabel() }}</p>@endif
        @php
$payment = $payments->get($interest->id);
@endphp
        @if($interest->status !== 'withdrawn' && ! $cancelled)
            <ol class="portal-progress" aria-label="Registration progress">
                <li class="is-complete">Interest registered</li>
                <li @class(['is-complete' => (bool) $payment?->paid_at || $sessionStatus === 'proceeding_pending_payments'])>Payment requested</li>
                <li @class(['is-complete' => (bool) $payment?->paid_at])>Booking confirmed</li>
            </ol>
            @if($interest->status === 'interested' && $sessionStatus === 'pending_registrations' && ($activity->details['trial_type'] ?? '') === 'group')
                <p class="portal-minimum">{{ max(0, (int) ($activity->details['trial_min'] ?? 0) - $slot['count']) }} more needed to unlock the trial</p>
            @endif
        @endif
        @if($payment?->paid_at)
            <p class="notice">Paid · AUD 2.00 · PayPal Sandbox</p>
        @elseif($interest->status === 'interested' && $sessionStatus === 'proceeding_pending_payments' && $activity->provider?->is_active && config('paypal.client_id') && config('paypal.client_secret'))
            @if($payment && session('payment_approval') === $payment->attempt)
                <form method="post" action="{{ route('parent.payment.capture', $interest) }}">@csrf
                    <input type="hidden" name="attempt" value="{{ $payment->attempt }}">
                    <button type="submit">Confirm AUD 2.00 Sandbox payment</button>
                </form>
            @else
                <form method="post" action="{{ route('parent.payment.start', $interest) }}">@csrf
                    <button type="submit">Pay AUD 2.00 with PayPal Sandbox</button>
                </form>
            @endif
        @endif
        @if($interest->status === 'interested')
            <details class="parent-manage" @if($errors->any()) open @endif>
            <summary>Remove from My List</summary>
            <form method="post" action="{{ route('parent.withdraw', $interest) }}">@csrf
                <input type="hidden" name="return_to_dashboard" value="1">
                <input type="hidden" name="expected_version" value="{{ $interest->version }}">
                <label class="check-row"><input type="checkbox" name="withdraw_confirm" value="1" required> I want to withdraw this registration.</label>
                @if($payment?->paid_at)<p>The Sandbox payment stays in your history.</p>@endif
                <button class="secondary" type="submit">Confirm removal</button>
            </form>
            </details>
            @if(! $payment?->paid_at && $sessionStart && $destinations !== [] && \App\Services\TrialSchedule::startsAt($sessionStart)->isFuture())
            <details class="parent-manage">
            <summary>Move to another session</summary>
            <form method="post" action="{{ route('parent.transfer', $interest) }}">@csrf
                <input type="hidden" name="return_to_dashboard" value="1">
                <input type="hidden" name="expected_version" value="{{ $interest->version }}">
                <input type="hidden" name="expected_activity_version" value="{{ $activity->version }}">
                <label for="transfer-{{ $interest->id }}">Move to another trial session (Sydney time)</label>
                <select id="transfer-{{ $interest->id }}" name="trial_session" required>
                    <option value="">Choose a session</option>
                    @foreach($destinations as $number => $start)
                    <option value="{{ $number }}">{{ $start }}</option>
                    @endforeach
                </select>
                <label class="check-row"><input type="checkbox" name="transfer_confirm" value="1" required> Move this interest and release the original seat.</label>
                <button type="submit">Move interest</button>
            </form>
            </details>
            @endif
        @elseif(in_array($interest->status, ['waitlisted', 'offered'], true))
            <form method="post" action="{{ route('parent.waitlist', $interest) }}">@csrf
                <input type="hidden" name="return_to_dashboard" value="1">
                <input type="hidden" name="expected_version" value="{{ $interest->version }}">
                <input type="hidden" name="expected_activity_version" value="{{ $activity->version }}">
                @if($canAccept)
                    <p class="parent-deadline">Accept by <strong>{{ $interest->offer_expires_at->copy()->setTimezone('Australia/Sydney')->format('Y-m-d H:i T') }}</strong></p>
                    <button type="submit" name="decision" value="accept">Accept seat offer</button>
                @endif
                <button class="secondary" type="submit" name="decision" value="leave">{{ $canAccept ? 'Decline offer' : ($interest->status === 'offered' ? 'Close entry' : 'Leave waitlist') }}</button>
            </form>
        @elseif($slot['open'])
            <form method="post" action="{{ route('parent.restore', $interest) }}">@csrf
                <input type="hidden" name="return_to_dashboard" value="1">
                <input type="hidden" name="expected_version" value="{{ $interest->version }}">
                <input type="hidden" name="expected_activity_version" value="{{ $activity->version }}">
                <label class="check-row"><input type="checkbox" name="interest_terms" value="1" required> I have reviewed the current activity details and want to restore this interest.</label>
                <button type="submit">Restore interest</button>
            </form>
        @else<p>{{ $slot['reason'] }}</p>@endif
    </article>
@empty
    <article class="parent-empty">
        <p>{{ match($group) {
            'Ready for Payment' => 'Trials ready for payment will appear here once the minimum interest is reached.',
            'Confirmed' => 'Your paid trial registrations will appear here.',
            default => 'No entries in this category',
        } }}</p>
    </article>
@endforelse
</div>
</section>
@endforeach
{{ $interests->links() }}
</div>
</div>
</div>
<script type="module" src="{{ asset('js/parent-tabs.js') }}"></script>
@endsection

@php
    $staffPhoto = match (true) {
        $activity->category === 'Music' => 'music-trial.webp',
        $activity->category === 'Arts & Crafts' => 'art-trial.webp',
        (bool) preg_match('/\bswim(?:ming)?\b/i', $activity->title) => 'swimming-trial.webp',
        (bool) preg_match('/\b(?:soccer|football)\b/i', $activity->title) => 'soccer-trial.webp',
        default => null,
    };
@endphp
@if($staffPhoto)
    <img class="staff-activity-thumbnail" src="{{ asset('images/'.$staffPhoto) }}" alt="" width="120" height="95" loading="lazy">
@else
    <span class="staff-activity-placeholder" aria-hidden="true">@include('layouts.navigation-icon', ['icon' => 'calendar'])</span>
@endif

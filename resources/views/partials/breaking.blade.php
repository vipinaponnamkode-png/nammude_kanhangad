@php
    $count = $activeBannersCount ?? 0;
@endphp

<style>
    .blink {
        animation: blink 1s linear infinite;
    }
    @keyframes blink {
        0% { opacity: 1; }
        50% { opacity: 0; }
        100% { opacity: 1; }
    }
    .breaking-marquee {
        max-width: 100%;
        overflow: hidden;
    }
</style>

<div class="breaking-news">
    @if($count > 0 && !empty($latestBanner))
        <span class="badge bg-danger me-2 blink">🔴 Breaking</span>

        <div class="breaking-marquee d-inline-block">
            <marquee behavior="scroll" direction="left" scrollamount="5">
                <strong>{{ $latestBanner->title }}</strong>
            </marquee>
        </div>
    @else
        <span class="badge bg-secondary me-2">No Active Alerts</span>
        <span class="text-muted">No emergency alerts at the moment.</span>
    @endif
</div>

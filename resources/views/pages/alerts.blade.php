
@extends('layouts.app')

@section('title', 'Emergency Alerts')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/alert.css') }}">
@endsection

@section('content')


<section class="emergency-hero">
    <div class="container py-5 text-center">

        <!-- Badge -->
        <span class="emergency-badge badge bg-warning text-dark mb-3 px-4 py-2 rounded-pill fw-semibold">
            Public Safety Notice
        </span>

        <!-- Header -->
        <h1 class="emergency-title fw-bold mb-3">
            🚨 Emergency Alerts
        </h1>

        <!-- Description -->
        <p class="emergency-description mb-4">
            Contact the Astra team to publish verified public alerts and emergency notifications.
        </p>

        <!-- Action Buttons -->
        <div class="emergency-actions d-flex flex-wrap justify-content-center gap-3">

            <!-- Call Button -->
            <a href="tel:{{ config('services.astra.phone', '+911234567890') }}"
               class="btn btn-danger btn-lg px-5 fw-semibold emergency-btn">
                <i class="fas fa-phone-alt me-2"></i>
                Call Astra
            </a>

            <!-- Email Button -->
            <a href="mailto:{{ config('services.astra.email', 'astras@example.com') }}?subject={{ urlencode('Request to publish public alert') }}"
               class="btn btn-outline-danger btn-lg px-5 fw-semibold emergency-btn">
                <i class="fas fa-envelope me-2"></i>
                Email Astra
            </a>

        </div>

    </div>
</section>


    <!-- =========================
        ALERT CONTENT
    ========================== -->
    <div class="container my-5">
        <div class="row g-4">

            <!-- ALERT LIST -->
            <div class="col-lg-8">
                <h2 class="fw-bold mb-4">
                    📢 Alerts 
                </h2>

                @if(isset($banners) && $banners->isNotEmpty())
                    <div class="row g-4">
                        @foreach($banners as $banner)
                            <div class="col-md-6">
                                <div class="card alert-card h-100 shadow-sm">

                                    @if($banner->image)
                                        <a href="{{ $banner->link ?? '#' }}"
                                           @if($banner->link) target="_blank" rel="noopener" @endif>
                                            <img src="{{ asset('storage/' . $banner->image) }}"
                                                 class="alert-img"
                                                 alt="{{ $banner->title }}">
                                        </a>
                                    @endif

                                    <div class="card-body d-flex flex-column">
                                        <h5 class="card-title fw-bold">
                                            {{ $banner->title }}
                                        </h5>

                                        <p class="text-muted small flex-grow-1">
                                            {{ Str::limit($banner->description ?? 'Important public alert.', 90) }}
                                        </p>

                                        @if($banner->link)
                                            <a href="{{ $banner->link }}"
                                               class="btn btn-sm btn-danger mt-auto"
                                               target="_blank" rel="noopener">
                                                View Details →
                                            </a>
                                        @endif
                                    </div>

                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="alert alert-info text-center py-5">
                        <h5 class="fw-bold mb-2">No Active Alerts</h5>
                        <p class="mb-0">There are currently no emergency notifications.</p>
                    </div>
                @endif
            </div>

            <!-- SIDEBAR -->
            <aside class="col-lg-4">
                <div class="card shadow-sm p-4 sticky-top contact-card">
                    <h4 class="fw-bold mb-2">📞 Contact Astra Team</h4>

                    <p class="text-muted mb-4">
                        Report emergencies or request public alert publishing.
                    </p>

                    <a href="tel:{{ config('services.astra.phone', '+911234567890') }}"
                       class="btn btn-danger w-100 mb-3">
                        <i class="fas fa-phone me-2"></i> Call Astra Team
                    </a>

                    <a href="mailto:{{ config('services.astra.email', 'astras@example.com') }}"
                       class="btn btn-outline-danger w-100">
                        <i class="fas fa-envelope me-2"></i> Email Astra Team
                    </a>
                </div>
            </aside>

        </div>
    </div>


@endsection
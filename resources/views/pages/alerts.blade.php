<x-app-layout>

    <!-- =========================
        SECTION 1: GUEST ALERT
    ========================== -->
    <div class="bg-light border-bottom py-5">
        <div class="container">

            <!-- Big H1 Emergency Heading -->
            <h1 class="fw-bold text-danger display-3 mb-3">
                🚨 Emergency Alerts
            </h1>

            <!-- Contact text + buttons in same row -->
            <div class="d-flex flex-wrap align-items-center gap-3">
                <p class="text-muted mb-0">
                    Contact Astra to publish public alert messages here.
                </p>

                <a href="tel:{{ config('services.astra.phone', '+911234567890') }}"
                   class="btn btn-primary">
                    <i class="fas fa-phone me-2"></i> Call
                </a>

                <a href="mailto:{{ config('services.astra.email', 'astras@example.com') }}?subject={{ urlencode('Request to publish public alert') }}"
                   class="btn btn-primary">
                    <i class="fas fa-envelope me-2"></i> Email
                </a>
            </div>

        </div>
    </div>


    <!-- =========================
        SECTION 2: ADMIN ALERTS
    ========================== -->
    <div class="container my-5">

        <div class="row">
            <!-- Admin Alerts -->
            <div class="col-12 col-md-8">
                <h2 class="fw-bold mb-3">
                    📢 Alerts from Admin
                </h2>

                @if(isset($banners) && $banners->isNotEmpty())
                    <div class="row g-3">
                        @foreach($banners as $banner)
                            <div class="col-12 col-md-6">
                                <div class="card shadow-sm">
                                    @if($banner->image)
                                        <a href="{{ $banner->link ?? '#' }}"
                                           @if($banner->link) target="_blank" rel="noopener" @endif>
                                            <img src="{{ asset('storage/' . $banner->image) }}"
                                                 class="img-fluid rounded-top"
                                                 alt="{{ $banner->title }}">
                                        </a>
                                    @endif

                                    <div class="card-body">
                                        <h5 class="card-title mb-1">
                                            {{ $banner->title }}
                                        </h5>

                                        @if($banner->link)
                                            <a href="{{ $banner->link }}"
                                               class="btn btn-sm btn-outline-primary"
                                               target="_blank" rel="noopener">
                                                Open link
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="card border-info p-4 text-center">
                        <h5>No public alerts</h5>
                        <p class="mb-0">No alerts have been published yet.</p>
                    </div>
                @endif
            </div>

            <!-- Sidebar -->
            <aside class="col-12 col-md-4">
                <div class="card p-3 sticky-top" style="top: 90px;">
                    <h5 class="mb-2">Contact Astra Team</h5>
                    <p class="text-muted mb-3">
                        Report emergencies or request alert publishing.
                    </p>

                    <a href="tel:{{ config('services.astra.phone', '+911234567890') }}"
                       class="btn btn-primary w-100 mb-2">
                        <i class="fas fa-phone me-2"></i> Call Astra Team
                    </a>

                    <a href="mailto:{{ config('services.astra.email', 'astras@example.com') }}"
                       class="btn btn-outline-primary w-100">
                        <i class="fas fa-envelope me-2"></i> Email Astra Team
                    </a>
                </div>
            </aside>
        </div>
    </div>

</x-app-layout>

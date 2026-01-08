<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Newsers - Free HTML Magazine Template</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Raleway:wght@100;600;800&display=swap"
        rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">


    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
</head>

<body>

    <!-- Spinner Start -->
    <!-- <div id="spinner"
        class="show w-100 vh-100 bg-white position-fixed translate-middle top-50 start-50  d-flex align-items-center justify-content-center">
        <div class="spinner-grow text-primary" role="status"></div>
    </div> -->
    <!-- Spinner End -->


    <!-- Navbar start -->
    <div class="container-fluid sticky-top px-0">

        <!-- TOP BAR -->
        <div class="container-fluid topbar bg-dark d-none d-lg-block">
            <div class="container px-0">
                <div class="topbar-top d-flex justify-content-between flex-lg-wrap">
                    <div class="top-info flex-grow-0 d-flex align-items-center">
                        <span class="rounded-circle btn-sm-square bg-primary me-2">
                            <i class="fas fa-bullhorn text-white"></i>
                        </span>
                        <p class="mb-0 text-white fs-6 fw-normal"></p>കാഞ്ഞങ്ങാട് വാർത്തകൾ....</p>
                    </div>
                    @include('partials.breaking')

                    <div class="top-link">
                        <i class="fas fa-calendar-alt text-white me-2">
                            <span class="text-body">{{ date('l, M d, Y') }}</span>
                        </i>

                    </div>
                </div>
            </div>
        </div>

        <!-- MAIN NAVBAR -->
        <div class="container-fluid bg-light">
            <div class="container px-0">
                <nav class="navbar navbar-light navbar-expand-xl">

                    <!-- LOGO / SITE NAME -->
                    <a href="{{ ('/') }}" class="navbar-brand mt-3">
                        <p class="text-primary display-6 mb-2" style="line-height: 0;">
                            Nammude Kanhangad
                        </p>
                        <small class="text-body fw-normal">
                            Information Portal
                        </small>
                    </a>

                    <!-- MOBILE TOGGLE -->
                    <button class="navbar-toggler py-2 px-3" type="button" data-bs-toggle="collapse"
                        data-bs-target="#navbarCollapse">
                        <span class="fa fa-bars text-primary"></span>
                    </button>

                    <!-- MENU -->
                    <div class="collapse navbar-collapse bg-light py-3" id="navbarCollapse">
                        <div class="navbar-nav mx-auto border-top">

                            <a href="{{ ('/') }}" class="nav-item nav-link active">
                                Home
                            </a>

                            <a href="{{ ('/news') }}" class="nav-item nav-link">
                                News
                            </a>

                            <a href="{{ ('/about') }}" class="nav-item nav-link">
                                About
                            </a>

                            <a href="{{ ('/offices') }}" class="nav-item nav-link">
                                Offices
                            </a>

                            <a href="{{('/alerts') }}" class="nav-item nav-link text-danger fw-bold d-flex align-items-center">
                                <span class="me-2 {{ (isset($activeAlertsCount) && $activeAlertsCount > 0) ? 'blink' : '' }}">🔴</span>
                                Alerts
                            </a>

                            <a href="{{ ('/contact') }}" class="nav-item nav-link">
                                Contact
                            </a>

                        </div>

                        <!-- SEARCH ICON -->
                        <div class="d-flex border-top pt-3 pt-xl-0">
                            <button
                                class="btn-search btn border border-primary btn-md-square rounded-circle bg-white my-auto"
                                data-bs-toggle="modal" data-bs-target="#searchModal">
                                <i class="fas fa-search text-primary"></i>
                            </button>
                        </div>

                    </div>
                </nav>
            </div>
        </div>
    </div>
<section class="mb-5">
    <h2 class="mb-4">Main Offices in Kanhangad</h2>

    <div class="row g-4">

        <!-- LEFT: Offices -->
        <div class="col-lg-7">

            <div class="row g-4">

                <!-- Office Card -->
                <div class="col-md-6">
                    <div class="card h-100 shadow-sm">
                        <img src="{{ asset('img\munci.jpg') }}" class="office-img" alt="">
                        <div class="card-body">
                            <h6>Kanhangad Municipality Office</h6>
                            <small class="text-muted">Municipal administration & civic services</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card h-100 shadow-sm">
                        <img src="{{ asset('img\rto.jpg') }}" class="office-img" alt="">
                        <div class="card-body">
                            <h6>Revenue Divisional Office</h6>
                            <small class="text-muted">Revenue & land records</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card h-100 shadow-sm">
                        <img src="{{ asset('img\mini.jpg') }}" class="office-img" alt="">
                        <div class="card-body">
                            <h6>Mini Civil Station</h6>
                            <small class="text-muted">Multiple government departments</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card h-100 shadow-sm">
                        <img src="{{ asset('img\subreg.jpg') }}" class="office-img" alt="">
                        <div class="card-body">
                            <h6>Sub Registrar Office, Hosdurg</h6>
                            <small class="text-muted">Property registration</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card h-100 shadow-sm">
                        <img src="{{ asset('img/offices/employment.jpg') }}" class="office-img" alt="">
                        <div class="card-body">
                            <h6>Employment Exchange</h6>
                            <small class="text-muted">Job registration & employment services</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card h-100 shadow-sm">
                        <img src="{{ asset('img\post.jpg') }}" class="office-img" alt="">
                        <div class="card-body">
                            <h6>Head Post Office, Kanhangad</h6>
                            <small class="text-muted">Postal services</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card h-100 shadow-sm">
                        <img src="{{ asset('img\rto.jpg') }}" class="office-img" alt="">
                        <div class="card-body">
                            <h6>RTO Office, Kanhangad</h6>
                            <small class="text-muted">Vehicle registration & licenses</small>
                        </div>
                    </div>
                </div>

                

            </div>
        </div>

        <!-- RIGHT: MAP -->
        <div class="col-lg-5">
            <div class="card shadow-sm h-100">
                <iframe
                    src="https://www.google.com/maps?q=Kanhangad,+Kerala&output=embed"
                    width="100%"
                    height="100%"
                    style="border:0; min-height:600px;"
                    allowfullscreen
                    loading="lazy">
                </iframe>
            </div>
        </div>

    </div>
</section>

</body>
</html>

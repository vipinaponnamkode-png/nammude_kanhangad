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
    <style>
        .attraction-img {
            height: 350px;
            /* change this value to adjust size */
            width: 50%;
            object-fit: cover;
            /* keeps image ratio, crops nicely */
        }
    </style>
</head>

<body>
    <!-- Spinner Start -->
    <div id="spinner"
        class="show w-100 vh-100 bg-white position-fixed translate-middle top-50 start-50  d-flex align-items-center justify-content-center">
        <div class="spinner-grow text-primary" role="status">

        </div>
    </div>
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
    <div class="container my-5">

        <!-- Page Header -->
        <div class="text-center mb-5">
            <h1 class="fw-bold">About Kanhangad</h1>
            <p class="text-muted">History, Culture, Festivals & Attractions</p>
        </div>

        <!-- Overview -->
        <section class="mb-5">
            <h2 class="mb-3">Overview</h2>
            <p>
                Kanhangad is a prominent town in the Kasaragod district of Kerala, located between
                Mangalore and Kannur along the Malabar Coast. It is known for its cultural diversity,
                historic landmarks, spiritual centers, and scenic beaches.
            </p>
            <img src="{{ asset('img\town3.jpg') }}" class="img-fluid rounded mt-3" alt="Kanhangad Town">
        </section>

        <!-- History -->
        <section class="mb-5">
            <h2 class="mb-3">History</h2>
            <p>
                Kanhangad has a rich historical background influenced by ancient dynasties and
                maritime trade. One of the most important historical landmarks is the Hosdurg Fort,
                built in the 18th century by Somashekara Nayaka of the Keladi Nayaka dynasty.
            </p>
            <img src="{{ asset('img\fort.jpg') }}" class="img-fluid rounded mt-3" alt="Hosdurg Fort">
        </section>

        <!-- Main Attractions -->
        <section class="mb-5">
            <h2 class="mb-4">Main Attractions</h2>

            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card h-100 shadow-sm">
                        <img src="{{ asset('img/koolom.jpg') }}" class="card-img-top attraction-img"
                            alt="Madiyan Koolom Temple">

                        <div class="card-body">
                            <h5 class="card-title">Madiyan Koolom Temple</h5>
                            <p class="card-text">
                                An ancient temple dedicated to Bhadrakali, famous for Theyyam rituals
                                and traditional wooden architecture.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card h-100 shadow-sm">
                        <img src="{{ asset('img/anandasram.jpg') }}" class="card-img-top attraction-img"
                            alt="Anandashram">

                        <div class="card-body">
                            <h5 class="card-title">Anandashram</h5>
                            <p class="card-text">
                                A peaceful spiritual center surrounded by nature, ideal for meditation
                                and relaxation.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <!-- Beaches & Nature -->
        <section class="mb-5">
            <h2 class="mb-3">Nature & Beaches</h2>
            <p>
                Kanhangad is blessed with beautiful beaches and rivers. The calm coastline and nearby
                hills make it an attractive destination for nature lovers.
            </p>
            <img src="{{ asset('img\beach.jpg') }}" class="img-fluid rounded mt-3" alt="Kanhangad Beach">
        </section>

        <!-- Festivals & Culture -->
        <section class="mb-5">
            <h2 class="mb-3">Festivals & Culture</h2>
            <ul>
                <li><strong>Theyyam:</strong> A vibrant ritual art form performed in temples.</li>
                <li><strong>Temple Festivals:</strong> Annual festivals with traditional music and rituals.</li>
                <li><strong>Uroos:</strong> Mosque festivals reflecting communal harmony.</li>
                <li><strong>Onam & Vishu:</strong> Major Kerala festivals celebrated widely.</li>
            </ul>
            <img src="{{ asset('img\theyyam.jpg') }}" class="img-fluid rounded mt-3" alt="Theyyam">
        </section>

        <!-- How to Reach -->
        <section class="mb-5">
            <h2 class="mb-3">How to Reach</h2>
            <p>
                <strong>By Rail:</strong> Kanhangad Railway Station on the Mangalore–Palakkad line.<br>
                <strong>By Road:</strong> Well connected via NH 66.<br>
                <strong>By Air:</strong> Nearest airports are Mangalore (IXE) and Kannur (CNN).
            </p>
        </section>

    </div>
    <!-- JavaScript Libraries -->
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
        <script src="lib/easing/easing.min.js"></script>
        <script src="lib/waypoints/waypoints.min.js"></script>
        <script src="lib/owlcarousel/owl.carousel.min.js"></script>

        <!-- Template Javascript -->
        <script src="js/main.js"></script>
</body>

</html>
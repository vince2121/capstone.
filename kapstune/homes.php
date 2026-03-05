<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TOOTH IMPRESSION - Fix Your Smile, Restore Your Confidence</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center" href="#home">
                <img src="logo.png" alt="TOOTH IMPRESSION" class="me-2" style="height: 50px;">
                <span class="fw-bold text-success">TOOTH IMPRESSION</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="allPagesDropdown" role="button" data-bs-toggle="dropdown">
                            ALL PAGES
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="allPagesDropdown">
                            <li><a class="dropdown-item" href="#home">Home</a></li>
                            <li><a class="dropdown-item" href="#services">Services</a></li>
                            <li><a class="dropdown-item" href="#doctors">Our Doctors</a></li>
                            <li><a class="dropdown-item" href="#testimonials">Testimonials</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#services">SERVICES</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#doctors">DOCTOR</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-success text-white ms-2 px-3" href="#booking">BOOK APPOINTMENT</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero-section" style="background-image: url('bgimage.jpg'); background-attachment: fixed; background-size: cover; background-position: center;">
        <div class="hero-overlay"></div>
        <div class="container-fluid h-100">
            <div class="row align-items-center h-100">
                <div class="col-lg-6 col-md-12 hero-text">
                    <h1 class="display-4 fw-bold text-dark mb-4">Fix Your Smile,<br>Restore Your<br>Confidence</h1>
                    <p class="lead text-dark mb-4">
                        Whether it's a leaky faucet or a major dental <br> emergency, our experienced professionals are <br>just a call away
                    </p>
                    <a href="#booking" class="btn btn-danger btn-lg px-4 mb-5 rounded-pill">BOOK AN APPOINTMENT</a>
                    
                    <!-- Stats inside Hero -->
                    <div class="row hero-stats">
                        <div class="col-6">
                            <h2 class="stat-number text-dark fw-bold">12,351+</h2>
                            <p class="text-dark small">Client satisfaction with<br>our service</p>
                        </div>
                        <div class="col-6">
                            <h2 class="stat-number text-dark fw-bold">16,146+</h2>
                            <p class="text-dark small">Completed project by<br>our treatment</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Remove the old Statistics Section below - now integrated into hero -->

    <!-- Expert Care Section - Services with Pricing -->
    <section id="services" class="expert-care py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold mb-3">Expert Care for Every Tooth</h2>
                <p class="lead text-muted">At our clinic, we believe every tooth deserves expert attention whether it's a routine check-up or a complex procedure</p>
            </div>

            <div class="row g-4">
                <!-- Dull to Dazzling -->
                <div class="col-md-6 col-lg-3">
                    <div class="service-pricing-card h-100">
                        <h4 class="service-title mb-3">Dull to Dazzling</h4>
                        <p class="service-description text-muted small mb-4">Restore the natural shine of your smile with our expert whitening treatment.</p>
                        <div class="service-duration mb-4">
                            <p class="text-danger fw-bold mb-2">60-120 minutes</p>
                            <p class="text-muted small">starts at <span class="fw-bold">$50</span></p>
                        </div>
                        <a href="#booking" class="btn btn-danger btn-sm w-100">BOOK NOW</a>
                    </div>
                </div>

                <!-- Deep Cleaning -->
                <div class="col-md-6 col-lg-3">
                    <div class="service-pricing-card h-100">
                        <h4 class="service-title mb-3">Deep Cleaning</h4>
                        <p class="service-description text-muted small mb-4">Deep cleaning, also known as scaling, is a specialized dental procedure designed to treat gum.</p>
                        <div class="service-duration mb-4">
                            <p class="text-danger fw-bold mb-2">50-60 minutes</p>
                            <p class="text-muted small">starts at <span class="fw-bold">$150</span></p>
                        </div>
                        <a href="#booking" class="btn btn-danger btn-sm w-100">BOOK NOW</a>
                    </div>
                </div>

                <!-- Brightening -->
                <div class="col-md-6 col-lg-3">
                    <div class="service-pricing-card h-100">
                        <h4 class="service-title mb-3">Brightening</h4>
                        <p class="service-description text-muted small mb-4">Brighten your smile with our professional teeth whitening treatment.</p>
                        <div class="service-duration mb-4">
                            <p class="text-danger fw-bold mb-2">50-95 minutes</p>
                            <p class="text-muted small">starts at <span class="fw-bold">$50</span></p>
                        </div>
                        <a href="#booking" class="btn btn-danger btn-sm w-100">BOOK NOW</a>
                    </div>
                </div>

                <!-- Smile Flex Aligners -->
                <div class="col-md-6 col-lg-3">
                    <div class="service-pricing-card h-100">
                        <h4 class="service-title mb-3">Smile Flex Aligners</h4>
                        <p class="service-description text-muted small mb-4">Smile Flex Aligners offer a modern and discreet solution to straighten your teeth.</p>
                        <div class="service-duration mb-4">
                            <p class="text-danger fw-bold mb-2">60-115 minutes</p>
                            <p class="text-muted small">starts at <span class="fw-bold">$300</span></p>
                        </div>
                        <a href="#booking" class="btn btn-danger btn-sm w-100">BOOK NOW</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Select Your Treatment Section -->
    <section id="treatments" class="select-treatment py-5">
        <div class="container">
            <!-- Header Row -->
            <div class="row mb-5">
                <div class="col-lg-8">
                    <h2 class="display-6 fw-bold mb-3">Select Your Treatment</h2>
                    <p class="lead text-muted mb-0">With years of hands-on experience across multiple sectors, we bring deep industry knowledge, technical skill</p>
                </div>
                <div class="col-lg-4">
                    <h4 class="fw-bold mb-4">Other major treatments</h4>
                </div>
            </div>

            <!-- Content Row -->
            <div class="row g-4 align-items-start">
                <!-- Cards Column -->
                <div class="col-lg-8">
                    <div class="row g-4">
                        <!-- Wisdom Extraction Card -->
                        <div class="col-md-6">
                            <div class="treatment-card position-relative overflow-hidden rounded-3" style="height: 300px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                <img src="wisdom-extraction.jpg" alt="Wisdom Extraction" class="w-100 h-100" style="object-fit: cover; position: absolute; top: 0; left: 0;">
                                <div class="treatment-overlay position-absolute bottom-0 start-0 w-100 p-4" style="background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);">
                                    <span class="badge bg-danger mb-3">Wisdom</span>
                                    <h5 class="text-white fw-bold mb-2">Wisdom tooth extraction</h5>
                                    <p class="text-white small">Wisdom tooth extraction is a common procedure that helps improve your dental health and overall smile</p>
                                </div>
                            </div>
                        </div>

                        <!-- Tooth Contouring Card -->
                        <div class="col-md-6">
                            <div class="treatment-card position-relative overflow-hidden rounded-3" style="height: 300px; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                                <img src="tooth-contouring.jpg" alt="Tooth Contouring" class="w-100 h-100" style="object-fit: cover; position: absolute; top: 0; left: 0;">
                                <div class="treatment-overlay position-absolute bottom-0 start-0 w-100 p-4" style="background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);">
                                    <span class="badge bg-success mb-3">Contouring</span>
                                    <h5 class="text-white fw-bold mb-2">Tooth contouring and reshaping</h5>
                                    <p class="text-white small">Tooth contouring, also known as enamel shaping, is a quick and painless cosmetic procedure that gently reshapes your</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Treatment List Sidebar -->
                <div class="col-lg-4">
                    <div class="treatment-list">
                        <ul class="list-unstyled">
                            <li class="mb-4"><a href="#" class="text-dark text-decoration-none d-flex justify-content-between align-items-center"><span><i class="fas fa-arrow-right text-success me-3"></i>Oral Hygiene</span> <i class="fas fa-chevron-right text-success"></i></a></li>
                            <li class="mb-4"><a href="#" class="text-dark text-decoration-none d-flex justify-content-between align-items-center"><span><i class="fas fa-arrow-right text-success me-3"></i>Retainer Fitting</span> <i class="fas fa-chevron-right text-success"></i></a></li>
                            <li class="mb-4"><a href="#" class="text-dark text-decoration-none d-flex justify-content-between align-items-center"><span><i class="fas fa-arrow-right text-success me-3"></i>Periodontal Therapy</span> <i class="fas fa-chevron-right text-success"></i></a></li>
                            <li class="mb-4"><a href="#" class="text-dark text-decoration-none d-flex justify-content-between align-items-center"><span><i class="fas fa-arrow-right text-success me-3"></i>Dental Sealants</span> <i class="fas fa-chevron-right text-success"></i></a></li>
                            <li class="mb-4"><a href="#" class="text-dark text-decoration-none d-flex justify-content-between align-items-center"><span><i class="fas fa-arrow-right text-success me-3"></i>Emergency Dentistry</span> <i class="fas fa-chevron-right text-success"></i></a></li>
                            <li class="mb-4"><a href="#" class="text-dark text-decoration-none d-flex justify-content-between align-items-center"><span><i class="fas fa-arrow-right text-success me-3"></i>Preventive Care</span> <i class="fas fa-chevron-right text-success"></i></a></li>
                            <li class="mb-0"><a href="#" class="text-dark text-decoration-none d-flex justify-content-between align-items-center"><span><i class="fas fa-arrow-right text-success me-3"></i>Family Dentistry</span> <i class="fas fa-chevron-right text-success"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
</body>
</html>

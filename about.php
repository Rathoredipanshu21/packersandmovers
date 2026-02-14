<?php include('navbar.php'); ?>

<div style="display:none;">
    <h1>IBA Approved Packers and Movers India</h1>
    <h2>Corporate Relocation Services Delhi NCR</h2>
    <h3>International Moving and Domestic Shifting Jharkhand</h3>
    <p>ISO 9001:2015 certified packers and movers with 1500+ vehicles across India.</p>
</div>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>
    :root {
        --about-yellow: #FFB118;
        --about-red: #FB0E0C;
        --about-dark: #121212;
    }

    /* Isolated Container to prevent Navbar conflicts */
    .about-page-main {
        font-family: 'Plus Jakarta Sans', sans-serif;
        overflow-x: hidden;
        background-color: #fff;
    }

    /* --- STYLISH HERO SECTION --- */
    .about-hero-section {
        height: 50vh;
        background: linear-gradient(rgba(18, 18, 18, 0.8), rgba(18, 18, 18, 0.8)), 
                    url('https://images.unsplash.com/photo-1694715669993-ea0022b470f7?w=1200&auto=format&fit=crop&q=80');
        background-size: cover;
        background-position: center;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        color: #fff;
        text-align: center;
    }

    .about-breadcrumb {
        font-weight: 800;
        letter-spacing: 2px;
        color: var(--about-yellow);
        margin-bottom: 10px;
    }

    .about-hero-title { font-size: calc(1.5rem + 2vw); font-weight: 900; }

    /* --- SECTION SPACING & BACKGROUNDS --- */
    .about-section-padding { padding: 80px 0; }
    
    .about-dotted-bg {
        background-image: radial-gradient(#e5e7eb 1.5px, transparent 1.5px);
        background-size: 30px 30px;
    }

    /* --- COLLAGE DESIGN --- */
    .about-collage-container {
        position: relative;
        height: 450px;
    }
    .about-collage-img {
        position: absolute;
        border-radius: 20px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        border: 8px solid #fff;
        object-fit: cover;
        transition: 0.4s;
    }
    .about-c1 { width: 75%; height: 300px; top: 0; left: 0; z-index: 2; }
    .about-c2 { width: 60%; height: 220px; bottom: 10%; right: 5%; z-index: 3; }
    .about-c3 { width: 45%; height: 180px; top: 15%; right: 0; z-index: 1; opacity: 0.6; }

    /* --- STRATEGIC CARDS --- */
    .about-info-card {
        background: #fff;
        padding: 30px;
        border-radius: 24px;
        border: 1px solid #f1f1f1;
        box-shadow: 0 10px 30px rgba(0,0,0,0.02);
        height: 100%;
        transition: 0.3s;
    }
    .about-info-card:hover { transform: translateY(-10px); border-color: var(--about-yellow); }
    
    .about-icon-box {
        width: 65px; height: 65px;
        background: rgba(251, 14, 12, 0.05);
        color: var(--about-red);
        border-radius: 18px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.5rem; margin-bottom: 20px;
    }

    /* --- SERVICE GRID ITEMS --- */
    .about-service-item {
        padding: 30px 20px;
        border: 1px solid #eee;
        border-radius: 20px;
        background: #fff;
        transition: 0.3s;
    }
    .about-service-item i {
        font-size: 2.5rem;
        margin-bottom: 15px;
        display: block;
    }
    .about-service-item:hover {
        border-color: var(--about-yellow);
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }

    /* --- SEO PILLS --- */
    .about-keyword-pill {
        display: inline-block;
        padding: 8px 18px;
        margin: 5px;
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 600;
        color: #e2e8f0;
        text-decoration: none;
    }
    .about-keyword-pill:hover { background: var(--about-yellow); color: var(--about-dark); }
</style>

<div class="about-page-main">
    <section class="about-hero-section container-fluid text-center">
        <div class="container" data-aos="zoom-in">
            <span class="about-breadcrumb d-block">HOME > ABOUT</span>
            <h1 class="about-hero-title text-uppercase">Who We Are</h1>
        </div>
    </section>

    <section class="about-section-padding about-dotted-bg">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6" data-aos="fade-right">
                    <div class="about-collage-container d-none d-md-block">
                        <img src="Assets/1.jpg" class="about-collage-img about-c1" alt="Relocation Experts">
                        <img src="Assets/2.jpg" class="about-collage-img about-c2" alt="Safe Packing">
                        <img src="Assets/shifting-3.jpg" class="about-collage-img about-c3" alt="Fast Moving">
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <span class="text-danger fw-bold tracking-widest text-uppercase d-block mb-2">Est. 2009</span>
                    <h2 class="fw-black mb-4 display-6">Welcome To <span style="color:var(--about-yellow)">India Packers & Movers</span></h2>
                    <p class="lead text-muted mb-4">
                        India Packer and Mover is one of the best performing companies in the field of relocation in overall India. Established in 2009, we grew rapidly to provide the most reliable Household Shifting & Car Transportation services across the nation.
                    </p>
                    <div class="row g-4">
                        <div class="col-sm-6">
                            <div class="d-flex align-items-center mb-1">
                                <i class="fas fa-certificate text-warning me-2 fs-4"></i>
                                <h5 class="fw-bold mb-0">ISO Certified</h5>
                            </div>
                            <p class="small text-muted">ISO 9001:2015 Quality Standards.</p>
                        </div>
                        <div class="col-sm-6">
                            <div class="d-flex align-items-center mb-1">
                                <i class="fas fa-shield-check text-success me-2 fs-4"></i>
                                <h5 class="fw-bold mb-0">IBA Approved</h5>
                            </div>
                            <p class="small text-muted">Trusted IBA Approved Transporters.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="about-section-padding bg-light">
        <div class="container">
            <div class="row g-4 justify-content-center">
                <div class="col-lg-4 col-md-6" data-aos="fade-up">
                    <div class="about-info-card">
                        <div class="about-icon-box"><i class="fas fa-eye"></i></div>
                        <h3 class="fw-bold h4">Our Vision</h3>
                        <p class="text-muted mb-0">To make India Packer & Mover a household name in domestic and national markets through high technology.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="about-info-card">
                        <div class="about-icon-box" style="color:var(--about-yellow);"><i class="fas fa-bullseye"></i></div>
                        <h3 class="fw-bold h4">Our Mission</h3>
                        <p class="text-muted mb-0">Maintaining a "We Can Do It" culture and providing best services with new technology to achieve client satisfaction.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
                    <div class="about-info-card">
                        <div class="about-icon-box" style="color:#0ea5e9;"><i class="fas fa-expand-arrows-alt"></i></div>
                        <h3 class="fw-bold h4">Our Scope</h3>
                        <p class="text-muted mb-0">Comprehensive relocation including corporate moving, domestic shifting, and cargo handling across 1500+ routes.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="about-section-padding container">
        <div class="text-center mb-5" data-aos="fade-down">
            <h2 class="fw-bold h1">Comprehensive <span style="color:var(--about-red)">Moving Solutions</span></h2>
            <p class="text-muted mx-auto col-lg-8">Over 15 years of excellence, delivering highly skilled relocation services across India.</p>
        </div>
        <div class="row g-4 text-center">
            <div class="col-lg-3 col-md-6" data-aos="zoom-in">
                <div class="about-service-item h-100">
                    <i class="fas fa-building text-danger"></i>
                    <h5 class="fw-bold">Corporate Relocation</h5>
                    <p class="small text-muted mb-0">Professional moving for commercial hubs.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="100">
                <div class="about-service-item h-100">
                    <i class="fas fa-globe text-primary"></i>
                    <h5 class="fw-bold">International Moving</h5>
                    <p class="small text-muted mb-0">Global shifting made easy and secure.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="200">
                <div class="about-service-item h-100">
                    <i class="fas fa-truck-moving text-warning"></i>
                    <h5 class="fw-bold">Domestic Shifting</h5>
                    <p class="small text-muted mb-0">Expert household shifting across all states.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="300">
                <div class="about-service-item h-100">
                    <i class="fas fa-boxes-packing text-success"></i>
                    <h5 class="fw-bold">Packing & Loading</h5>
                    <p class="small text-muted mb-0">Adapting newest safe packing techniques.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="about-section-padding bg-dark text-white text-center">
        <div class="container">
            <h4 class="fw-bold mb-4 h3" style="color:var(--about-yellow)">Network Reach & Industry Keywords</h4>
            <div class="mb-4">
                <?php 
                $seo_keys = [
                    "Packers and Movers Dhanbad", "IBA Approved Transporters", "Best Movers Jharkhand", "Household Shifting India",
                    "ISO Certified Movers", "Corporate Relocation", "Cargo Handling", "Logistic Services India",
                    "International Shifting", "Domestic Moving Services", "Car Transportation", "Delhi Movers",
                    "Bangalore Relocation", "Chennai Shifting", "Mumbai Packers", "Ranchi Packers", "Patna Movers"
                ];
                foreach($seo_keys as $key) {
                    echo "<a href='#' class='about-keyword-pill'>$key</a>";
                }
                ?>
            </div>
            <p class="small opacity-50 mb-0">Our estimated 1500 vehicles operate in locations including Delhi, Mumbai, Bangalore, Pune, Ranchi, and across all states of India.</p>
        </div>
    </section>
</div>

<?php include('footer.php'); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ duration: 1000, once: true });
</script>
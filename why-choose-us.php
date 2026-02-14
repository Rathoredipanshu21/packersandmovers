<?php
// branding variables for professional consistency
$primary_red = "#FB0E0C";
$accent_yellow = "#FFB118";
$dark_bg = "#0A0A0A";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Why We Are Best - India Packer and Mover</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        :root {
            --wcu-red: <?php echo $primary_red; ?>;
            --wcu-yellow: <?php echo $accent_yellow; ?>;
            --wcu-dark: <?php echo $dark_bg; ?>;
        }

        #wcu-root-container {
            font-family: 'Inter', sans-serif;
            background-color: #ffffff;
            color: #333;
            overflow-x: hidden;
        }

        #wcu-root-container a { text-decoration: none !important; }

        /* --- Stylish Hero Section (50vh) --- */
        .wcu-hero {
            height: 50vh;
            background-color: var(--wcu-dark);
            background-image: url('https://www.transparenttextures.com/patterns/carbon-fibre.png');
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            border-bottom: 5px solid var(--wcu-red);
            position: relative;
        }

        .wcu-hero-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #ffffff;
            font-size: clamp(2rem, 5vw, 3.5rem);
            font-weight: 800;
            margin-bottom: 15px;
        }

        .wcu-hero-badge {
            color: var(--wcu-yellow);
            font-size: 0.85rem;
            font-weight: 800;
            letter-spacing: 3px;
            text-transform: uppercase;
            display: block;
            margin-bottom: 10px;
        }

        /* --- Comparison/Benefit Section --- */
        .wcu-section {
            padding: 100px 0;
            background: #ffffff;
        }

        .wcu-heading-area {
            max-width: 800px;
            margin: 0 auto 60px auto;
            text-align: center;
        }

        .wcu-heading-area h2 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: 2.5rem;
            margin-bottom: 20px;
        }

        .wcu-heading-area h2 span { color: var(--wcu-red); }

        /* Stylish Feature Cards */
        .wcu-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 45px 30px;
            text-align: center;
            border: 1px solid #f0f0f0;
            transition: all 0.4s ease;
            height: 100%;
            position: relative;
            z-index: 1;
        }

        .wcu-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; width: 100%; height: 0;
            background: var(--wcu-dark);
            border-radius: 20px;
            z-index: -1;
            transition: 0.4s;
        }

        .wcu-card:hover::before { height: 100%; }

        .wcu-card:hover { transform: translateY(-10px); }

        .wcu-card:hover h4, .wcu-card:hover p { color: #ffffff !important; }

        .wcu-icon-box {
            width: 80px;
            height: 80px;
            background: #fff5f5;
            color: var(--wcu-red);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin: 0 auto 25px auto;
            transition: 0.4s;
        }

        .wcu-card:hover .wcu-icon-box {
            background: var(--wcu-yellow);
            color: var(--wcu-dark);
            transform: rotateY(360deg);
        }

        .wcu-card h4 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: 1.25rem;
            margin-bottom: 15px;
        }

        /* --- Stats/Experience Bar --- */
        .wcu-stats-bar {
            background: var(--wcu-dark);
            padding: 60px 0;
            color: #ffffff;
            border-top: 5px solid var(--wcu-yellow);
        }

        .stat-val {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 3rem;
            font-weight: 800;
            color: var(--wcu-yellow);
            line-height: 1;
        }

        .stat-label {
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #9CA3AF;
        }

        /* --- Final CTA --- */
        .wcu-cta {
            background: linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.8)), url('https://images.unsplash.com/photo-1580674684081-7617fbf3d745?auto=format&fit=crop&q=80');
            background-size: cover;
            background-attachment: fixed;
            padding: 80px 0;
            text-align: center;
            color: #ffffff;
        }

        .btn-wcu {
            background: var(--wcu-red);
            color: #fff;
            padding: 15px 45px;
            border-radius: 50px;
            font-weight: 800;
            text-transform: uppercase;
            transition: 0.3s;
            border: 2px solid var(--wcu-red);
        }

        .btn-wcu:hover {
            background: transparent;
            color: var(--wcu-yellow);
            border-color: var(--wcu-yellow);
        }
    </style>
</head>
<body id="wcu-root-container">


    <header class="wcu-hero">
        <div class="container" data-aos="zoom-in">
            <span class="wcu-hero-badge">Excellence in Motion</span>
            <h1 class="wcu-hero-title">Why Choose Us?</h1>
            <p class="text-white-50 max-width-600 mx-auto">India Packer & Mover Is One Of The Best Performing Company In The Field Of Relocation In Overall India.</p>
        </div>
    </header>

    <section class="wcu-section">
        <div class="container">
            <div class="wcu-heading-area" data-aos="fade-up">
                <h2>The <span>Difference</span> We Make</h2>
                <p class="text-muted">“The best certification of a quality is the measurement of the scale of the smile on the customers face.”</p>
            </div>

            <div class="row g-4">
                <div class="col-lg-3 col-md-6" data-aos="fade-up">
                    <div class="wcu-card">
                        <div class="wcu-icon-box">
                            <i class="fa-solid fa-headset"></i>
                        </div>
                        <h4>24x7 Service</h4>
                        <p class="small text-muted">Our moving team and customer service are open for you all the time.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="wcu-card">
                        <div class="wcu-icon-box">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>
                        <h4>Complete Security</h4>
                        <p class="small text-muted">The process of shifting your material goes through complete security.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="wcu-card">
                        <div class="wcu-icon-box">
                            <i class="fa-solid fa-certificate"></i>
                        </div>
                        <h4>IBA Approved</h4>
                        <p class="small text-muted">We take pride in being IBA approved to earn your trust and reliability.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="wcu-card">
                        <div class="wcu-icon-box">
                            <i class="fa-solid fa-medal"></i>
                        </div>
                        <h4>10+ Years Exp.</h4>
                        <p class="small text-muted">Possesses enough experience to relocate your belongings safely and quickly.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="wcu-stats-bar">
        <div class="container">
            <div class="row text-center g-4">
                <div class="col-md-4" data-aos="fade-up">
                    <div class="stat-val">10+</div>
                    <div class="stat-label">Years of Mastery</div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="stat-val">100%</div>
                    <div class="stat-label">Safety Guarantee</div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="stat-val">24/7</div>
                    <div class="stat-label">Active Support</div>
                </div>
            </div>
        </div>
    </section>

    <section class="wcu-cta">
        <div class="container" data-aos="fade-up">
            <h2 class="fw-bold mb-4 h1">Ready for a Seamless Move?</h2>
            <p class="mb-5 opacity-75">Click below to get an estimate of your costs within 24 working hours.</p>
            <a href="enquiry.php" class="btn-wcu">Get Your Free Quote <i class="fas fa-chevron-right ms-2"></i></a>
        </div>
    </section>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 1000, once: true });
    </script>
</body>
</html>
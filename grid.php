<?php
// branding variables for consistency
$primary_red = "#FB0E0C";
$accent_yellow = "#FFB118";
$dark_bg = "#0A0A0A";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>What We Provide - India Packer and Mover</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        :root {
            --ipm-red: <?php echo $primary_red; ?>;
            --ipm-yellow: <?php echo $accent_yellow; ?>;
            --ipm-dark: <?php echo $dark_bg; ?>;
        }

        #services-root-container {
            font-family: 'Inter', sans-serif;
            background-color: #ffffff;
            color: #333;
        }

        #services-root-container a { text-decoration: none !important; }

        /* --- Hero Section (Strictly 50vh) --- */
        .srv-hero {
            height: 50vh;
            background-color: var(--ipm-dark);
            background-image: url('https://www.transparenttextures.com/patterns/carbon-fibre.png');
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            border-bottom: 5px solid var(--ipm-red);
        }

        .srv-hero-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #ffffff;
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .srv-hero-subtitle {
            color: var(--ipm-yellow);
            font-size: 0.85rem;
            font-weight: 800;
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        /* --- Service Grid Section --- */
        .srv-section {
            padding: 100px 0;
            background-image: radial-gradient(#e5e7eb 1px, transparent 1px);
            background-size: 40px 40px;
        }

        .srv-main-heading {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            text-align: center;
            margin-bottom: 50px;
        }

        .srv-main-heading span { color: var(--ipm-yellow); }

        .srv-card {
            position: relative;
            height: 250px;
            border-radius: 4px; /* Matches your image style */
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: 0.4s;
            margin-bottom: 24px;
        }

        /* Dark overlay and background image side */
        .srv-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(17, 24, 39, 0.75); /* Deep navy-blue/black overlay */
            z-index: 1;
            transition: 0.4s;
        }

        .srv-card:hover::before {
            background: rgba(251, 14, 12, 0.85); /* Red tint on hover */
        }

        .srv-card img {
            position: absolute;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: 0;
        }

        .srv-card-content {
            position: relative;
            z-index: 2;
            text-align: center;
            color: #ffffff;
        }

        .srv-icon {
            font-size: 2.5rem;
            color: var(--ipm-yellow);
            margin-bottom: 15px;
            display: block;
            transition: 0.4s;
        }

        .srv-card:hover .srv-icon {
            transform: scale(1.2);
            color: #ffffff;
        }

        .srv-name {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            font-size: 1.1rem;
            letter-spacing: 0.5px;
            margin: 0;
        }

        @media (max-width: 768px) {
            .srv-hero-title { font-size: 2rem; }
        }
    </style>
</head>
<body id="services-root-container">

    

    <header class="srv-hero">
        <div class="container" data-aos="zoom-out">
            <span class="srv-hero-subtitle">Moving Every Corner of India</span>
            <h1 class="srv-hero-title">Expert Logistics</h1>
            <p class="text-white-50 small max-width-600 mx-auto">India Packer & Mover Is One Of The Best Performing Company In The Field Of Relocation In Overall India.</p>
        </div>
    </header>

    <section class="srv-section">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="srv-main-heading">What We <span>Provide</span></h2>
            </div>

            <div class="row g-4">
                <div class="col-lg-3 col-md-6" data-aos="fade-up">
                    <div class="srv-card">
                        <img src="https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&q=80" alt="Loading">
                        <div class="srv-card-content">
                            <i class="fa-solid fa-link srv-icon"></i>
                            <h3 class="srv-name">Loading</h3>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="srv-card">
                        <img src="https://images.unsplash.com/photo-1519003722824-194d4455a60c?auto=format&fit=crop&q=80" alt="Moving Locally">
                        <div class="srv-card-content">
                            <i class="fa-solid fa-truck srv-icon"></i>
                            <h3 class="srv-name">Moving Locally</h3>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="srv-card">
                        <img src="https://plus.unsplash.com/premium_photo-1661809792135-71b20e0fca24?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8c3RvcmFnZXxlbnwwfHwwfHx8MA%3D%3D" alt="Storage">
                        <div class="srv-card-content">
                            <i class="fa-solid fa-cart-shopping srv-icon"></i>
                            <h3 class="srv-name">Storage</h3>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="srv-card">
                        <img src="https://images.unsplash.com/photo-1494412519320-aa613dfb7738?auto=format&fit=crop&q=80" alt="Commercial">
                        <div class="srv-card-content">
                            <i class="fa-solid fa-chart-column srv-icon"></i>
                            <h3 class="srv-name">Commercial Relocation</h3>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6" data-aos="fade-up">
                    <div class="srv-card">
                        <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&q=80" alt="Corporate">
                        <div class="srv-card-content">
                            <i class="fa-solid fa-briefcase srv-icon"></i>
                            <h3 class="srv-name">Corporate Relocation</h3>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="srv-card">
                        <img src="https://images.unsplash.com/photo-1557597774-9d273605dfa9?auto=format&fit=crop&q=80" alt="Security">
                        <div class="srv-card-content">
                            <i class="fa-solid fa-square-p srv-icon"></i>
                            <h3 class="srv-name">Complete Security</h3>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="srv-card">
                        <img src="https://plus.unsplash.com/premium_photo-1683120796013-f2f18451a907?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8OXx8cGFja2FnaW5nfGVufDB8fDB8fHww" alt="Packaging">
                        <div class="srv-card-content">
                            <i class="fa-solid fa-box-archive srv-icon"></i>
                            <h3 class="srv-name">Packaging</h3>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="srv-card">
                        <img src="https://images.unsplash.com/photo-1553413077-190dd305871c?auto=format&fit=crop&q=80" alt="Warehouse">
                        <div class="srv-card-content">
                            <i class="fa-solid fa-warehouse srv-icon"></i>
                            <h3 class="srv-name">Ware Housing</h3>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 1000, once: true });
    </script>
</body>
</html>
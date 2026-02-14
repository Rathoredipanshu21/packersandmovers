<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Professional Shifting Services | India Packers and Movers Dhanbad</title>
    <meta name="description" content="Explore premium relocation solutions including household shifting, corporate moving, and vehicle transportation by India Packers and Movers.">
    <meta name="keywords" content="packers and movers dhanbad, shifting services india, home relocation jharkhand, office shifting experts, car transport india">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <style>
        :root {
            --srv-yellow: #FFB118;
            --srv-red: #FB0E0C;
            --srv-dark: #121212;
        }

        .services-page-main {
            font-family: 'Plus Jakarta Sans', sans-serif;
            overflow-x: hidden;
            background-color: #fff;
        }

        /* --- STYLISH HERO SECTION (Matching About Page) --- */
        .services-hero-section {
            height: 50vh;
            background: linear-gradient(rgba(18, 18, 18, 0.8), rgba(18, 18, 18, 0.8)), 
                        url('https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?w=1200&q=80');
            background-size: cover;
            background-position: center;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: #fff;
            text-align: center;
        }

        .services-breadcrumb {
            font-weight: 800;
            letter-spacing: 2px;
            color: var(--srv-yellow);
            margin-bottom: 10px;
            text-transform: uppercase;
        }

        .services-hero-title { 
            font-size: calc(1.8rem + 2vw); 
            font-weight: 900; 
            text-transform: uppercase;
        }

        /* --- SEO HUB SECTION --- */
        .seo-footer-section {
            padding: 80px 0;
            background-color: var(--srv-dark);
            color: white;
            text-align: center;
            position: relative;
        }

        .seo-keyword-pill {
            display: inline-block;
            padding: 8px 18px;
            margin: 6px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 600;
            color: #e2e8f0;
            text-decoration: none;
            transition: 0.3s;
        }

        .seo-keyword-pill:hover {
            background: var(--srv-yellow);
            color: var(--srv-dark);
            transform: translateY(-3px);
        }

        /* Dotted Background Utility */
        .dotted-overlay {
            background-image: radial-gradient(#e5e7eb 1.5px, transparent 1.5px);
            background-size: 30px 30px;
        }

        @media (max-width: 768px) {
            .services-hero-title { font-size: 2.2rem; }
        }
    </style>
</head>
<body>
    <div class="services-page-main">
        <?php include 'navbar.php'; ?>

        <section class="services-hero-section container-fluid">
            <div class="container" data-aos="zoom-in">
                <span class="services-breadcrumb d-block">HOME > SERVICES</span>
                <h1 class="services-hero-title">Our Professional Solutions</h1>
            </div>
        </section>

        <div class="dotted-overlay">
            <?php include 'home-services.php'; ?>
        </div>

        <section class="seo-footer-section">
            <div class="container">
                <h2 class="fw-bold mb-4 h3" style="color:var(--srv-yellow)">Relocation Network & Search Keywords</h2>
                <div class="mb-5" data-aos="fade-up">
                    <?php 
                    $seo_keys = [
                        "Packers and Movers Dhanbad", "IBA Approved Transporters", "Best Movers Jharkhand", "Household Shifting India",
                        "ISO Certified Movers", "Corporate Relocation Services", "Cargo Handling India", "Logistic Solutions",
                        "International Shifting", "Domestic Moving Services", "Car Transportation Dhanbad", "Delhi Movers",
                        "Bangalore Relocation", "Chennai Shifting", "Mumbai Packers", "Ranchi Shifting Experts", "Patna Movers"
                    ];
                    foreach($seo_keys as $key) {
                        echo "<a href='#' class='seo-keyword-pill'>$key</a>";
                    }
                    ?>
                </div>
                <p class="small opacity-50 mb-0">
                    India Packer and Mover is one of the best performing companies in the field of relocation in overall India. 
                    Our network of 1500+ vehicles covers every major city including Delhi, Mumbai, and Bangalore.
                </p>
            </div>
        </section>

        <?php include 'footer.php'; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 1000, once: true });
    </script>
</body>
</html>
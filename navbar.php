<?php
// Get current page for active state
$current_page = basename($_SERVER['PHP_SELF'], '.php');

// Define Logistics Navigation Items
$nav_items = [
    'Home' => 'index',
    'About' => 'about',
    'Services' => 'services',
    'Gallery' => 'gallery',
    'Reviews' => 'reviews',
    'Contact' => 'contact'
];

// Business Details
$email = 'info@indiapackermover.com';
$phone = '+91-9876543210';
$slogan = 'Moving Every Corner of India';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --ipm-nav-red: #FB0E0C;      
            --ipm-nav-yellow: #FFB118;     
            --ipm-nav-font: 'Poppins', sans-serif;
        }

        body { margin: 0; padding: 0; font-family: var(--ipm-nav-font); }

        /* --- TOP BAR --- */
        .ipm-nav-topbar {
            background-color: var(--ipm-nav-red);
            color: white;
            font-size: 13px;
            padding: 8px 0;
        }

        /* --- NAVIGATION WRAPPER --- */
        .ipm-nav-master-wrapper {
            background-color: white;
            border-bottom: 3px solid var(--ipm-nav-red);
            z-index: 1040;
            position: relative;
        }

        /* Sticky State */
        .ipm-nav-sticky-active {
            position: fixed !important;
            top: 0; left: 0; right: 0;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            border-bottom: 3px solid var(--ipm-nav-yellow);
            animation: ipmNavSlideDown 0.4s ease;
        }

        @keyframes ipmNavSlideDown {
            from { transform: translateY(-100%); }
            to { transform: translateY(0); }
        }

        /* Branding Section */
        .ipm-brand-wrapper {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none !important;
        }

        .ipm-nav-brand-title {
            font-weight: 900;
            line-height: 1;
            text-transform: uppercase;
            letter-spacing: -0.5px;
            font-size: 1.1rem;
        }

        .ipm-nav-brand-slogan {
            font-size: 8px;
            font-weight: 700;
            color: var(--ipm-nav-yellow);
            text-transform: uppercase;
            display: block;
            margin-top: 2px;
        }

        @media (min-width: 992px) {
            .ipm-nav-brand-title { font-size: 1.4rem; }
            .ipm-nav-brand-slogan { font-size: 10px; }
        }

        /* Nav Links Styling (Desktop) */
        .ipm-nav-custom-link {
            color: #1a1a1a !important;
            font-weight: 700;
            font-size: 13px;
            padding: 10px 0;
            margin: 0 10px;
            text-transform: uppercase;
            position: relative;
            text-decoration: none !important;
            transition: 0.3s;
        }

        .ipm-nav-custom-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 0;
            background-color: var(--ipm-nav-red);
            transition: width 0.3s ease;
        }

        .ipm-nav-custom-link:hover::after, 
        .ipm-nav-link-active::after { width: 100%; }
        .ipm-nav-custom-link:hover, 
        .ipm-nav-link-active { color: var(--ipm-nav-red) !important; }

        /* Quote Button */
        .ipm-nav-btn-quote {
            background-color: var(--ipm-nav-yellow);
            color: #000 !important;
            padding: 10px 18px;
            border-radius: 2px;
            font-weight: 800;
            font-size: 12px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: 2px solid var(--ipm-nav-yellow);
            text-decoration: none !important;
            transition: 0.3s;
        }
        .ipm-nav-btn-quote:hover {
            background-color: #e6a015;
            border-color: #e6a015;
        }

        /* --- MOBILE TOGGLE --- */
        .ipm-nav-mobile-btn {
            color: var(--ipm-nav-red);
            font-size: 24px;
            border: none;
            background: none;
            padding: 0;
        }

        /* --- BOOTSTRAP OFFCANVAS STYLING --- */
        .offcanvas {
            width: 280px !important;
            border-left: 3px solid var(--ipm-nav-yellow);
        }

        .offcanvas-header {
            background: #f8f9fa;
            border-bottom: 1px solid #eee;
        }

        .offcanvas-title {
            font-weight: 800;
            font-size: 1.1rem;
            color: #333;
            letter-spacing: 1px;
        }

        .btn-close-custom {
            font-size: 1.5rem;
            color: var(--ipm-nav-red);
            background: none;
            border: none;
            line-height: 1;
        }

        .offcanvas-body {
            padding: 0;
        }

        .mobile-nav-link {
            display: block;
            padding: 15px 25px;
            color: #1a1a1a;
            text-decoration: none !important;
            font-weight: 600;
            border-bottom: 1px solid #f8f9fa;
            text-transform: uppercase;
            font-size: 14px;
            transition: 0.2s;
        }

        .mobile-nav-link:hover, .mobile-nav-link.active {
            color: var(--ipm-nav-red);
            background-color: #fff5f5;
            border-left: 4px solid var(--ipm-nav-red);
        }
    </style>
</head>
<body>

    <div class="ipm-nav-topbar d-none d-lg-block">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="d-flex gap-4">
                <span><i class="fa-solid fa-truck-fast text-warning me-2"></i> <?php echo $slogan; ?></span>
                <span><i class="fa-solid fa-envelope text-warning me-2"></i> <?php echo $email; ?></span>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="fw-bold"><i class="fa-solid fa-phone-volume text-warning me-2"></i> <?php echo $phone; ?></span>
                <a href="https://wa.me/<?php echo str_replace('+', '', $phone); ?>" class="text-success"><i class="fa-brands fa-whatsapp fs-5"></i></a>
            </div>
        </div>
    </div>

    <nav id="ipm-nav-main-element" class="ipm-nav-master-wrapper">
        <div class="container d-flex justify-content-between align-items-center" style="height: 75px;">
            
            <a href="index.php" class="ipm-brand-wrapper">
                <img src="Assets/logo.png" alt="Logo" style="height: 50px; width: auto;">
                <div class="d-flex flex-column">
                    <div class="ipm-nav-brand-title">
                        <span style="color: var(--ipm-nav-red);">India</span> 
                        <span class="text-dark">Packer & Movers</span>
                    </div>
                    <span class="ipm-nav-brand-slogan"><?php echo $slogan; ?></span>
                </div>
            </a>

            <div class="d-none d-xl-flex align-items-center">
                <div class="d-flex me-4">
                    <?php foreach ($nav_items as $title => $url): 
                        $isActive = ($url === $current_page) || ($current_page === '' && $url === 'index'); 
                    ?>
                        <a href="<?php echo $url; ?>.php" class="ipm-nav-custom-link <?php echo $isActive ? 'ipm-nav-link-active' : ''; ?>">
                            <?php echo $title; ?>
                        </a>
                    <?php endforeach; ?>
                </div>
                <a href="enquiry.php" class="ipm-nav-btn-quote">
                    GET QUOTE <i class="fa-solid fa-arrow-right-long"></i>
                </a>
            </div>

            <button class="ipm-nav-mobile-btn d-xl-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#ipmOffcanvas">
                <i class="fa-solid fa-bars-staggered"></i>
            </button>
        </div>
    </nav>

    <div class="offcanvas offcanvas-end" tabindex="-1" id="ipmOffcanvas" aria-labelledby="ipmOffcanvasLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="ipmOffcanvasLabel">NAVIGATION</h5>
            <button type="button" class="btn-close-custom" data-bs-dismiss="offcanvas" aria-label="Close">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div class="offcanvas-body">
            <div class="d-flex flex-column">
                <?php foreach ($nav_items as $title => $url): 
                    $isActive = ($url === $current_page) || ($current_page === '' && $url === 'index');
                ?>
                    <a href="<?php echo $url; ?>.php" class="mobile-nav-link <?php echo $isActive ? 'active' : ''; ?>">
                        <?php echo $title; ?>
                    </a>
                <?php endforeach; ?>
                
                <div class="p-4 mt-2">
                    <a href="enquiry.php" class="ipm-nav-btn-quote w-100 justify-content-center py-3">
                        FREE QUOTE
                    </a>
                </div>
                
                <div class="px-4 mt-auto mb-4 text-muted" style="font-size: 13px;">
                    <p class="mb-1"><i class="fa-solid fa-phone me-2 text-danger"></i> <?php echo $phone; ?></p>
                    <p><i class="fa-solid fa-envelope me-2 text-danger"></i> <?php echo $email; ?></p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        const ipmNavbar = document.getElementById('ipm-nav-main-element');

        // Sticky Navbar Logic
        window.addEventListener('scroll', () => {
            if (window.scrollY > 80) {
                ipmNavbar.classList.add('ipm-nav-sticky-active');
            } else {
                ipmNavbar.classList.remove('ipm-nav-sticky-active');
            }
        });
    </script>
</body>
</html>
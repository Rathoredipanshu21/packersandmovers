<?php 
// steps.php - SEO Optimized Working Process Page
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Working Process | Best Packers and Movers in Dhanbad & Jharkhand</title>
    <meta name="description" content="India Packer and Mover follows a 4-step seamless process for home and office shifting. Professional packers and movers in Dhanbad, Jharkhand, and overall India.">
    <meta name="keywords" content="packers and movers dhanbad, shifting services jharkhand, movers in india, door to door shifting, home relocation process">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <style>
        :root { 
            --brand-yellow: #FFB118; 
            --brand-red: #FB0E0C; 
            --brand-dark: #0f172a;
        }

        body { 
            background: #f8fafc;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        /* --- STYLISH DYNAMIC BACKGROUND --- */
        .process-wrapper {
            position: relative;
            padding: 100px 0;
            background: radial-gradient(circle at 0% 0%, rgba(255, 177, 24, 0.05) 0%, transparent 50%),
                        radial-gradient(circle at 100% 100%, rgba(251, 14, 12, 0.05) 0%, transparent 50%);
            overflow: hidden;
        }

        /* Dotted Grid Overlay */
        .process-wrapper::before {
            content: "";
            position: absolute;
            inset: 0;
            background-image: radial-gradient(#e2e8f0 1.5px, transparent 1.5px);
            background-size: 30px 30px;
            opacity: 0.4;
            z-index: -1;
        }

        .bg-shape {
            position: absolute;
            z-index: -1;
            filter: blur(80px);
            border-radius: 50%;
            opacity: 0.4;
        }

        /* --- HEADER STYLING --- */
        .section-title-box { text-align: center; margin-bottom: 80px; }
        .process-badge {
            background: rgba(255, 177, 24, 0.1);
            color: #d48806;
            padding: 8px 20px;
            border-radius: 50px;
            font-weight: 800;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 2px;
            display: inline-block;
            margin-bottom: 15px;
        }
        .main-title { font-size: 3.5rem; font-weight: 900; color: var(--brand-dark); }
        .main-title span { color: var(--brand-yellow); }

        /* --- PROCESS STEPS DESIGN --- */
        .step-container {
            position: relative;
            z-index: 10;
        }

        /* Connecting Line (Desktop) */
        .connecting-line {
            position: absolute;
            top: 40%;
            left: 10%;
            right: 10%;
            height: 2px;
            background: repeating-linear-gradient(to right, #e2e8f0, #e2e8f0 10px, transparent 10px, transparent 20px);
            z-index: -1;
        }

        .step-card {
            background: white;
            border-radius: 30px;
            padding: 40px 30px;
            text-align: center;
            border: 1px solid #f1f5f9;
            box-shadow: 0 20px 40px rgba(0,0,0,0.03);
            transition: all 0.4s ease;
            position: relative;
            height: 100%;
        }

        .step-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 30px 60px rgba(0,0,0,0.08);
            border-color: var(--brand-yellow);
        }

        .step-number {
            width: 50px;
            height: 50px;
            background: var(--brand-dark);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 900;
            font-size: 20px;
            position: absolute;
            top: -25px;
            left: 50%;
            transform: translateX(-50%);
            border: 5px solid #f8fafc;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }

        .icon-circle {
            width: 100px;
            height: 100px;
            background: #fff9f0;
            border-radius: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            font-size: 40px;
            color: var(--brand-yellow);
            transition: 0.4s;
        }

        .step-card:hover .icon-circle {
            background: var(--brand-yellow);
            color: white;
            transform: rotateY(180deg);
        }

        .step-card h4 { font-weight: 800; margin-bottom: 15px; color: var(--brand-dark); }
        .step-card p { font-size: 14px; color: #64748b; line-height: 1.6; }

        @media (max-width: 991px) {
            .connecting-line { display: none; }
            .step-card { margin-bottom: 50px; }
            .main-title { font-size: 2.5rem; }
        }
    </style>
</head>
<body>

<section class="process-wrapper">
    <div class="bg-shape" style="width: 400px; height: 400px; background: var(--brand-yellow); top: -100px; left: -100px;"></div>
    <div class="bg-shape" style="width: 300px; height: 300px; background: var(--brand-red); bottom: -50px; right: -50px;"></div>

    <div class="container">
        <div class="section-title-box" data-aos="fade-down">
            <span class="process-badge">Seamless Relocation</span>
            <h1 class="main-title">Our Working <span>Process</span></h1>
            <p class="text-muted mt-3 mx-auto" style="max-width: 700px;">
                As the leading <strong>packers and movers in Dhanbad</strong>, India Packer & Mover follows a meticulous 4-step workflow to ensure safe shifting across <strong>Jharkhand</strong> and all of <strong>India</strong>.
            </p>
        </div>

        <div class="row step-container">
            <div class="connecting-line"></div>

            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="step-card">
                    <div class="step-number">01</div>
                    <div class="icon-circle shadow-sm">
                        <i class="fas fa-file-signature"></i>
                    </div>
                    <h4>Book Your Order</h4>
                    <p>Contact the best <strong>movers in Dhanbad</strong> via our portal or a quick call to schedule your <strong>door-to-door shifting</strong>.</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="step-card">
                    <div class="step-number">02</div>
                    <div class="icon-circle shadow-sm">
                        <i class="fas fa-boxes-packing"></i>
                    </div>
                    <h4>Pack Your Things</h4>
                    <p>Our expert team uses premium materials for <strong>household shifting</strong>, ensuring zero-damage packing for all your valuables.</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
                <div class="step-card">
                    <div class="step-number">03</div>
                    <div class="icon-circle shadow-sm">
                        <i class="fas fa-truck-fast"></i>
                    </div>
                    <h4>Move Your Things</h4>
                    <p>Real-time tracked <strong>transportation services</strong> from Dhanbad to anywhere in India with heavy-duty secure trucks.</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
                <div class="step-card">
                    <div class="step-number">04</div>
                    <div class="icon-circle shadow-sm">
                        <i class="fas fa-house-chimney-check"></i>
                    </div>
                    <h4>Deliver Your Things</h4>
                    <p>Safe unloading and settling at your destination. Experience the finest <strong>relocation services in overall India</strong>.</p>
                </div>
            </div>
        </div>

        <div style="display:none;">
            <h2>Top Rated Packers and Movers Jharkhand</h2>
            <p>Reliable packing and moving from Dhanbad to Mumbai, Delhi, Bangalore, and Pune.</p>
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
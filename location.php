<?php 
// locations.php - National Service Areas
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Locations - India Packer and Mover</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <style>
        :root { 
            --brand-yellow: #FFB118; 
            --brand-red: #FB0E0C; 
            --brand-dark: #0f172a;
            --card-bg: #ffffff;
        }

        body { 
            background-color: #f8fafc;
            font-family: 'Inter', sans-serif;
            color: var(--brand-dark);
        }

        /* --- HERO SECTION --- */
        .location-hero {
            background: linear-gradient(rgba(15, 23, 42, 0.9), rgba(15, 23, 42, 0.9)), 
                        url('https://images.unsplash.com/photo-1532375810709-75b1da00537c?auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
            padding: 120px 0;
            color: white;
            text-align: center;
        }

        .hero-badge {
            background: var(--brand-yellow);
            color: var(--brand-dark);
            padding: 6px 20px;
            border-radius: 50px;
            font-weight: 800;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 2px;
            margin-bottom: 20px;
            display: inline-block;
        }

        /* --- STATE CARD DESIGN --- */
        .state-card {
            background: var(--card-bg);
            border-radius: 25px;
            padding: 30px;
            height: 100%;
            border: 1px solid #e2e8f0;
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }

        .state-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
            border-color: var(--brand-yellow);
        }

        .state-icon {
            font-size: 40px;
            color: var(--brand-red);
            margin-bottom: 20px;
            opacity: 0.8;
        }

        .state-name {
            font-weight: 800;
            font-size: 1.5rem;
            margin-bottom: 15px;
            border-bottom: 3px solid var(--brand-yellow);
            display: inline-block;
            padding-bottom: 5px;
        }

        .city-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .city-tag {
            background: #f1f5f9;
            color: #475569;
            padding: 4px 12px;
            border-radius: 50px;
            font-size: 13px;
            font-weight: 600;
            transition: 0.3s;
        }

        .state-card:hover .city-tag {
            background: var(--brand-dark);
            color: white;
        }

        /* --- MAP DECORATION --- */
        .map-bg-pattern {
            position: absolute;
            top: 10%;
            right: 5%;
            width: 300px;
            opacity: 0.05;
            z-index: -1;
        }
    </style>
</head>
<body>


<section class="location-hero">
    <div class="container" data-aos="fade-down">
        <span class="hero-badge">Nationwide Network</span>
        <h1 class="display-3 fw-black">Serving Across <span>India</span></h1>
        <p class="lead opacity-75 mx-auto mt-3" style="max-width: 700px;">
            Trusted relocation services in all major A and B grade states. We cover 700+ cities with our dedicated logistics network.
        </p>
    </div>
</section>

<div class="container py-5 my-5 position-relative">
    <img src="https://upload.wikimedia.org/wikipedia/commons/e/e0/India_map.svg" class="map-bg-pattern" alt="India Map">
    
    <div class="row g-4">
        <div class="col-lg-4 col-md-6" data-aos="fade-up">
            <div class="state-card">
                <i class="fas fa-map-location-dot state-icon"></i><br>
                <div class="state-name">Maharashtra</div>
                <ul class="city-list">
                    <li class="city-tag">Mumbai</li><li class="city-tag">Pune</li>
                    <li class="city-tag">Nagpur</li><li class="city-tag">Nashik</li>
                    <li class="city-tag">Thane</li><li class="city-tag">Aurangabad</li>
                </ul>
            </div>
        </div>

        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
            <div class="state-card">
                <i class="fas fa-city state-icon"></i><br>
                <div class="state-name">Delhi NCR</div>
                <ul class="city-list">
                    <li class="city-tag">New Delhi</li><li class="city-tag">Noida</li>
                    <li class="city-tag">Gurgaon</li><li class="city-tag">Ghaziabad</li>
                    <li class="city-tag">Faridabad</li>
                </ul>
            </div>
        </div>

        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
            <div class="state-card">
                <i class="fas fa-mountain-city state-icon"></i><br>
                <div class="state-name">Karnataka</div>
                <ul class="city-list">
                    <li class="city-tag">Bangalore</li><li class="city-tag">Mysore</li>
                    <li class="city-tag">Hubli</li><li class="city-tag">Mangalore</li>
                    <li class="city-tag">Belgaum</li>
                </ul>
            </div>
        </div>

        <div class="col-lg-4 col-md-6" data-aos="fade-up">
            <div class="state-card">
                <i class="fas fa-landmark state-icon"></i><br>
                <div class="state-name">Tamil Nadu</div>
                <ul class="city-list">
                    <li class="city-tag">Chennai</li><li class="city-tag">Coimbatore</li>
                    <li class="city-tag">Madurai</li><li class="city-tag">Salem</li>
                    <li class="city-tag">Trichy</li>
                </ul>
            </div>
        </div>

        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
            <div class="state-card">
                <i class="fas fa-bridge state-icon"></i><br>
                <div class="state-name">West Bengal</div>
                <ul class="city-list">
                    <li class="city-tag">Kolkata</li><li class="city-tag">Howrah</li>
                    <li class="city-tag">Durgapur</li><li class="city-tag">Siliguri</li>
                    <li class="city-tag">Asansol</li>
                </ul>
            </div>
        </div>

        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
            <div class="state-card">
                <i class="fas fa-industry state-icon"></i><br>
                <div class="state-name">Gujarat</div>
                <ul class="city-list">
                    <li class="city-tag">Ahmedabad</li><li class="city-tag">Surat</li>
                    <li class="city-tag">Vadodara</li><li class="city-tag">Rajkot</li>
                    <li class="city-tag">Bhavnagar</li>
                </ul>
            </div>
        </div>

        <div class="col-lg-4 col-md-6" data-aos="fade-up">
            <div class="state-card">
                <i class="fas fa-monument state-icon"></i><br>
                <div class="state-name">Uttar Pradesh</div>
                <ul class="city-list">
                    <li class="city-tag">Lucknow</li><li class="city-tag">Kanpur</li>
                    <li class="city-tag">Agra</li><li class="city-tag">Varanasi</li>
                    <li class="city-tag">Prayagraj</li>
                </ul>
            </div>
        </div>

        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
            <div class="state-card">
                <i class="fas fa-building-columns state-icon"></i><br>
                <div class="state-name">Telangana & AP</div>
                <ul class="city-list">
                    <li class="city-tag">Hyderabad</li><li class="city-tag">Warangal</li>
                    <li class="city-tag">Vizag</li><li class="city-tag">Vijayawada</li>
                    <li class="city-tag">Guntur</li>
                </ul>
            </div>
        </div>

        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
            <div class="state-card">
                <i class="fas fa-fort-awesome state-icon"></i><br>
                <div class="state-name">Rajasthan</div>
                <ul class="city-list">
                    <li class="city-tag">Jaipur</li><li class="city-tag">Jodhpur</li>
                    <li class="city-tag">Udaipur</li><li class="city-tag">Kota</li>
                    <li class="city-tag">Ajmer</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<section class="py-5 bg-dark text-white text-center">
    <div class="container">
        <h2 class="fw-bold mb-4">Don't See Your City?</h2>
        <p class="lead opacity-75 mb-4">We provide moving services to even the remote corners of India. Contact us for a custom quote.</p>
        <a href="contact.php" class="btn btn-warning btn-lg rounded-pill px-5 fw-bold">Contact Our Helpdesk</a>
    </div>
</section>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ duration: 800, once: true });
</script>
</body>
</html>
<?php include('config/db.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Professional Services - India Packer and Mover</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <style>
        :root { 
            --brand-yellow: #FFB118; 
            --brand-red: #FB0E0C; 
            --dark-blue: #0A1128;
            --bg-dots: #d1d5db;
        }

        /* Dotted Background & Reset */
        body {
            background-color: #fcfcfc;
            background-image: radial-gradient(var(--bg-dots) 0.8px, transparent 0);
            background-size: 24px 24px;
            font-family: 'Segoe UI', Roboto, sans-serif;
            margin: 0;
            padding: 0;
        }

        /* Fix for Global Underlines */
        a, a:hover, .s-card, .s-card * {
            text-decoration: none !important;
            outline: none !important;
        }

        /* Tightened Container */
        .services-section {
            padding: 40px 0; /* Reduced vertical gap */
        }

        /* Stylish Compact Card */
        .s-card {
            background: #ffffff;
            border-radius: 15px;
            overflow: hidden;
            border: 1px solid rgba(0,0,0,0.08);
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            transition: all 0.4s ease;
            height: 100%;
        }

        .s-img-wrapper { 
            height: 220px; /* Reduced height for better fit */
            position: relative; 
            overflow: hidden; 
            background: #f0f0f0;
        }
        
        .s-img-wrapper img { 
            width: 100%; 
            height: 100%; 
            object-fit: cover; 
            position: absolute;
            transition: 0.6s cubic-bezier(0.4, 0, 0.2, 1); 
        }

        .img-hover { opacity: 0; transform: scale(1.1); }

        /* Hover Effects */
        .s-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 24px rgba(0,0,0,0.12);
            border-color: var(--brand-yellow);
        }

        .s-card:hover .img-default { opacity: 0; }
        .s-card:hover .img-hover { opacity: 1; transform: scale(1); }

        /* Content Styling - Tighter Padding */
        .s-content { 
            padding: 20px; 
            text-align: left;
        }

        .s-title {
            font-size: 1.25rem;
            color: var(--dark-blue);
            margin-bottom: 8px;
            font-weight: 700;
        }

        .s-desc {
            font-size: 0.9rem;
            color: #666;
            margin-bottom: 15px;
            line-height: 1.4;
        }

        .s-btn { 
            color: var(--brand-red); 
            font-size: 0.9rem;
            font-weight: 700; 
            display: inline-flex;
            align-items: center;
        }

        .s-btn i {
            transition: transform 0.3s ease;
            margin-left: 8px;
        }

        .s-card:hover .s-btn i {
            transform: translateX(5px);
        }
    </style>
</head>
<body>

<section class="services-section">
    <div class="container">
        <div class="text-center mb-4" data-aos="fade-up">
            <h1 class="fw-bold">Our <span style="color:var(--brand-yellow)">Services</span></h1>
            <div style="width: 60px; height: 3px; background: var(--brand-red); margin: 10px auto;"></div>
        </div>

        <div class="row g-3 row-cols-1 row-cols-md-2 row-cols-lg-3">
            <?php
            $res = mysqli_query($conn, "SELECT * FROM services");
            while($row = mysqli_fetch_assoc($res)) {
                $imgs = json_decode($row['images']);
                $img1 = 'uploads/service-image/'.$imgs[0];
                $img2 = (isset($imgs[1]) && !empty($imgs[1])) ? 'uploads/service-image/'.$imgs[1] : $img1;
            ?>
            <div class="col" data-aos="fade-up">
                <a href="service_details.php?id=<?php echo $row['id']; ?>">
                    <div class="s-card">
                        <div class="s-img-wrapper">
                            <img src="<?php echo $img1; ?>" class="img-default">
                            <img src="<?php echo $img2; ?>" class="img-hover">
                        </div>
                        <div class="s-content">
                            <h3 class="s-title"><?php echo $row['service_name']; ?></h3>
                            <p class="s-desc">
                                <?php echo (strlen($row['short_desc']) > 80) ? substr($row['short_desc'],0,80).'...' : $row['short_desc']; ?>
                            </p>
                            <span class="s-btn">
                                View Details <i class="fas fa-arrow-right"></i>
                            </span>
                        </div>
                    </div>
                </a>
            </div>
            <?php } ?>
        </div>
    </div>
</section>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 800,
        once: true
    });
</script>
</body>
</html>
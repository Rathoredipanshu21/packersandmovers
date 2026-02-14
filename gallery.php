<?php include('config/db.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Photo Gallery | India Packers and Movers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <style>
        :root { --gal-yellow: #FFB118; --gal-red: #FB0E0C; --gal-dark: #121212; }
        
        .gallery-page-main { overflow-x: hidden; background-color: #fff; font-family: 'Plus Jakarta Sans', sans-serif; }

        /* --- HERO SECTION (Matches About/Services) --- */
        .gallery-hero-section {
            height: 50vh;
            background: linear-gradient(rgba(18, 18, 18, 0.8), rgba(18, 18, 18, 0.8)), 
                        url('https://images.unsplash.com/photo-1578575437130-527eed3abbec?w=1200&q=80');
            background-size: cover; background-position: center;
            display: flex; flex-direction: column; justify-content: center; align-items: center; color: #fff;
        }
        .gallery-breadcrumb { font-weight: 800; color: var(--gal-yellow); letter-spacing: 2px; text-transform: uppercase; }
        .gallery-hero-title { font-size: calc(1.8rem + 2vw); font-weight: 900; }

        /* --- GRID DESIGN --- */
        .photo-grid-section { 
            padding: 80px 0; 
            background-image: radial-gradient(#e5e7eb 1.5px, transparent 1.5px);
            background-size: 30px 30px;
        }
        .gal-img-wrapper { 
            border-radius: 20px; overflow: hidden; height: 300px; 
            border: 6px solid #fff; box-shadow: 0 10px 20px rgba(0,0,0,0.05);
            transition: 0.4s ease; cursor: pointer;
        }
        .gal-img-wrapper:hover { transform: scale(1.03) translateY(-10px); box-shadow: 0 20px 40px rgba(0,0,0,0.15); }
        .gal-img-wrapper img { width: 100%; height: 100%; object-fit: cover; }
    </style>
</head>
<body>
    <div class="gallery-page-main">
        <?php include 'navbar.php'; ?>

        <section class="gallery-hero-section">
            <div class="container text-center" data-aos="zoom-in">
                <span class="gallery-breadcrumb d-block">HOME > GALLERY</span>
                <h1 class="gallery-hero-title">Our Work in Action</h1>
            </div>
        </section>

        <section class="photo-grid-section">
            <div class="container">
                <div class="row g-4">
                    <?php
                    $res = mysqli_query($conn, "SELECT * FROM gallery ORDER BY id DESC");
                    while($row = mysqli_fetch_assoc($res)) {
                    ?>
                    <div class="col-lg-4 col-md-6" data-aos="fade-up">
                        <div class="gal-img-wrapper">
                            <img src="uploads/gallery/<?php echo $row['image_path']; ?>" alt="India Packers and Movers Shifting">
                        </div>
                    </div>
                    <?php } ?>
                </div>
            </div>
        </section>

        <?php include 'footer.php'; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>AOS.init({ duration: 1000, once: true });</script>
</body>
</html>
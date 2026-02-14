<?php 
include('config/db.php');
$id = (int)$_GET['id'];

// Comprehensive data retrieval from services table
$query = mysqli_query($conn, "SELECT `id`, `service_name`, `short_desc`, `long_desc`, `speciality`, `rate`, `duration`, `images`, `created_at` FROM `services` WHERE id = $id");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Service record not found.");
}

$images = json_decode($data['images'], true) ?: [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $data['service_name']; ?> | Professional Logistics</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <style>
        :root {
            --sdc-primary: #FB0E0C;
            --sdc-accent: #FFB118;
            --sdc-dark: #111827;
            --sdc-gray: #4B5563;
            --sdc-bg-light: #F9FAFB;
            --sdc-blue-tint: #eef2ff;
            --sdc-green-tint: #f0fdf4;
            --sdc-gold-tint: #fffbeb;
        }

        #service-details-main-container {
            font-family: 'Inter', sans-serif;
            color: var(--sdc-dark);
            line-height: 1.6;
            margin: 0;
            padding: 0;
        }

        /* Hero Section - Fixed at 50vh */
        .sdc-hero-wrapper {
            height: 50vh;
            background: var(--sdc-dark);
            background-image: url('https://www.transparenttextures.com/patterns/carbon-fibre.png');
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            position: relative;
            padding: 0 15px;
            border-bottom: 4px solid var(--sdc-primary);
        }

        .sdc-hero-content {
            max-width: 800px;
        }

        .sdc-hero-badge {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--sdc-accent);
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            margin-bottom: 0.5rem;
            display: block;
        }

        .sdc-hero-h1 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #FFFFFF;
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 1rem;
        }

        .sdc-hero-p {
            color: #9CA3AF;
            font-size: 0.95rem;
            margin-bottom: 0;
        }

        /* Content Section */
        .sdc-info-section {
            padding: 50px 0;
            background: #ffffff;
        }

        .sdc-main-card {
            background: #FFFFFF;
            border-radius: 12px;
            border: 1px solid #E5E7EB;
            padding: 35px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.03);
        }

        /* Meta Grid with Color Combinations */
        .sdc-meta-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 35px;
        }

        .sdc-meta-item {
            padding: 20px;
            border-radius: 10px;
            border-left: 4px solid transparent;
            transition: transform 0.2s ease;
        }

        .sdc-meta-item:hover { transform: translateY(-3px); }

        .sdc-meta-item.rate-box { background: var(--sdc-green-tint); border-color: #22c55e; }
        .sdc-meta-item.time-box { background: var(--sdc-blue-tint); border-color: #6366f1; }
        .sdc-meta-item.ref-box { background: var(--sdc-gold-tint); border-color: var(--sdc-accent); }

        .sdc-meta-label {
            font-size: 0.65rem;
            color: var(--sdc-gray);
            font-weight: 800;
            text-transform: uppercase;
            display: block;
            margin-bottom: 5px;
            letter-spacing: 0.5px;
        }

        .sdc-meta-value {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--sdc-dark);
        }

        .sdc-body-text {
            font-size: 0.95rem;
            color: #374151;
            margin-bottom: 30px;
            white-space: pre-line;
        }

        .sdc-tag-container {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 30px;
        }

        .sdc-tag-pill {
            background: #fff;
            border: 1px solid #D1D5DB;
            color: var(--sdc-dark);
            padding: 5px 15px;
            border-radius: 4px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        /* Gallery Section */
        .sdc-gallery-section {
            padding-bottom: 80px;
        }

        .sdc-section-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 1.3rem;
            font-weight: 800;
            margin-bottom: 25px;
            position: relative;
            padding-bottom: 10px;
        }

        .sdc-section-title::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 35px;
            height: 3px;
            background: var(--sdc-primary);
        }

        .sdc-gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }

        .sdc-img-wrapper {
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid #eee;
        }

        .sdc-img-wrapper img {
            width: 100%;
            height: 260px;
            object-fit: cover;
            display: block;
            transition: 0.3s ease;
        }

        .sdc-img-wrapper:hover img { transform: scale(1.04); }

        .sdc-btn-action {
            background: var(--sdc-primary);
            color: #fff;
            padding: 12px 35px;
            border-radius: 6px;
            font-weight: 700;
            text-decoration: none;
            display: inline-block;
            transition: 0.3s;
            border: none;
        }

        .sdc-btn-action:hover { background: var(--sdc-dark); color: #fff; }

        @media (max-width: 768px) {
            .sdc-hero-wrapper { height: 40vh; }
            .sdc-hero-h1 { font-size: 1.6rem; }
            .sdc-meta-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body id="service-details-main-container">

<?php include('navbar.php'); ?>

<header class="sdc-hero-wrapper">
    <div class="sdc-hero-content">
        <span class="sdc-hero-badge">Verified Service Specialist</span>
        <h1 class="sdc-hero-h1"><?php echo $data['service_name']; ?></h1>
        <p class="sdc-hero-p">
            <?php echo $data['short_desc'] ?: "Reliable, professional, and efficient logistics solutions tailored for you."; ?>
        </p>
    </div>
</header>

<main class="container sdc-info-section">
    <div class="row justify-content-center">
        <div class="col-lg-11">
            <div class="sdc-main-card">
                <div class="sdc-meta-grid">
                    <div class="sdc-meta-item rate-box">
                        <span class="sdc-meta-label"><i class="fas fa-indian-rupee-sign me-1"></i> Estimated Rate</span>
                        <div class="sdc-meta-value"><?php echo $data['rate'] ?: 'On Quotation'; ?></div>
                    </div>
                    <div class="sdc-meta-item time-box">
                        <span class="sdc-meta-label"><i class="fas fa-clock me-1"></i> Service Time</span>
                        <div class="sdc-meta-value"><?php echo $data['duration'] ?: '24 - 48 Hours'; ?></div>
                    </div>
                    <div class="sdc-meta-item ref-box">
                        <span class="sdc-meta-label"><i class="fas fa-hashtag me-1"></i> Reference ID</span>
                        <div class="sdc-meta-value">SRV-<?php echo $data['id']; ?></div>
                    </div>
                    <div class="d-flex align-items-center justify-content-lg-end">
                        <a href="enquiry.php" class="sdc-btn-action">Get Quote</a>
                    </div>
                </div>

                <div class="row g-4">
                    <div class="col-md-7">
                        <h2 class="sdc-section-title">Service Description</h2>
                        <div class="sdc-body-text">
                            <?php echo nl2br($data['long_desc']); ?>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <h2 class="sdc-section-title">Specialities</h2>
                        <div class="sdc-tag-container">
                            <?php 
                            $specs = explode(',', $data['speciality']);
                            foreach($specs as $s) { 
                                if(trim($s)) echo "<span class='sdc-tag-pill'><i class='fas fa-check text-danger me-2'></i>".trim($s)."</span>"; 
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<section class="container sdc-gallery-section">
    <h2 class="sdc-section-title">Service Visuals</h2>
    <div class="sdc-gallery-grid">
        <?php if(!empty($images)): ?>
            <?php foreach($images as $img): ?>
                <div class="sdc-img-wrapper">
                    <img src="uploads/service-image/<?php echo $img; ?>" alt="Work Performance" loading="lazy">
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-muted">No images found for this service.</p>
        <?php endif; ?>
    </div>
</section>

<?php include('footer.php'); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
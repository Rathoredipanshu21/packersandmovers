<?php 
include('../config/db.php'); 

// Fetch Live Stats from existing tables
$service_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM services"))['total'];
$gallery_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM gallery"))['total'];
$inquiry_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM contact_inquiries"))['total'];
$pending_reviews = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM reviews WHERE status = 'pending'"))['total'];
$approved_reviews = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM reviews WHERE status = 'approved'"))['total'];

// Data for Chart Visualization
$chart_labels = ['Services', 'Gallery', 'Leads', 'Reviews'];
$chart_values = [$service_count, $gallery_count, $inquiry_count, $approved_reviews];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | India Packer and Movers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root {
            --ipm-dark: #121212;
            --ipm-yellow: #FFB118;
            --ipm-red: #FB0E0C;
        }
        body { 
            background: #f8fafc; 
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-image: radial-gradient(#e2e8f0 1.5px, transparent 1.5px);
            background-size: 30px 30px;
        }
        
        /* Unique Stats Card */
        .stat-card {
            background: #fff;
            border: none;
            border-radius: 24px;
            padding: 30px;
            transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 10px 30px rgba(0,0,0,0.02);
            border: 1px solid #f1f5f9;
        }
        .stat-card:hover {
            transform: translateY(-12px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
            border-color: var(--ipm-yellow);
        }
        .icon-circle {
            width: 60px; height: 60px; border-radius: 18px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.6rem; margin-bottom: 20px;
        }
        
        .chart-box {
            background: #fff;
            border-radius: 24px;
            padding: 30px;
            border: 1px solid #f1f5f9;
            box-shadow: 0 10px 30px rgba(0,0,0,0.02);
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row mb-5 align-items-center" data-aos="fade-down">
        <div class="col-md-8">
            <h1 class="fw-black mb-1">Business <span style="color:var(--ipm-red)">Dashboard</span></h1>
            <p class="text-muted">Real-time stats for India Packer and Mover.</p>
        </div>
        <div class="col-md-4 text-md-end">
            <div class="bg-white shadow-sm p-3 rounded-4 d-inline-block">
                <i class="fas fa-calendar-check text-warning me-2"></i> <?php echo date('l, d M Y'); ?>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
            <div class="stat-card">
                <div class="icon-circle" style="background: rgba(251, 14, 12, 0.05); color: var(--ipm-red);">
                    <i class="fas fa-truck-loading"></i>
                </div>
                <h2 class="fw-black mb-1"><?php echo $service_count; ?></h2>
                <p class="text-muted small fw-bold text-uppercase mb-0">Services</p>
            </div>
        </div>
        <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
            <div class="stat-card">
                <div class="icon-circle" style="background: rgba(255, 177, 24, 0.05); color: var(--ipm-yellow);">
                    <i class="fas fa-headset"></i>
                </div>
                <h2 class="fw-black mb-1"><?php echo $inquiry_count; ?></h2>
                <p class="text-muted small fw-bold text-uppercase mb-0">Inquiries</p>
            </div>
        </div>
        <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
            <div class="stat-card">
                <div class="icon-circle" style="background: rgba(18, 18, 18, 0.05); color: var(--ipm-dark);">
                    <i class="fas fa-star"></i>
                </div>
                <h2 class="fw-black mb-1"><?php echo $pending_reviews; ?></h2>
                <p class="text-muted small fw-bold text-uppercase mb-0">Pending Reviews</p>
            </div>
        </div>
        <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
            <div class="stat-card">
                <div class="icon-circle" style="background: rgba(13, 110, 253, 0.05); color: #0d6efd;">
                    <i class="fas fa-images"></i>
                </div>
                <h2 class="fw-black mb-1"><?php echo $gallery_count; ?></h2>
                <p class="text-muted small fw-bold text-uppercase mb-0">Gallery</p>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8" data-aos="fade-right">
            <div class="chart-box">
                <h5 class="fw-bold mb-4">Operations Growth</h5>
                <canvas id="barChart" height="150"></canvas>
            </div>
        </div>
        <div class="col-lg-4" data-aos="fade-left">
            <div class="chart-box text-center">
                <h5 class="fw-bold mb-4">Review Status</h5>
                <canvas id="doughnutChart"></canvas>
            </div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ duration: 1000, once: true });

    // Bar Chart
    new Chart(document.getElementById('barChart'), {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($chart_labels); ?>,
            datasets: [{
                data: <?php echo json_encode($chart_values); ?>,
                backgroundColor: ['#FB0E0C', '#FFB118', '#121212', '#0d6efd'],
                borderRadius: 10,
                barThickness: 35
            }]
        },
        options: {
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, grid: { display: false } }, x: { grid: { display: false } } }
        }
    });

    // Doughnut Chart
    new Chart(document.getElementById('doughnutChart'), {
        type: 'doughnut',
        data: {
            labels: ['Approved', 'Pending'],
            datasets: [{
                data: [<?php echo $approved_reviews; ?>, <?php echo $pending_reviews; ?>],
                backgroundColor: ['#198754', '#FFB118'],
                borderWidth: 0,
                cutout: '75%'
            }]
        },
        options: {
            plugins: { legend: { position: 'bottom' } }
        }
    });
</script>
</body>
</html>
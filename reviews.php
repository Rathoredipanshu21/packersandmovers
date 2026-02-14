<?php 
include('config/db.php'); 
$msg = "";

if(isset($_POST['submit_review'])) {
    $order_id = mysqli_real_escape_string($conn, $_POST['order_id']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $rating = (int)$_POST['rating'];
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    $sql = "INSERT INTO reviews (order_id, customer_name, rating, message, status) 
            VALUES ('$order_id', '$name', $rating, '$message', 'pending')";
    
    if(mysqli_query($conn, $sql)) {
        $msg = "Review submitted! It will appear once approved by our team.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Customer Reviews | India Packers and Movers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        :root { --rev-yellow: #FFB118; --rev-red: #FB0E0C; --rev-dark: #121212; }
        .rev-hero { height: 45vh; background: linear-gradient(rgba(18,18,18,0.8), rgba(18,18,18,0.8)), url('https://images.unsplash.com/photo-1521791136064-7986c2920216?w=1200&q=80'); background-size: cover; background-position: center; display: flex; flex-direction: column; justify-content: center; align-items: center; color: #fff; }
        .rev-breadcrumb { font-weight: 800; color: var(--rev-yellow); letter-spacing: 2px; }
        .rev-card { border-radius: 20px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.05); transition: 0.3s; background: #fff; }
        .star-rating { color: var(--rev-yellow); }
        .form-section { background-image: radial-gradient(#e5e7eb 1.5px, transparent 1.5px); background-size: 30px 30px; }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <section class="rev-hero">
        <div class="container text-center" data-aos="zoom-in">
            <span class="rev-breadcrumb">HOME > REVIEWS</span>
            <h1 class="display-4 fw-black">What Our Clients Say</h1>
        </div>
    </section>

    <div class="form-section py-5">
        <div class="container">
            <?php if($msg): ?>
                <div class="alert alert-success rounded-4 mb-4"><?php echo $msg; ?></div>
            <?php endif; ?>

            <div class="row g-5">
                <div class="col-lg-5" data-aos="fade-right">
                    <div class="card rev-card p-4">
                        <h3 class="fw-bold mb-4">Write a <span style="color:var(--rev-red)">Review</span></h3>
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Order / Delivery ID *</label>
                                <input type="text" name="order_id" class="form-control rounded-3" placeholder="e.g. IPM-2026-001" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Your Name</label>
                                <input type="text" name="name" class="form-control rounded-3" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Star Rating</label>
                                <select name="rating" class="form-select rounded-3">
                                    <option value="5">⭐⭐⭐⭐⭐ (Excellent)</option>
                                    <option value="4">⭐⭐⭐⭐ (Good)</option>
                                    <option value="3">⭐⭐⭐ (Average)</option>
                                    <option value="2">⭐⭐ (Poor)</option>
                                    <option value="1">⭐ (Terrible)</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Experience Message</label>
                                <textarea name="message" class="form-control rounded-3" rows="4" required></textarea>
                            </div>
                            <button type="submit" name="submit_review" class="btn btn-dark w-100 py-3 fw-bold rounded-3">SUBMIT FOR APPROVAL</button>
                        </form>
                    </div>
                </div>

                <div class="col-lg-7" data-aos="fade-left">
                    <h3 class="fw-black mb-4">Trusted by <span style="color:var(--rev-yellow)">Thousands</span></h3>
                    <?php
                    $res = mysqli_query($conn, "SELECT * FROM reviews WHERE status = 'approved' ORDER BY id DESC");
                    while($row = mysqli_fetch_assoc($res)) {
                    ?>
                    <div class="card rev-card p-4 mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h5 class="fw-bold mb-0"><?php echo $row['customer_name']; ?></h5>
                            <div class="star-rating">
                                <?php for($i=1; $i<=5; $i++) {
                                    echo ($i <= $row['rating']) ? '<i class="fas fa-star"></i>' : '<i class="far fa-star"></i>';
                                } ?>
                            </div>
                        </div>
                        <p class="text-muted small italic mb-0">"<?php echo $row['message']; ?>"</p>
                        <hr class="my-2 opacity-10">
                        <small class="text-uppercase fw-bold text-success" style="font-size: 10px;">Order ID: <?php echo $row['order_id']; ?></small>
                    </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>AOS.init({ duration: 1000, once: true });</script>
</body>
</html>
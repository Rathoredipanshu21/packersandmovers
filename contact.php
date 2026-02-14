<?php 
include('config/db.php'); 
$success_msg = "";

if(isset($_POST['send_message'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    $sql = "INSERT INTO contact_inquiries (name, email, phone, subject, message) VALUES ('$name', '$email', '$phone', '$subject', '$message')";
    if(mysqli_query($conn, $sql)) {
        $success_msg = "Thank you! We have received your message and will get back to you soon.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Us | India Packers and Movers Dhanbad</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        :root { --cnt-yellow: #FFB118; --cnt-red: #FB0E0C; --cnt-dark: #121212; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #fff; }
        
        .contact-hero {
            height: 45vh;
            background: linear-gradient(rgba(18, 18, 18, 0.8), rgba(18, 18, 18, 0.8)), url('https://images.unsplash.com/photo-1534536281715-e28d76689b4d?w=1200&q=80');
            background-size: cover; background-position: center;
            display: flex; flex-direction: column; justify-content: center; align-items: center; color: #fff;
        }
        .contact-breadcrumb { font-weight: 800; color: var(--cnt-yellow); letter-spacing: 2px; }
        
        .contact-card { background: #fff; border-radius: 20px; box-shadow: 0 15px 40px rgba(0,0,0,0.05); border: 1px solid #eee; padding: 30px; }
        .branch-box { border-left: 4px solid var(--cnt-yellow); padding-left: 20px; margin-bottom: 30px; }
        .icon-circle { width: 50px; height: 50px; background: rgba(251, 14, 12, 0.1); color: var(--cnt-red); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; margin-bottom: 15px; }
        
        .form-control { border-radius: 12px; padding: 12px; border: 1px solid #ddd; }
        .form-control:focus { border-color: var(--cnt-yellow); box-shadow: none; }
        .btn-submit { background: var(--cnt-dark); color: #fff; padding: 15px; border-radius: 12px; font-weight: 700; border: none; transition: 0.3s; }
        .btn-submit:hover { background: var(--cnt-red); transform: translateY(-3px); }
        
        .map-container iframe { width: 100%; height: 450px; border-radius: 20px; border: 0; filter: grayscale(0.2); }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <section class="contact-hero">
        <div class="container text-center" data-aos="zoom-in">
            <span class="contact-breadcrumb d-block">HOME > CONTACT</span>
            <h1 class="display-4 fw-black">Connect With Us</h1>
        </div>
    </section>

    <section class="py-5" style="background-image: radial-gradient(#e5e7eb 1px, transparent 1px); background-size: 30px 30px;">
        <div class="container">
            <?php if($success_msg): ?>
                <div class="alert alert-success alert-dismissible fade show rounded-4 p-4 mb-5 shadow-sm border-0" role="alert">
                    <i class="fas fa-check-circle me-2"></i> <?php echo $success_msg; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="row g-5">
                <div class="col-lg-5" data-aos="fade-right">
                    <h2 class="fw-black mb-4">Our <span style="color:var(--cnt-red)">Network</span></h2>
                    
                    <div class="branch-box">
                        <h5 class="fw-bold mb-1">Dhanbad (Head Office)</h5>
                        <p class="small text-muted mb-2">Madhav Apartment, Shop No- 10/12, Hirapur, Dhanbad, Jharkhand 826001</p>
                        <p class="small mb-0"><i class="fas fa-phone-alt me-2 text-danger"></i> +91 93868 99955, +91 77819 99993</p>
                        <p class="small mb-0"><i class="fas fa-envelope me-2 text-danger"></i> salesipmindia@gmail.com</p>
                    </div>

                    <div class="branch-box" style="border-color: var(--cnt-dark);">
                        <h5 class="fw-bold mb-1">Delhi Branch</h5>
                        <p class="small text-muted mb-1">505, KLJ Tower, Netaji Subhash Place, Pitampura, New Delhi – 110034</p>
                        <p class="small mb-0"><i class="fas fa-phone-alt me-2"></i> +91 89691 11119, +91 83779 62492</p>
                    </div>

                    <div class="branch-box" style="border-color: var(--cnt-dark);">
                        <h5 class="fw-bold mb-1">Pune Branch</h5>
                        <p class="small text-muted mb-1">Office No. 202, Bramha Majestic, NIBM Road, Pune – 411048</p>
                        <p class="small mb-0"><i class="fas fa-phone-alt me-2"></i> +91 74481 97073, +91 98111 45511</p>
                    </div>
                </div>

                <div class="col-lg-7" data-aos="fade-left">
                    <div class="contact-card">
                        <form method="POST">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Full Name</label>
                                    <input type="text" name="name" class="form-control" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Phone Number</label>
                                    <input type="text" name="phone" class="form-control" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-bold">Email Address</label>
                                    <input type="email" name="email" class="form-control" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-bold">Subject</label>
                                    <input type="text" name="subject" class="form-control">
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-bold">Your Message</label>
                                    <textarea name="message" class="form-control" rows="4" required></textarea>
                                </div>
                                <div class="col-12 pt-2">
                                    <button type="submit" name="send_message" class="btn-submit w-100">SEND MESSAGE <i class="fas fa-paper-plane ms-2"></i></button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="pb-5">
        <div class="container" data-aos="fade-up">
            <div class="map-container">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3650.158564253303!2d86.4361254!3d23.8129757!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39f6bb70f5904d13%3A0x899808386341d1a6!2sMadhav%20Apartment!5e0!3m2!1sen!2sin!4v1700000000000" allowfullscreen="" loading="lazy"></iframe>
            </div>
        </div>
    </section>

    <?php include 'footer.php'; ?>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>AOS.init({ duration: 1000, once: true });</script>
</body>
</html>
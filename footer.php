<?php
// Business Details for India Packer and Movers
$email = 'info@indiapackermover.com';
$phone_primary = '9876543210';
$phone_secondary = '9123456789';
$address_main = 'Dhanbad, Jharkhand, India';
$tagline = 'Moving Every Corner of India';

// Navigation Items
$footer_nav = [
    'Home' => 'index',
    'About' => 'about',
    'Services' => 'services',
    'Gallery' => 'gallery',
    'Contact Us' => 'contact'
];

// Major Service Locations
$footer_locations = [
    "Dhanbad", "Ranchi", "Delhi", "Mumbai", "Bangalore", "Pune", 
    "Chennai", "Hyderabad", "Ahmedabad", "Kolkata", "Patna", "Lucknow",
    "Gurgaon", "Noida", "Ghaziabad", "Bhopal", "Indore", "Jaipur"
];
?>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>
    #ipm-custom-footer {
        font-family: 'Poppins', sans-serif;
        background-color: #0f0f0f;
        color: #d1d5db;
        --f-red: #FB0E0C;
        --f-yellow: #FFB118;
        padding-top: 40px;
        padding-bottom: 20px;
    }

    #ipm-custom-footer a {
        text-decoration: none !important;
        transition: 0.3s ease;
    }

    .f-gradient-line {
        height: 3px;
        background: linear-gradient(to right, var(--f-red), var(--f-yellow), var(--f-red));
    }

    .f-heading {
        color: #ffffff;
        font-weight: 700;
        margin-bottom: 15px;
        font-size: 15px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    /* Links & Locations */
    .f-link-item {
        color: #9ca3af;
        font-size: 12.5px;
        display: inline-block;
        padding: 3px 0;
    }

    .f-link-item:hover {
        color: var(--f-yellow);
        transform: translateX(3px);
    }

    .location-tag {
        color: #9ca3af;
        font-size: 11.5px;
        text-decoration: none;
        display: inline-block;
        margin-right: 12px;
        margin-bottom: 5px;
    }

    .location-tag:hover {
        color: var(--f-yellow);
    }

    /* Contact & Socials */
    .f-social-icon {
        width: 30px;
        height: 30px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: rgba(255,255,255,0.05);
        border-radius: 6px;
        color: #fff;
        margin-right: 6px;
        font-size: 13px;
    }

    .f-social-icon:hover {
        background: var(--f-red);
        transform: translateY(-2px);
    }

    .f-contact-icon {
        width: 16px;
        color: var(--f-yellow);
    }

    .f-copyright-row {
        padding-top: 20px;
        margin-top: 30px;
        border-top: 1px solid rgba(255,255,255,0.1);
        font-size: 12px;
    }
</style>

<div class="f-gradient-line"></div>

<footer id="ipm-custom-footer">
    <div class="container">
        <div class="row g-4">
            
            <div class="col-lg-3 col-md-6">
                <div class="mb-3">
                    <h6 class="text-white fw-bold mb-0">INDIA <span style="color:var(--f-yellow)">PACKER & MOVERS</span></h6>
                    <small class="text-muted" style="font-size: 10px;">Est. 2009</small>
                </div>
                <p class="small opacity-75 mb-3" style="font-size: 12.5px;">
                    "<?php echo $tagline; ?>" - Premium relocation services ensuring 100% safety and professionalism across the nation.
                </p>
                <div class="d-flex">
                    <a href="#" class="f-social-icon"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://wa.me/91<?php echo $phone_primary; ?>" class="f-social-icon"><i class="fab fa-whatsapp"></i></a>
                    <a href="#" class="f-social-icon"><i class="fab fa-instagram"></i></a>
                </div>
            </div>

            <div class="col-lg-2 col-md-6">
                <h6 class="f-heading">Navigation</h6>
                <div class="d-flex flex-column">
                    <?php foreach($footer_nav as $name => $link): ?>
                        <a href="<?php echo $link; ?>.php" class="f-link-item">
                            <i class="fas fa-angle-right me-2 text-danger" style="font-size: 10px;"></i><?php echo $name; ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <h6 class="f-heading">Our Service Locations</h6>
                <div class="row g-0">
                    <?php foreach($footer_locations as $loc): ?>
                        <div class="col-4">
                            <a href="#" class="location-tag">• <?php echo $loc; ?></a>
                        </div>
                    <?php endforeach; ?>
                </div>
                <p class="mt-2 mb-0" style="font-size: 10px; color: #6b7280;">Operating across 1500+ vehicle routes nationwide.</p>
            </div>

            <div class="col-lg-3 col-md-6">
                <h6 class="f-heading">Head Office</h6>
                <div class="d-flex mb-2 small align-items-start">
                    <i class="fas fa-map-marker-alt f-contact-icon mt-1"></i>
                    <span class="ms-2" style="font-size: 12.5px;"><?php echo $address_main; ?></span>
                </div>
                <div class="d-flex mb-2 small align-items-center">
                    <i class="fas fa-phone-alt f-contact-icon"></i>
                    <a href="tel:<?php echo $phone_primary; ?>" class="text-white ms-2">+91 <?php echo $phone_primary; ?></a>
                </div>
                <div class="d-flex small align-items-center">
                    <i class="fas fa-envelope f-contact-icon"></i>
                    <a href="mailto:<?php echo $email; ?>" class="text-white ms-2"><?php echo $email; ?></a>
                </div>
            </div>

        </div>

        <div class="f-copyright-row d-flex flex-column flex-md-row justify-content-between align-items-center text-center">
            <p class="mb-0 text-muted">
                &copy; <?php echo date("Y"); ?> <span class="text-white fw-bold">INDIA PACKER AND MOVERS</span>. All Rights Reserved.
            </p>
            <p class="mb-0 mt-2 mt-md-0" style="color: #9ca3af;">
                Developed and Designed with <i class="fas fa-heart text-danger"></i> by 
                <a href="https://www.systaio.com" target="_blank" class="text-warning fw-bold">Systaio Technologies</a>
            </p>
        </div>
    </div>
</footer>
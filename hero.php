<?php include('config/db.php'); ?>

<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>
    :root {
        --brand-yellow: #FFB118;
        --brand-red: #FB0E0C;
        --brand-dark: #1a1a1a;
    }

    /* Desktop Height: 70vh */
    .hero-carousel-section, 
    .hero-slide-item {
        height: 70vh !important;
        min-height: 500px;
        width: 100%;
        background-color: var(--brand-dark);
    }

    .hero-slide-item {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
    }

    /* Split Layout: Image on Right */
    .hero-image-container {
        position: absolute;
        right: 0;
        top: 0;
        width: 60%; 
        height: 100%;
        z-index: 1;
        clip-path: polygon(15% 0%, 100% 0%, 100% 100%, 0% 100%); 
    }

    .hero-image-container img {
        width: 100%;
        height: 100%;
        object-fit: cover; 
        object-position: center;
    }

    .hero-image-container::after {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(to right, var(--brand-dark) 0%, transparent 50%);
    }

    .hero-content-wrapper {
        position: relative;
        z-index: 10;
        width: 100%;
    }

    .slide-heading {
        color: #fff;
        line-height: 1.2;
        text-transform: capitalize; 
        text-shadow: 2px 2px 10px rgba(0,0,0,0.5);
    }

    /* Button Styling */
    .btn-primary {
        background: var(--brand-yellow);
        color: #000;
        padding: 15px 35px;
        font-weight: 800;
        border-radius: 5px;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        border: 2px solid var(--brand-yellow);
        text-decoration: none;
    }

    .btn-secondary {
        background: transparent;
        color: #fff;
        padding: 15px 35px;
        font-weight: 800;
        border-radius: 5px;
        border: 2px solid #fff;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        text-decoration: none;
    }

    .btn-primary:hover { background: var(--brand-red); border-color: var(--brand-red); color: #fff; transform: translateY(-3px); }
    .btn-secondary:hover { background: #fff; color: #000; transform: translateY(-3px); }

    .owl-dots {
        position: absolute;
        bottom: 20px;
        left: 50px;
        z-index: 20;
    }
    .owl-theme .owl-dots .owl-dot span {
        width: 30px;
        height: 4px;
        border-radius: 0;
        background: rgba(255,255,255,0.3);
    }
    .owl-theme .owl-dots .owl-dot.active span {
        background: var(--brand-yellow);
    }

    /* --- Phone Responsive Adjustments --- */
    @media (max-width: 768px) {
        .hero-carousel-section, 
        .hero-slide-item {
            height: 70vh !important;
            min-height: 400px;
        }

        .hero-image-container {
            width: 100%;
            clip-path: none;
            opacity: 0.4; 
        }

        .slide-heading { 
            font-size: 1.6rem !important; 
            margin-bottom: 8px !important;
        }

        .hero-slide-item p {
            font-size: 0.85rem !important;
            margin-bottom: 15px !important;
        }

        /* Group Styling: Column Stack with Bottom Distance */
        .hero-btn-group {
            flex-direction: column !important;
            gap: 12px !important;
            align-items: center; 
            margin-bottom: 45px !important; 
        }

        /* Smaller Width & Half Padding with Icons */
        .btn-primary, .btn-secondary {
            padding: 8px 12px !important; 
            font-size: 13px !important;
            width: 60% !important; 
            justify-content: center;
            border-width: 1.5px !important;
        }

        .owl-dots { 
            left: 0; 
            width: 100%; 
            text-align: center; 
            bottom: 8px; 
        }
    }
</style>

<section class="hero-carousel-section">
    <div class="owl-carousel owl-theme main-hero-slider">
        <?php
        $hero_query = mysqli_query($conn, "SELECT * FROM hero_banners ORDER BY id DESC");
        while($hero = mysqli_fetch_assoc($hero_query)){
        ?>
        <div class="hero-slide-item">
            <div class="hero-image-container">
                <img src="uploads/hero-banner/<?php echo $hero['image_path']; ?>" alt="India Packers and Movers">
            </div>
            
            <div class="hero-content-wrapper">
                <div class="container mx-auto px-6">
                    <div class="max-w-2xl text-center lg:text-left">
                        <h2 class="slide-heading text-4xl lg:text-6xl font-extrabold mb-4" data-aos="fade-right">
                            <?php echo htmlspecialchars($hero['heading']); ?>
                        </h2>
                        
                        <p class="text-gray-200 text-lg lg:text-xl mb-8 border-l-0 lg:border-l-4 border-[#FFB118] pl-0 lg:pl-5" data-aos="fade-right" data-aos-delay="200">
                            <?php echo htmlspecialchars($hero['description']); ?>
                        </p>

                        <div class="hero-btn-group flex flex-row gap-4" data-aos="fade-up" data-aos-delay="400">
                            <a href="enquiry.php" class="btn-primary">
                                Book Now <i class="fa-solid fa-truck-fast ml-2"></i>
                            </a>
                            <a href="services.php" class="btn-secondary">
                                Services <i class="fa-solid fa-arrow-right ml-2"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>
</section>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<script>
    $(document).ready(function(){
        AOS.init({ duration: 1000, once: true });

        $('.main-hero-slider').owlCarousel({
            items: 1,
            loop: true,
            autoplay: true,
            autoplayTimeout: 6000,
            animateOut: 'fadeOut',
            dots: true,
            nav: false,
            onTranslated: function() {
                $('.slide-heading, .btn-primary, .btn-secondary').removeClass('aos-animate');
                setTimeout(function() {
                    $('.slide-heading, .btn-primary, .btn-secondary').addClass('aos-animate');
                }, 100);
            }
        });
    });
</script>
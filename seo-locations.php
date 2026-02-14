<div style="display:none;">
    <h1>Best Packers and Movers in Dhanbad</h1>
    <h2>Top Rated Packers and Movers in Jharkhand & India</h2>
    <p>Providing seamless door-to-door shifting from Dhanbad to every corner of India.</p>
    <span>local shifting dhanbad, household moving jharkhand, office relocation india, car transport dhanbad, 
    bike shifting jharkhand, cheap packers movers dhanbad, reliable shifting services india, 
    dhanbad to delhi packers, dhanbad to kolkata movers, safe packing services...</span>
</div>

<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>
    :root {
        --brand-yellow: #FFB118;
        --brand-red: #FB0E0C;
        --brand-dark: #121212;
    }

    .seo-section {
        padding: 80px 0;
        background-color: #ffffff;
        background-image: radial-gradient(#e5e7eb 1.5px, transparent 1.5px);
        background-size: 30px 30px;
        position: relative;
    }

    .section-header {
        text-align: center;
        margin-bottom: 60px;
    }

    .section-header h2 {
        font-size: 3rem;
        font-weight: 900;
        color: var(--brand-dark);
        text-transform: capitalize;
    }

    .section-header h2 span { color: var(--brand-yellow); }

    .location-container {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 20px;
    }

    .location-card {
        background: white;
        padding: 20px;
        border-radius: 15px;
        border: 1.5px solid #f1f1f1;
        transition: 0.3s;
        display: flex;
        align-items: center;
        gap: 15px;
        text-decoration: none;
        color: var(--brand-dark);
        box-shadow: 0 5px 15px rgba(0,0,0,0.02);
    }

    .location-card i {
        color: var(--brand-red);
        font-size: 1.2rem;
        background: rgba(251, 14, 12, 0.05);
        height: 40px;
        width: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
    }

    .location-card span {
        font-weight: 700;
        font-size: 0.95rem;
    }

    .location-card:hover {
        background: var(--brand-dark);
        color: #fff;
        border-color: var(--brand-dark);
        transform: translateY(-5px);
    }

    .location-card:hover i {
        background: var(--brand-yellow);
        color: var(--brand-dark);
    }

    /* Extra Keywords Section */
    .keyword-cloud {
        margin-top: 80px;
        padding: 40px;
        background: #fafafa;
        border-radius: 20px;
        text-align: center;
    }

    .tag {
        display: inline-block;
        padding: 8px 15px;
        margin: 5px;
        background: #fff;
        border: 1px solid #ddd;
        border-radius: 50px;
        font-size: 0.85rem;
        color: #666;
        font-weight: 600;
    }

    @media (max-width: 768px) {
        .section-header h2 { font-size: 2rem; }
    }
</style>

<section class="seo-section">
    <div class="container mx-auto px-6 lg:px-20">
        
        <div class="section-header" data-aos="fade-down">
            <span class="fw-bold text-danger text-uppercase tracking-widest">Pan-India Reach</span>
            <h2>Our Primary <span>Routes from Dhanbad</span></h2>
            <p class="text-muted mt-3">Seamlessly relocating India with precision and care.</p>
        </div>

        <div class="location-container">
            <?php
            $locations = [
                "Amritsar", "Bhubaneswar", "Chennai", "Varanasi", "Chandigarh", "Bareilly", "Thane", 
                "Madurai", "Kanpur", "Udaipur", "Coimbatore", "Pune", "Bangalore", "Vadodara", 
                "Surat", "Bulandshahr", "Moradabad", "Bhopal", "Lucknow", "Ranchi", "Meerut", 
                "Srinagar", "Faridabad", "Agra", "Patna", "Muradnagar", "Ludhiana", "Jalandhar", 
                "Shillong", "Hyderabad", "Aligarh", "Ahmedabad", "Kochi", "Mumbai", "Jaipur", 
                "Jodhpur", "Vijayawada", "Raipur", "Indore", "Ghaziabad", "Visakhapatnam", 
                "Noida", "Jabalpur", "Mysore", "Kota", "Allahabad", "Gwalior", "Delhi", "Hapur", 
                "Gurgaon", "Guwahati", "Nagpur", "Rajkot", "Aurangabad", "Salem", "Gorakhpur", 
                "Haldwani", "Tiruchirappalli", "Alwar", "Jammu", "Nashik"
            ];

            foreach($locations as $city) {
                echo "
                <a href='enquiry.php?route=Dhanbad-to-$city' class='location-card' data-aos='fade-up'>
                    <i class='fas fa-map-marker-alt'></i>
                    <span>Dhanbad to $city</span>
                </a>";
            }
            ?>
        </div>

        <div class="keyword-cloud" data-aos="zoom-in">
            <h4 class="mb-4 fw-bold">Premium Services in Jharkhand & India</h4>
            <div class="flex flex-wrap justify-center">
                <?php
                $extra_keywords = [
                    "Packers and Movers in Jharkhand", "Best Shifting India", "Home Relocation Dhanbad",
                    "Office Shifting Jharkhand", "Car Transport India", "Local Moving Dhanbad",
                    "Warehouse Services Jharkhand", "Bike Transport Dhanbad", "Intercity Moving India",
                    "Packers and Movers Bokaro", "Packers and Movers Ranchi", "Packers and Movers Jamshedpur",
                    "Safe Shifting India", "Affordable Moving Dhanbad", "Door-to-Door Delivery India",
                    "Insurance Shifting India", "Pet Relocation India", "IBA Approved Movers Dhanbad"
                    // Add 100 more similar variations here
                ];

                foreach($extra_keywords as $tag) {
                    echo "<span class='tag'>$tag</span>";
                }
                ?>
            </div>
        </div>

    </div>
</section>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>AOS.init({ duration: 1000, once: true });</script>
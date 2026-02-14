<?php 
include('../config/db.php');

if (!is_dir('../uploads/service-image')) {
    mkdir('../uploads/service-image', 0777, true);
}

// Handle Delete
if(isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM services WHERE id = $id");
    header("Location: manage_services.php");
}

// Handle Form Submission
if(isset($_POST['add_service'])) {
    $name = mysqli_real_escape_string($conn, $_POST['service_name']);
    $short = mysqli_real_escape_string($conn, $_POST['short_desc']);
    $long = mysqli_real_escape_string($conn, $_POST['long_desc']);
    $spec = mysqli_real_escape_string($conn, $_POST['speciality']);
    $rate = mysqli_real_escape_string($conn, $_POST['rate']);
    $dur = mysqli_real_escape_string($conn, $_POST['duration']);
    
    $image_names = [];
    if(!empty($_FILES['images']['name'][0])) {
        foreach($_FILES['images']['tmp_name'] as $key => $tmp_name) {
            $file_name = time() . "_" . $_FILES['images']['name'][$key];
            move_uploaded_file($tmp_name, "../uploads/service-image/" . $file_name);
            $image_names[] = $file_name;
        }
    }
    $images_json = json_encode($image_names);

    $sql = "INSERT INTO services (service_name, short_desc, long_desc, speciality, rate, duration, images) 
            VALUES ('$name', '$short', '$long', '$spec', '$rate', '$dur', '$images_json')";
    mysqli_query($conn, $sql);
    header("Location: manage_services.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Services - Admin Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        :root { 
            --brand-yellow: #FFB118; 
            --brand-red: #FB0E0C; 
            --brand-dark: #121212;
        }
        body { 
            background-color: #f8f9fa; 
            background-image: radial-gradient(#e5e7eb 1.5px, transparent 1.5px);
            background-size: 30px 30px;
            font-family: 'Plus Jakarta Sans', sans-serif; 
        }
        .admin-card { 
            background: white; border: none; border-radius: 20px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.05); overflow: hidden;
        }
        .btn-add { 
            background: var(--brand-dark); color: white; border-radius: 12px; 
            padding: 12px 25px; font-weight: 700; border: none; transition: 0.3s;
        }
        .btn-add:hover { background: var(--brand-yellow); color: var(--brand-dark); }
        
        /* Modal Styling - Dark & Stylish */
        .modal-content { 
            background: var(--brand-dark); color: white; border-radius: 24px; border: 1px solid #333;
            background-image: radial-gradient(rgba(255,255,255,0.05) 1px, transparent 1px);
            background-size: 20px 20px;
        }
        .modal-header { border-bottom: 1px solid #333; padding: 25px; }
        .modal-body { padding: 30px; }
        .form-control { 
            background: rgba(255,255,255,0.05); border: 1px solid #444; color: white; 
            padding: 12px; border-radius: 10px;
        }
        .form-control:focus { background: rgba(255,255,255,0.1); border-color: var(--brand-yellow); color: white; box-shadow: none; }
        .form-label { font-weight: 600; color: var(--brand-yellow); font-size: 0.9rem; }
        
        .publish-btn { 
            background: var(--brand-red); color: white; font-weight: 800; 
            border: none; padding: 15px; border-radius: 12px; width: 100%; transition: 0.3s;
        }
        .publish-btn:hover { background: var(--brand-yellow); color: black; transform: translateY(-3px); }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h2 class="fw-black mb-0">Service <span style="color:var(--brand-red)">Management</span></h2>
            <p class="text-muted">Add or update India Packer and Mover solutions</p>
        </div>
        <button class="btn btn-add shadow" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="fas fa-plus-circle me-2"></i>New Service
        </button>
    </div>

    <div class="row">
        <?php
        $res = mysqli_query($conn, "SELECT * FROM services ORDER BY id DESC");
        while($row = mysqli_fetch_assoc($res)) {
            $imgs = json_decode($row['images']);
            $first_img = !empty($imgs) ? '../uploads/service-image/'.$imgs[0] : '../Assets/logo.png';
        ?>
        <div class="col-md-4 mb-4">
            <div class="admin-card h-100 p-3">
                <img src="<?php echo $first_img; ?>" class="rounded-4 mb-3 w-100" style="height:200px; object-fit:cover;">
                <h5 class="fw-bold"><?php echo $row['service_name']; ?></h5>
                <p class="text-muted small mb-3"><?php echo substr($row['short_desc'], 0, 100); ?>...</p>
                <div class="d-flex justify-content-between">
                    <span class="badge bg-light text-dark py-2 px-3 rounded-pill"><?php echo $row['duration']; ?></span>
                    <a href="?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger rounded-pill" onclick="return confirm('Delete this service?')"><i class="fas fa-trash-alt"></i></a>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>
</div>

<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <form class="modal-content" method="POST" enctype="multipart/form-data">
            <div class="modal-header">
                <h4 class="modal-title fw-bold">Post New <span style="color:var(--brand-yellow)">Moving Service</span></h4>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-4">
                    <div class="col-md-12">
                        <label class="form-label">Service Title</label>
                        <input type="text" name="service_name" class="form-control" placeholder="e.g. Corporate Office Shifting" required>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Short Tagline</label>
                        <textarea name="short_desc" class="form-control" rows="2" placeholder="One line summary for homepage..." required></textarea>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Detailed Description</label>
                        <textarea name="long_desc" class="form-control" rows="4" placeholder="Explain the full process..." required></textarea>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Specialities (Comma separated)</label>
                        <input type="text" name="speciality" class="form-control" placeholder="Bubble Wrap, Insurance, GPS Tracking">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Estimated Rate</label>
                        <input type="text" name="rate" class="form-control" placeholder="e.g. ₹40 / KM">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Typical Duration</label>
                        <input type="text" name="duration" class="form-control" placeholder="e.g. 24 - 48 Hours">
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Gallery Images (Multiple)</label>
                        <input type="file" name="images[]" class="form-control" multiple required>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="submit" name="add_service" class="publish-btn">🚀 PUBLISH SERVICE</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
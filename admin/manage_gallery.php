<?php 
include('../config/db.php');

// Create folder if not exists
if (!is_dir('../uploads/gallery')) {
    mkdir('../uploads/gallery', 0777, true);
}

// Handle Image Upload
if(isset($_POST['upload_gallery'])) {
    if(!empty($_FILES['image']['name'])) {
        $file_name = time() . "_" . $_FILES['image']['name'];
        if(move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/gallery/" . $file_name)) {
            $sql = "INSERT INTO gallery (image_path) VALUES ('$file_name')";
            mysqli_query($conn, $sql);
        }
    }
    header("Location: manage_gallery.php");
    exit();
}

// Handle Delete (Database + Physical File)
if(isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $img_query = mysqli_query($conn, "SELECT image_path FROM gallery WHERE id = $id");
    if($img_data = mysqli_fetch_assoc($img_query)) {
        $full_path = "../uploads/gallery/" . $img_data['image_path'];
        if(file_exists($full_path)) { unlink($full_path); } // Deletes the actual file
        mysqli_query($conn, "DELETE FROM gallery WHERE id = $id");
    }
    header("Location: manage_gallery.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Gallery | Admin Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        :root { --brand-yellow: #FFB118; --brand-red: #FB0E0C; --brand-dark: #121212; }
        body { 
            background-color: #f8f9fa; 
            background-image: radial-gradient(#e5e7eb 1.5px, transparent 1.5px);
            background-size: 30px 30px;
            font-family: 'Plus Jakarta Sans', sans-serif; 
        }
        .btn-add { background: var(--brand-dark); color: white; border-radius: 12px; padding: 12px 25px; font-weight: 700; border: none; transition: 0.3s; }
        .btn-add:hover { background: var(--brand-yellow); color: var(--brand-dark); }
        .gallery-card { border-radius: 20px; overflow: hidden; border: none; box-shadow: 0 10px 25px rgba(0,0,0,0.05); position: relative; }
        .delete-btn { position: absolute; top: 10px; right: 10px; background: var(--brand-red); color: white; border: none; padding: 8px 12px; border-radius: 10px; transition: 0.3s; }
        .delete-btn:hover { transform: scale(1.1); background: #000; }
        
        /* Modal Styling */
        .modal-content { background: var(--brand-dark); color: white; border-radius: 24px; border: 1px solid #333; }
        .form-control { background: rgba(255,255,255,0.05); border: 1px solid #444; color: white; padding: 12px; border-radius: 10px; }
        .form-control:focus { background: rgba(255,255,255,0.1); border-color: var(--brand-yellow); color: white; box-shadow: none; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h2 class="fw-bold mb-0">Photo <span style="color:var(--brand-red)">Gallery</span></h2>
            <p class="text-muted">Manage India Packer and Mover shifting photos</p>
        </div>
        <button class="btn btn-add shadow" data-bs-toggle="modal" data-bs-target="#uploadModal">
            <i class="fas fa-plus-circle me-2"></i>Upload New Image
        </button>
    </div>

    <div class="row g-4">
        <?php
        $res = mysqli_query($conn, "SELECT * FROM gallery ORDER BY id DESC");
        if(!$res) {
            echo "<div class='alert alert-warning'>Table 'gallery' not found. Please run the SQL command.</div>";
        } else {
            while($row = mysqli_fetch_assoc($res)) {
            ?>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="gallery-card shadow-sm h-100">
                    <img src="../uploads/gallery/<?php echo $row['image_path']; ?>" class="w-100" style="height:250px; object-fit:cover;">
                    <a href="?delete=<?php echo $row['id']; ?>" class="delete-btn" onclick="return confirm('Delete this image permanently?')">
                        <i class="fas fa-trash-alt"></i>
                    </a>
                </div>
            </div>
            <?php 
            }
        } 
        ?>
    </div>
</div>

<div class="modal fade" id="uploadModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content shadow-lg" method="POST" enctype="multipart/form-data">
            <div class="modal-header border-0 pb-0">
                <h4 class="modal-title fw-bold">Add To <span style="color:var(--brand-yellow)">Gallery</span></h4>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-4 text-center">
                    <i class="fas fa-cloud-upload-alt fa-3x mb-3 text-muted"></i>
                    <p class="small text-white-50">Upload high-quality images of packing and shifting processes.</p>
                </div>
                <input type="file" name="image" class="form-control mb-4" required>
                <button type="submit" name="upload_gallery" class="btn w-100 py-3 fw-bold" style="background:var(--brand-red); color:white; border-radius:12px;">PUBLISH TO GALLERY</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
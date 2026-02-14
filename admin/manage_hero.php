<?php
include('../config/db.php');

// Handle Delete
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $get_img = mysqli_query($conn, "SELECT image_path FROM hero_banners WHERE id='$id'");
    $img_data = mysqli_fetch_assoc($get_img);
    
    // Check if file exists before unlinking
    if(file_exists("../uploads/hero-banner/".$img_data['image_path'])){
        unlink("../uploads/hero-banner/".$img_data['image_path']); 
    }
    
    mysqli_query($conn, "DELETE FROM hero_banners WHERE id='$id'");
    header("Location: manage_hero.php");
}

// Handle Add Hero
if(isset($_POST['add_hero'])){
    // Corrected function names below
    $heading = mysqli_real_escape_string($conn, $_POST['heading']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    
    $image = $_FILES['hero_image']['name'];
    $tmp_name = $_FILES['hero_image']['tmp_name'];
    $ext = pathinfo($image, PATHINFO_EXTENSION);
    $new_name = "hero_".time().".".$ext;
    
    // Create directory if it doesn't exist
    if (!is_dir("../uploads/hero-banner/")) {
        mkdir("../uploads/hero-banner/", 0777, true);
    }

    if(move_uploaded_file($tmp_name, "../uploads/hero-banner/".$new_name)){
        mysqli_query($conn, "INSERT INTO hero_banners (heading, description, image_path) VALUES ('$heading', '$desc', '$new_name')");
        header("Location: manage_hero.php");
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Hero - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        @keyframes zoomIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }
        .animate-zoomIn { animation: zoomIn 0.3s ease-out; }
    </style>
</head>
<body class="bg-gray-100 font-sans">

    <div class="container mx-auto px-4 py-10">
        <div class="flex flex-col md:flex-row justify-between items-center bg-white p-6 rounded-lg shadow-sm border-l-8 border-[#FB0E0C] mb-8 gap-4">
            <div>
                <h1 class="text-2xl font-black text-gray-800 uppercase tracking-tight">
                    <i class="fa-solid fa-images text-[#FB0E0C] mr-2"></i> Manage Hero Banners
                </h1>
                <p class="text-xs text-gray-400 font-bold uppercase mt-1">Control your website's first impression</p>
            </div>
            <button onclick="toggleModal()" class="bg-[#FFB118] hover:bg-[#FB0E0C] hover:text-white text-black font-black py-3 px-8 rounded-sm transition-all shadow-lg flex items-center gap-2">
                <i class="fa-solid fa-plus-circle"></i> ADD NEW BANNER
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php
            $query = mysqli_query($conn, "SELECT * FROM hero_banners ORDER BY id DESC");
            if(mysqli_num_rows($query) > 0){
                while($row = mysqli_fetch_assoc($query)){
            ?>
            <div class="bg-white rounded-sm overflow-hidden shadow-md border border-gray-100 group">
                <div class="relative h-56 overflow-hidden">
                    <img src="../uploads/hero-banner/<?php echo $row['image_path']; ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-4">
                        <a href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this banner?')" class="bg-white text-red-600 w-12 h-12 rounded-full flex items-center justify-center hover:bg-red-600 hover:text-white transition-all shadow-xl">
                            <i class="fa-solid fa-trash-can"></i>
                        </a>
                    </div>
                </div>
                <div class="p-5">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="font-black text-gray-800 uppercase text-sm truncate w-full">
                            <?php echo $row['heading'] ?: '<span class="text-gray-300 italic">No Heading</span>'; ?>
                        </h3>
                    </div>
                    <p class="text-gray-500 text-xs leading-relaxed h-8 overflow-hidden">
                        <?php echo $row['description'] ?: '<span class="text-gray-300 italic">No Description Provided</span>'; ?>
                    </p>
                </div>
            </div>
            <?php 
                } 
            } else {
                echo '<div class="col-span-full py-20 text-center bg-white rounded-lg border-2 border-dashed border-gray-200">
                        <i class="fa-solid fa-cloud-upload text-5xl text-gray-200 mb-4"></i>
                        <p class="text-gray-400 font-bold uppercase tracking-widest">No Banners Found. Start by adding one!</p>
                      </div>';
            }
            ?>
        </div>
    </div>

    <div id="heroModal" class="fixed inset-0 bg-black/80 hidden flex items-center justify-center z-[9999] px-4 backdrop-blur-sm">
        <div class="bg-white w-full max-w-lg rounded-sm shadow-2xl overflow-hidden animate-zoomIn">
            <div class="bg-[#FB0E0C] p-5 flex justify-between items-center border-b-4 border-[#FFB118]">
                <h2 class="text-white font-black uppercase tracking-widest flex items-center gap-2">
                    <i class="fa-solid fa-file-circle-plus"></i> New Hero Section
                </h2>
                <button onclick="toggleModal()" class="text-white hover:rotate-90 transition-transform duration-300 text-3xl">&times;</button>
            </div>
            
            <form action="" method="POST" enctype="multipart/form-data" class="p-8 space-y-6">
                <div class="relative">
                    <label class="block text-[10px] font-black uppercase text-[#FB0E0C] mb-1">Banner Heading (Optional)</label>
                    <input type="text" name="heading" placeholder="e.g. India's Most Trusted Movers" class="w-full border-b-2 border-gray-200 focus:border-[#FFB118] py-3 outline-none transition-all font-semibold text-gray-700">
                </div>

                <div class="relative">
                    <label class="block text-[10px] font-black uppercase text-[#FB0E0C] mb-1">Sub-Description (Optional)</label>
                    <textarea name="description" rows="3" placeholder="Describe your service briefly..." class="w-full border-b-2 border-gray-200 focus:border-[#FFB118] py-2 outline-none transition-all text-sm text-gray-600 resize-none"></textarea>
                </div>

                <div class="bg-gray-50 p-6 rounded-sm border-2 border-dashed border-gray-200 group hover:border-[#FFB118] transition-colors">
                    <label class="block text-[10px] font-black uppercase text-gray-400 mb-3">Upload Banner Image *</label>
                    <input type="file" name="hero_image" required class="block w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-sm file:border-0 file:text-xs file:font-black file:bg-[#FB0E0C] file:text-white hover:file:bg-black transition-all">
                    <div class="mt-4 flex items-center gap-2">
                        <i class="fa-solid fa-circle-info text-[#FFB118] text-xs"></i>
                        <p class="text-[9px] font-bold text-gray-400 uppercase tracking-tighter">Recommended: 1920 x 850px for best quality</p>
                    </div>
                </div>

                <div class="flex gap-4 pt-4">
                    <button type="submit" name="add_hero" class="flex-1 bg-[#FFB118] text-black font-black py-4 uppercase tracking-widest hover:bg-black hover:text-white transition-all shadow-lg">
                        Publish Now
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleModal() {
            const modal = document.getElementById('heroModal');
            modal.classList.toggle('hidden');
        }

        // Close modal when clicking outside of the content
        window.onclick = function(event) {
            const modal = document.getElementById('heroModal');
            if (event.target == modal) {
                toggleModal();
            }
        }
    </script>
</body>
</html>
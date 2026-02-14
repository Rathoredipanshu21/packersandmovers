<?php
session_start();
include '../config/db.php';

// Handle File Upload & Form (Add & Update) via AJAX
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['ajax_mode'])) {
    $header = $conn->real_escape_string($_POST['header']);
    $description = $conn->real_escape_string($_POST['description']);
    $target_dir = "../uploads/blog/";

    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    if (isset($_POST['update_blog'])) {
        $id = $_POST['blog_id'];
        if (!empty($_FILES["blog_image"]["name"])) {
            // Remove old image
            $res = $conn->query("SELECT image FROM blogs WHERE id = $id");
            $old_img = $res->fetch_assoc()['image'];
            if (file_exists($target_dir . $old_img)) unlink($target_dir . $old_img);

            $image_name = time() . "_" . basename($_FILES["blog_image"]["name"]);
            move_uploaded_file($_FILES["blog_image"]["tmp_name"], $target_dir . $image_name);
            $conn->query("UPDATE blogs SET header='$header', description='$description', image='$image_name' WHERE id=$id");
        } else {
            $conn->query("UPDATE blogs SET header='$header', description='$description' WHERE id=$id");
        }
    } else {
        // Add New Blog
        $image_name = time() . "_" . basename($_FILES["blog_image"]["name"]);
        move_uploaded_file($_FILES["blog_image"]["tmp_name"], $target_dir . $image_name);
        $conn->query("INSERT INTO blogs (header, description, image) VALUES ('$header', '$description', '$image_name')");
    }
    echo "success";
    exit();
}

// Handle Delete Logic
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $res = $conn->query("SELECT image FROM blogs WHERE id = $id");
    if ($row = $res->fetch_assoc()) {
        if (file_exists("../uploads/blog/" . $row['image'])) {
            unlink("../uploads/blog/" . $row['image']);
        }
        $conn->query("DELETE FROM blogs WHERE id = $id");
    }
    header("Location: add_blog.php");
    exit();
}

$blogs = $conn->query("SELECT * FROM blogs ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Blogs - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
    <style>
        body { font-family: 'Poppins', sans-serif; overflow-x: hidden; }
        .bg-royal { background: linear-gradient(135deg, #2563EB 0%, #1E40AF 100%); }
        .modal-overlay { background: rgba(30, 64, 175, 0.4); backdrop-filter: blur(8px); }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #3B72ED; border-radius: 10px; }
        #imagePreview { display: none; width: 100%; height: 200px; object-fit: cover; border-radius: 1rem; margin-top: 1rem; }
    </style>
</head>
<body class="bg-slate-50">

    <div class="container mx-auto px-4 py-12 mt-10">
        <div class="flex flex-col md:flex-row justify-between items-center mb-10 bg-white p-6 rounded-3xl shadow-sm border border-blue-50" data-aos="fade-down">
            <div>
                <h1 class="text-3xl font-bold text-slate-800"><i class="fa-solid fa-gauge-high mr-3 text-blue-600"></i>Blog Dashboard</h1>
                <p class="text-slate-500">Manage and publish your latest stories</p>
            </div>
            <button onclick="openModal('add')" class="mt-4 md:mt-0 bg-royal text-white px-8 py-4 rounded-2xl font-bold shadow-lg hover:shadow-blue-200 transition-all flex items-center gap-2 transform hover:-translate-y-1">
                <i class="fa-solid fa-plus-circle"></i> Add New Blog
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php while($row = $blogs->fetch_assoc()): ?>
            <div class="bg-white rounded-[2rem] overflow-hidden shadow-md border border-slate-100 group" data-aos="zoom-in">
                <div class="h-52 overflow-hidden relative">
                    <img src="../uploads/blog/<?php echo $row['image']; ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute top-4 right-4 bg-white/90 backdrop-blur px-3 py-1 rounded-full text-xs font-bold text-blue-600">
                        <i class="fa-regular fa-calendar-days mr-1"></i> <?php echo date('M d, Y', strtotime($row['created_at'])); ?>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-slate-800 line-clamp-1 mb-2"><?php echo $row['header']; ?></h3>
                    <p class="text-slate-500 text-sm line-clamp-3 mb-4"><?php echo $row['description']; ?></p>
                    <div class="flex justify-between items-center pt-4 border-t border-slate-50">
                        <span class="text-blue-600 font-bold text-sm">Active</span>
                        <div class="flex gap-2">
                            <button onclick='openModal("edit", <?php echo json_encode($row); ?>)' class="p-2 bg-slate-100 text-slate-600 rounded-lg hover:bg-blue-600 hover:text-white transition-colors"><i class="fa-solid fa-pen-to-square"></i></button>
                            <a href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this blog post and its image?')" class="p-2 bg-slate-100 text-rose-500 rounded-lg hover:bg-rose-500 hover:text-white transition-colors"><i class="fa-solid fa-trash-can"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>

    <div id="blogModal" class="fixed inset-0 z-[100] hidden flex items-center justify-center p-4 md:p-10 modal-overlay">
        <div class="bg-white w-full max-w-2xl rounded-[2.5rem] shadow-2xl relative overflow-hidden flex flex-col max-h-[90vh]" data-aos="zoom-up">
            <div class="p-8 bg-royal text-white flex justify-between items-center">
                <h2 class="text-2xl font-bold flex items-center gap-3" id="modalTitle">
                    <i class="fa-solid fa-pen-nib"></i> Create New Post
                </h2>
                <button onclick="closeModal()" class="text-2xl hover:rotate-90 transition-transform"><i class="fa-solid fa-xmark"></i></button>
            </div>

            <div class="p-8 overflow-y-auto custom-scrollbar flex-grow">
                <form id="blogForm" class="space-y-6">
                    <input type="hidden" name="blog_id" id="blog_id">
                    
                    <div class="space-y-2">
                        <label class="font-bold text-slate-700 ml-1">Blog Title</label>
                        <div class="relative">
                            <i class="fa-solid fa-heading absolute left-5 top-1/2 -translate-y-1/2 text-blue-400"></i>
                            <input type="text" name="header" id="modalHeader" required class="w-full bg-slate-50 border border-slate-200 rounded-2xl pl-12 pr-5 py-4 outline-none focus:border-blue-500 transition" placeholder="Enter eye-catching title">
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="font-bold text-slate-700 ml-1">Cover Image</label>
                        <div class="border-2 border-dashed border-blue-200 bg-blue-50/30 rounded-2xl p-8 text-center hover:bg-blue-50 transition cursor-pointer relative">
                            <input type="file" name="blog_image" id="blog_image" class="absolute inset-0 opacity-0 cursor-pointer">
                            <i class="fa-solid fa-cloud-arrow-up text-4xl text-blue-500 mb-3"></i>
                            <p class="text-slate-600 font-medium" id="uploadText">Click to upload or drag & drop</p>
                            <img id="imagePreview" src="" alt="Preview">
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="font-bold text-slate-700 ml-1">Description</label>
                        <textarea name="description" id="modalDesc" rows="6" required class="w-full bg-slate-50 border border-slate-200 rounded-2xl p-5 outline-none focus:border-blue-500 transition resize-none" placeholder="Write your content here..."></textarea>
                    </div>

                    <div id="progressContainer" class="hidden space-y-2">
                        <div class="flex justify-between text-xs font-bold text-blue-600 uppercase">
                            <span>Uploading Content</span>
                            <span id="progressPercent">0%</span>
                        </div>
                        <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden">
                            <div id="progressBar" class="bg-blue-600 h-full w-0 transition-all"></div>
                        </div>
                    </div>

                    <div class="pt-4">
                        <button type="submit" id="submitBtn" class="w-full bg-royal text-white font-bold py-5 rounded-2xl shadow-xl hover:shadow-blue-200 transition-all flex items-center justify-center gap-3">
                            Publish Blog <i class="fa-solid fa-paper-plane"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 800, once: true });

        let currentMode = 'add';
        const fileInput = document.getElementById('blog_image');
        const preview = document.getElementById('imagePreview');

        // Image Preview Logic
        fileInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
                reader.readAsDataURL(file);
            }
        });

        function openModal(mode, data = null) {
            currentMode = mode;
            const modal = document.getElementById('blogModal');
            const submitBtn = document.getElementById('submitBtn');
            const modalTitle = document.getElementById('modalTitle');

            if (mode === 'edit') {
                modalTitle.innerHTML = '<i class="fa-solid fa-pen-to-square"></i> Edit Blog Post';
                submitBtn.innerHTML = 'Update Blog <i class="fa-solid fa-check-circle"></i>';
                fileInput.required = false;

                document.getElementById('blog_id').value = data.id;
                document.getElementById('modalHeader').value = data.header;
                document.getElementById('modalDesc').value = data.description;
                preview.src = "../uploads/blog/" + data.image;
                preview.style.display = 'block';
            } else {
                modalTitle.innerHTML = '<i class="fa-solid fa-pen-nib"></i> Create New Post';
                submitBtn.innerHTML = 'Publish Blog <i class="fa-solid fa-paper-plane"></i>';
                fileInput.required = true;

                document.getElementById('blogForm').reset();
                preview.style.display = 'none';
            }

            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            document.getElementById('blogModal').classList.add('hidden');
            document.body.style.overflow = 'auto';
            document.getElementById('progressContainer').classList.add('hidden');
        }

        // AJAX Upload with Percentage
        document.getElementById('blogForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            formData.append('ajax_mode', '1');
            if(currentMode === 'edit') formData.append('update_blog', '1');
            else formData.append('add_blog', '1');

            const xhr = new XMLHttpRequest();
            document.getElementById('progressContainer').classList.remove('hidden');

            xhr.upload.addEventListener('progress', function(e) {
                if (e.lengthComputable) {
                    const percent = Math.round((e.loaded / e.total) * 100);
                    document.getElementById('progressBar').style.width = percent + '%';
                    document.getElementById('progressPercent').innerText = percent + '%';
                }
            });

            xhr.onload = function() {
                if (xhr.status === 200 && xhr.responseText.trim() === 'success') {
                    window.location.reload();
                } else {
                    alert('Upload failed. Try again.');
                }
            };

            xhr.open('POST', 'add_blog.php', true);
            xhr.send(formData);
        });
    </script>
</body>
</html>
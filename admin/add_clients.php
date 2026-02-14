<?php
// Include Database Configuration
include '../config/db.php';

// Handle Form Submission
$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_client'])) {
    $client_name = $conn->real_escape_string($_POST['client_name']);
    $description = $conn->real_escape_string($_POST['description']);
    
    // File Upload Logic
    $target_dir = "../uploads/clients_logo/";
    
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $file_name = time() . "_" . basename($_FILES["client_logo"]["name"]);
    $target_file = $target_dir . $file_name;
    
    // Database path
    $db_file_path = "uploads/clients_logo/" . $file_name;

    $uploadOk = 1;
    if(getimagesize($_FILES["client_logo"]["tmp_name"]) === false) {
        $message = "<div class='bg-red-100 text-red-700 p-3 rounded mb-4'>File is not an image.</div>";
        $uploadOk = 0;
    }

    if ($uploadOk == 1) {
        if (move_uploaded_file($_FILES["client_logo"]["tmp_name"], $target_file)) {
            $sql = "INSERT INTO clients (client_name, description, client_logo) VALUES ('$client_name', '$description', '$db_file_path')";
            if ($conn->query($sql) === TRUE) {
                $message = "<div class='bg-green-100 text-green-700 p-3 rounded mb-4'>New client added successfully!</div>";
            } else {
                $message = "<div class='bg-red-100 text-red-700 p-3 rounded mb-4'>Error: " . $conn->error . "</div>";
            }
        } else {
            $message = "<div class='bg-red-100 text-red-700 p-3 rounded mb-4'>Sorry, there was an error uploading your file.</div>";
        }
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $query = "SELECT client_logo FROM clients WHERE id = $id";
    $result = $conn->query($query);
    if($row = $result->fetch_assoc()){
        $file_to_delete = "../" . $row['client_logo'];
        if(file_exists($file_to_delete)){
            unlink($file_to_delete);
        }
    }
    $conn->query("DELETE FROM clients WHERE id=$id");
    echo "<script>window.location.href='add_clients.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Manage Clients</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>
<body class="bg-gray-50 font-sans">

    <div class="container mx-auto px-4 py-12">
        
        <div class="flex justify-between items-center mb-10" data-aos="fade-down">
            <h1 class="text-3xl font-bold text-gray-800"><i class="fa-solid fa-user-tie text-[#2563EB] mr-3"></i>Manage Clients</h1>
            <a href="../client.php" target="_blank" class="bg-[#2563EB] text-white px-5 py-2 rounded-lg hover:bg-[#1E40AF] transition shadow-md"><i class="fa-solid fa-eye mr-2"></i>View Public Page</a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-1" data-aos="fade-right">
                <div class="bg-white p-6 rounded-2xl shadow-lg border-t-4 border-[#2563EB]">
                    <h2 class="text-xl font-bold mb-6 text-gray-700 border-b pb-2">Add New Client</h2>
                    <?php echo $message; ?>
                    
                    <form action="" method="POST" enctype="multipart/form-data" class="space-y-4">
                        <div>
                            <label class="block text-gray-600 text-sm font-semibold mb-1">Client Name</label>
                            <input type="text" name="client_name" required class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-[#2563EB] outline-none" placeholder="e.g. Tata Steel">
                        </div>

                        <div>
                            <div class="flex justify-between items-center mb-1">
                                <label class="block text-gray-600 text-sm font-semibold">Description</label>
                                <span class="text-[10px] text-[#1E40AF] font-bold bg-blue-50 px-2 py-0.5 rounded uppercase">Max 15 Words</span>
                            </div>
                            <textarea name="description" rows="3" class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-[#2563EB] outline-none" placeholder="Short description..."></textarea>
                        </div>

                        <div>
                            <label class="block text-gray-600 text-sm font-semibold mb-1">Client Logo</label>
                            <div class="relative border-2 border-dashed border-gray-200 rounded-xl p-6 text-center hover:bg-blue-50/30 transition">
                                <input type="file" name="client_logo" required class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                                <i class="fa-solid fa-cloud-arrow-up text-3xl text-blue-400 mb-2"></i>
                                <p class="text-sm text-gray-500">Upload Logo</p>
                                <p class="text-[10px] text-blue-600 mt-2">PNG/JPG Preferred</p>
                            </div>
                        </div>

                        <button type="submit" name="add_client" class="w-full bg-[#2563EB] text-white font-bold py-3 rounded-xl hover:bg-[#1E40AF] transition-all shadow-lg transform hover:-translate-y-1">
                            <i class="fa-solid fa-plus-circle mr-2"></i> Register Client
                        </button>
                    </form>
                </div>
            </div>

            <div class="lg:col-span-2" data-aos="fade-left">
                <div class="bg-white p-6 rounded-2xl shadow-lg border-t-4 border-gray-800">
                    <h2 class="text-xl font-bold mb-6 text-gray-700 border-b pb-2">Registered Partners</h2>
                    
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="text-xs text-gray-400 border-b uppercase tracking-widest">
                                    <th class="py-4 px-2">Brand</th>
                                    <th class="py-4 px-2">Client Name</th>
                                    <th class="py-4 px-2">About</th>
                                    <th class="py-4 px-2 text-right">Delete</th>
                                </tr>
                            </thead>
                            <tbody class="text-sm">
                                <?php
                                $sql = "SELECT * FROM clients ORDER BY id DESC";
                                $result = $conn->query($sql);

                                if ($result->num_rows > 0) {
                                    while($row = $result->fetch_assoc()) {
                                        echo "<tr class='border-b hover:bg-blue-50/50 transition'>";
                                        echo "<td class='py-4 px-2'><img src='../" . $row['client_logo'] . "' class='w-14 h-14 object-contain rounded-lg border bg-white p-1 shadow-sm'></td>";
                                        echo "<td class='py-4 px-2 font-bold text-gray-800'>" . $row['client_name'] . "</td>";
                                        echo "<td class='py-4 px-2 text-gray-500 max-w-xs truncate'>" . $row['description'] . "</td>";
                                        echo "<td class='py-4 px-2 text-right'>
                                                <a href='?delete=" . $row['id'] . "' onclick='return confirm(\"Permanently delete this client?\")' class='text-rose-500 hover:text-white hover:bg-rose-500 p-2.5 rounded-xl transition-all inline-block'>
                                                    <i class='fa-solid fa-trash-can'></i>
                                                </a>
                                              </td>";
                                        echo "</tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='4' class='text-center py-12 text-gray-400 font-medium'>No clients registered yet.</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>AOS.init({duration: 800, once: true});</script>
</body>
</html>
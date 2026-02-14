<?php
session_start();
include '../config/db.php';

// --- HANDLE ACTIONS ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // DELETE ENQUIRY
    if (isset($_POST['delete_id'])) {
        $id = $conn->real_escape_string($_POST['delete_id']);
        $conn->query("DELETE FROM contact_enquiries WHERE id=$id");
        $_SESSION['msg'] = "Enquiry Deleted Successfully!";
        $_SESSION['type'] = "error";
        header("Location: admin_enquiries.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Client Enquiries</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f8fafc; overflow-x: hidden; }
        
        .bg-royal-gradient {
            background: linear-gradient(135deg, #2563EB 0%, #1E40AF 100%);
        }

        .table-container::-webkit-scrollbar { height: 8px; }
        .table-container::-webkit-scrollbar-thumb { background: #3B72ED; border-radius: 4px; }
        
        .modal-blur {
            backdrop-filter: blur(8px);
            background: rgba(30, 64, 175, 0.4);
        }
    </style>
</head>
<body>

    <nav class="bg-[#0f172a] text-white shadow-xl border-b-4 border-[#2563EB]">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-[#2563EB] rounded-xl flex items-center justify-center font-bold text-xl shadow-lg transform rotate-3">
                    <i class="fa-solid fa-envelope-open-text text-white"></i>
                </div>
                <div>
                    <h1 class="text-xl font-bold tracking-tight">Admin <span class="text-[#3B72ED]">Portal</span></h1>
                    <p class="text-xs text-blue-300 font-medium">Srishti Polytech Enquiries</p>
                </div>
            </div>
            <div class="flex items-center gap-6">
                <a href="dashboard.php" class="text-gray-300 hover:text-white transition flex items-center gap-2 text-sm font-medium">
                    <i class="fa-solid fa-chart-line"></i> Dashboard
                </a>
                <a href="../index.php" class="bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded-lg text-sm font-bold transition-all shadow-lg">
                    Visit Website
                </a>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-6 mt-10 pb-20">
        
        <div class="flex flex-col sm:flex-row justify-between items-end mb-8 gap-4" data-aos="fade-down">
            <div>
                <h2 class="text-3xl font-extrabold text-slate-800">Inbox <span class="text-[#2563EB]">Messages</span></h2>
                <div class="w-20 h-1.5 bg-[#3B72ED] mt-2 rounded-full"></div>
            </div>
            
            <div class="relative w-full sm:w-80">
                <input type="text" id="searchInput" placeholder="Search by name, email or service..." 
                       class="w-full bg-white border border-slate-200 text-slate-700 py-3 px-4 pl-12 rounded-2xl focus:outline-none focus:ring-4 focus:ring-blue-100 focus:border-[#2563EB] transition shadow-sm">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <i class="fa-solid fa-magnifying-glass text-slate-400"></i>
                </div>
            </div>
        </div>

        <?php if (isset($_SESSION['msg'])): ?>
            <div class="mb-8 p-4 rounded-2xl text-white font-semibold shadow-lg flex items-center gap-4 <?php echo $_SESSION['type'] == 'success' ? 'bg-emerald-500' : 'bg-rose-500'; ?>" data-aos="zoom-in">
                <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center">
                    <i class="fa-solid <?php echo $_SESSION['type'] == 'success' ? 'fa-check' : 'fa-triangle-exclamation'; ?>"></i>
                </div>
                <?php echo $_SESSION['msg']; unset($_SESSION['msg']); ?>
            </div>
        <?php endif; ?>

        <div class="bg-white rounded-[2rem] shadow-2xl shadow-blue-900/5 border border-slate-100 overflow-hidden" data-aos="fade-up">
            
            <div class="overflow-x-auto table-container">
                <table class="w-full whitespace-nowrap">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100 text-left text-[11px] font-bold text-slate-400 uppercase tracking-[0.15em]">
                            <th class="px-8 py-5">Record ID</th>
                            <th class="px-8 py-5">Client Info</th>
                            <th class="px-8 py-5">Contact Channels</th>
                            <th class="px-8 py-5">Requested Service</th>
                            <th class="px-8 py-5">Timestamp</th>
                            <th class="px-8 py-5 text-center">Manage</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50" id="enquiryTable">
                        <?php 
                        $sql = "SELECT * FROM contact_enquiries ORDER BY id DESC";
                        $result = $conn->query($sql);

                        if ($result->num_rows > 0):
                            while ($row = $result->fetch_assoc()): 
                        ?>
                        <tr class="hover:bg-blue-50/40 transition-all duration-300 group">
                            
                            <td class="px-8 py-6">
                                <span class="text-xs font-bold text-slate-300 bg-slate-100 px-3 py-1 rounded-lg group-hover:bg-blue-100 group-hover:text-blue-600 transition-colors">
                                    #<?php echo $row['id']; ?>
                                </span>
                            </td>

                            <td class="px-8 py-6">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#3B72ED] to-[#1E40AF] text-white flex items-center justify-center font-bold text-sm shadow-md">
                                        <?php echo strtoupper(substr($row['name'], 0, 1)); ?>
                                    </div>
                                    <span class="font-bold text-slate-700 text-sm"><?php echo htmlspecialchars($row['name']); ?></span>
                                </div>
                            </td>

                            <td class="px-8 py-6">
                                <div class="flex flex-col gap-1">
                                    <a href="mailto:<?php echo $row['email']; ?>" class="text-xs font-medium text-slate-600 hover:text-blue-600 flex items-center gap-2">
                                        <i class="fa-regular fa-envelope text-blue-400 w-4"></i> <?php echo htmlspecialchars($row['email']); ?>
                                    </a>
                                    <a href="tel:<?php echo $row['phone']; ?>" class="text-[11px] font-bold text-slate-400 hover:text-blue-600 flex items-center gap-2">
                                        <i class="fa-solid fa-phone-flip text-blue-300 w-4"></i> <?php echo htmlspecialchars($row['phone']); ?>
                                    </a>
                                </div>
                            </td>

                            <td class="px-8 py-6">
                                <?php if(!empty($row['service_interested'])): ?>
                                    <span class="inline-flex items-center px-4 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-blue-50 text-blue-700 border border-blue-100">
                                        <?php echo htmlspecialchars($row['service_interested']); ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-slate-400 text-[10px] font-bold italic uppercase tracking-widest">General Enquiry</span>
                                <?php endif; ?>
                            </td>

                            <td class="px-8 py-6">
                                <div class="flex flex-col">
                                    <span class="text-xs font-bold text-slate-600"><?php echo date("d M, Y", strtotime($row['created_at'])); ?></span>
                                    <span class="text-[10px] text-slate-400 font-medium"><?php echo date("h:i A", strtotime($row['created_at'])); ?></span>
                                </div>
                            </td>

                            <td class="px-8 py-6 text-center">
                                <div class="flex items-center justify-center gap-3">
                                    <button onclick="viewMessage('<?php echo htmlspecialchars($row['name']); ?>', '<?php echo htmlspecialchars(addslashes($row['message'])); ?>')" 
                                            class="w-10 h-10 flex items-center justify-center text-blue-600 bg-blue-50 hover:bg-blue-600 hover:text-white rounded-xl transition-all shadow-sm" title="View Message">
                                        <i class="fa-solid fa-eye text-sm"></i>
                                    </button>

                                    <form method="POST" onsubmit="return confirm('Permanently remove this record?');">
                                        <input type="hidden" name="delete_id" value="<?php echo $row['id']; ?>">
                                        <button class="w-10 h-10 flex items-center justify-center text-rose-500 bg-rose-50 hover:bg-rose-500 hover:text-white rounded-xl transition-all shadow-sm" title="Delete">
                                            <i class="fa-solid fa-trash-can text-sm"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>

                        </tr>
                        <?php endwhile; else: ?>
                        <tr>
                            <td colspan="6" class="px-8 py-20 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mb-4">
                                        <i class="fa-regular fa-folder-open text-3xl text-slate-300"></i>
                                    </div>
                                    <p class="text-lg font-bold text-slate-400">Your inbox is pristine</p>
                                    <p class="text-sm text-slate-300">No client enquiries found in the database.</p>
                                </div>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="messageModal" class="fixed inset-0 z-[100] hidden modal-blur flex items-center justify-center p-6">
        <div class="bg-white w-full max-w-xl rounded-[2.5rem] shadow-2xl overflow-hidden transform transition-all" data-aos="zoom-in">
            <div class="bg-royal-gradient px-10 py-8 flex justify-between items-center relative overflow-hidden">
                <div class="absolute top-0 right-0 p-4 opacity-10">
                    <i class="fa-solid fa-quote-right text-8xl text-white"></i>
                </div>
                <div class="relative z-10">
                    <p class="text-blue-200 text-xs font-bold uppercase tracking-[0.2em] mb-1">Message From</p>
                    <h3 id="modalClientName" class="text-white font-black text-3xl tracking-tight"></h3>
                </div>
                <button onclick="closeModal()" class="w-12 h-12 flex items-center justify-center bg-white/10 hover:bg-white/20 text-white rounded-2xl transition-all">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
            </div>
            
            <div class="p-10">
                <div class="bg-slate-50 border border-slate-100 rounded-3xl p-8 text-slate-600 leading-[1.8] text-sm h-64 overflow-y-auto italic font-medium" id="modalMessageBody">
                </div>
                
                <div class="mt-8 flex justify-between items-center">
                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Srishti Polytech Admin Panel</p>
                    <button onclick="closeModal()" class="bg-[#2563EB] hover:bg-[#1E40AF] text-white px-10 py-4 rounded-2xl font-black text-xs uppercase tracking-widest shadow-xl shadow-blue-200 transition-all transform hover:-translate-y-1">
                        Dismiss
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 800, once: true });

        const modal = document.getElementById('messageModal');
        const modalName = document.getElementById('modalClientName');
        const modalBody = document.getElementById('modalMessageBody');

        function viewMessage(name, message) {
            modalName.textContent = name;
            modalBody.textContent = message;
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            modal.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        window.onclick = (e) => { if(e.target == modal) closeModal(); }

        document.getElementById('searchInput').addEventListener('keyup', function() {
            let filter = this.value.toLowerCase();
            let rows = document.querySelectorAll('#enquiryTable tr');

            rows.forEach(row => {
                let text = row.textContent.toLowerCase();
                row.style.display = text.includes(filter) ? '' : 'none';
            });
        });
    </script>
</body>
</html>
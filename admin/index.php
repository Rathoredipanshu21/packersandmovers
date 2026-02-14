<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: Login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | India Packer and Movers</title>
    <link rel="icon" type="image/x-icon" href="../Assets/logo.png">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --ipm-red: #FB0E0C;
            --ipm-yellow: #FFB118;
            --sidebar-gradient: linear-gradient(180deg, #1a1a1a 0%, #FB0E0C 100%);
            --content-bg: #fdfdfd;
            --sidebar-width: 280px;
            --sidebar-mini: 85px;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--content-bg);
            color: #1a1a1a;
            overflow: hidden;
        }

        #sidebar {
            width: var(--sidebar-width);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            background: var(--sidebar-gradient);
            display: flex;
            flex-direction: column;
            z-index: 50;
            box-shadow: 10px 0 30px rgba(251, 14, 12, 0.2);
        }

        #sidebar.collapsed {
            width: var(--sidebar-mini);
        }

        #sidebar.collapsed .nav-text, 
        #sidebar.collapsed .nav-label,
        #sidebar.collapsed .logo-details,
        #sidebar.collapsed .user-details {
            display: none;
        }

        #sidebar.collapsed .sidebar-link {
            justify-content: center;
            padding: 15px 0;
            margin: 6px 15px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            padding: 12px 24px;
            margin: 4px 18px;
            border-radius: 4px; /* Matching your 2px-4px radius style */
            color: rgba(255, 255, 255, 0.8);
            font-weight: 600;
            font-size: 13px;
            transition: all 0.3s ease;
            text-transform: uppercase;
        }

        .sidebar-link:hover {
            background: var(--ipm-yellow);
            color: #000;
            transform: translateX(8px);
        }

        .sidebar-link.active {
            background: white;
            color: var(--ipm-red) !important;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            font-weight: 800;
        }

        .nav-label {
            font-size: 0.65rem;
            text-transform: uppercase;
            color: var(--ipm-yellow);
            padding: 25px 24px 10px;
            font-weight: 800;
            letter-spacing: 0.2em;
            opacity: 0.9;
        }

        .main-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
            background: #fff;
        }

        .top-nav {
            background: white;
            border-bottom: 4px solid var(--ipm-yellow);
        }

        iframe {
            width: 100%;
            height: 100%;
            border: none;
            background: white;
        }

        .sidebar-nav::-webkit-scrollbar { width: 4px; }
        .sidebar-nav::-webkit-scrollbar-thumb { background: var(--ipm-yellow); border-radius: 10px; }
        
        #back-btn-container {
            display: none;
        }
    </style>
</head>
<body>

    <div class="flex h-screen overflow-hidden">

        <aside id="sidebar">
            <div class="p-6 flex items-center gap-4 border-b border-white/10 mb-4 bg-black/20">
                <div class="w-12 h-12 bg-white rounded flex items-center justify-center shadow-lg shrink-0">
                    <img src="../Assets/logo.png" alt="Logo" class="w-10 h-10 object-contain">
                </div>
                <div class="logo-details">
                    <h1 class="font-black text-lg text-white tracking-tighter leading-none uppercase italic">INDIA</h1>
                    <span class="text-[9px] font-black text-[#FFB118] uppercase tracking-[0.2em]">Packers Admin</span>
                </div>
            </div>

            <nav class="sidebar-nav flex-grow overflow-y-auto">
                <div class="nav-label">Analytics</div>
                <a href="dashboard.php" class="sidebar-link active" id="link-dashboard" target="content-frame">
                    <i class="fa-solid fa-gauge-high w-6"></i>
                    <span class="nav-text">Dashboard</span>
                </a>

                <div class="nav-label">Core Operations</div>
                <a href="manage_hero.php" class="sidebar-link" target="content-frame">
                    <i class="fa-solid fa-images w-6"></i>
                    <span class="nav-text">Hero Banners</span>
                </a>

                <a href="manage_services.php" class="sidebar-link" target="content-frame">
                    <i class="fa-solid fa-truck-ramp-box w-6"></i>
                    <span class="nav-text">Our Services</span>
                </a>
                
                <a href="manage_gallery.php" class="sidebar-link" target="content-frame">
                    <i class="fa-solid fa-camera-retro w-6"></i>
                    <span class="nav-text">Work Gallery</span>
                </a>

                <div class="nav-label">Customer Hub</div>
                <a href="manage_contacts.php" class="sidebar-link" target="content-frame">
                    <i class="fa-solid fa-envelope-open-text w-6"></i>
                    <span class="nav-text">Move Enquiries</span>
                </a>

                <a href="manage_reviews.php" class="sidebar-link" target="content-frame">
                    <i class="fa-solid fa-newspaper w-6"></i>
                    <span class="nav-text">Customer Reviews</span>
                </a>

                <div class="nav-label">Settings</div>
                <a href="change-password.php" class="sidebar-link" target="content-frame">
                    <i class="fa-solid fa-shield-halved w-6"></i>
                    <span class="nav-text">Security</span>
                </a>
            </nav>

            <div class="p-6">
                <div class="bg-black/30 rounded p-4 flex items-center gap-4 border border-white/10">
                    <img src="https://ui-avatars.com/api/?name=Admin&background=FFB118&color=000" class="w-10 h-10 rounded shadow-lg">
                    <div class="user-details overflow-hidden">
                        <p class="text-[11px] font-black text-white uppercase">Administrator</p>
                        <a href="logout.php" class="text-[10px] text-[#FFB118] font-bold hover:text-white flex items-center gap-1 mt-1 transition">
                            <i class="fa-solid fa-power-off"></i> LOGOUT
                        </a>
                    </div>
                </div>
            </div>
        </aside>

        <div class="main-wrapper">
            <header class="top-nav h-20 flex items-center justify-between px-10">
                <div class="flex items-center gap-6">
                    <button id="sidebar-toggle" class="w-12 h-12 rounded bg-white border border-gray-200 text-[#FB0E0C] hover:bg-[#FB0E0C] hover:text-white shadow-sm transition-all flex items-center justify-center active:scale-95">
                        <i class="fa-solid fa-bars-staggered text-lg"></i>
                    </button>
                    
                    <div id="back-btn-container">
                        <button onclick="goBackToInsights()" class="flex items-center gap-2 px-4 py-2 bg-red-50 text-[#FB0E0C] font-bold rounded border border-red-100 hover:bg-[#FB0E0C] hover:text-white transition-all text-[10px] uppercase tracking-widest">
                            <i class="fa-solid fa-chevron-left"></i> Back to Dashboard
                        </button>
                    </div>

                    <h2 id="page-title" class="text-lg font-black text-gray-900 tracking-tight uppercase italic">
                        Dashboard
                    </h2>
                </div>

                <div class="flex items-center gap-5">
                    <a href="../index.php" target="_blank" class="hidden md:flex items-center gap-3 text-[10px] font-black text-[#FB0E0C] tracking-[0.2em] uppercase border-2 border-[#FB0E0C] px-6 py-3 rounded hover:bg-[#FB0E0C] hover:text-white transition-all shadow-sm">
                        <i class="fa-solid fa-earth-asia"></i> View Website
                    </a>
                    
                    <button onclick="toggleFullScreen()" class="w-12 h-12 rounded bg-gray-50 border border-gray-200 text-gray-400 flex items-center justify-center transition-all hover:bg-white shadow-sm">
                        <i id="fullscreen-icon" class="fa-solid fa-expand"></i>
                    </button>
                </div>
            </header>

            <main class="flex-1 p-6 bg-gray-50">
                <div class="w-full h-full relative group">
                    <div class="absolute -inset-1 bg-gradient-to-r from-[#FB0E0C] to-[#FFB118] opacity-10 blur group-hover:opacity-20 transition"></div>
                    <div class="relative w-full h-full overflow-hidden border border-gray-200 shadow-xl bg-white">
                        <iframe id="content-frame" name="content-frame" src="dashboard.php" allowfullscreen></iframe>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script>
        const sidebar = document.getElementById('sidebar');
        const sidebarToggle = document.getElementById('sidebar-toggle');
        const links = document.querySelectorAll('.sidebar-link');
        const pageTitle = document.getElementById('page-title');
        const iframe = document.getElementById('content-frame');
        const backBtnContainer = document.getElementById('back-btn-container');

        // Sidebar Toggle
        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('collapsed');
        });

        // Link Clicking Logic
        links.forEach(link => {
            link.addEventListener('click', function() {
                links.forEach(l => l.classList.remove('active'));
                this.classList.add('active');
                if(pageTitle) {
                    const text = this.querySelector('.nav-text').textContent.trim();
                    pageTitle.textContent = text;
                }
                updateBackVisibility(this.getAttribute('href'));
            });
        });

        function goBackToInsights() {
            const dashboardLink = document.getElementById('link-dashboard');
            links.forEach(l => l.classList.remove('active'));
            dashboardLink.classList.add('active');
            pageTitle.textContent = "Dashboard";
            iframe.src = "dashboard.php";
            backBtnContainer.style.display = "none";
        }

        function updateBackVisibility(url) {
            if (url !== 'dashboard.php') {
                backBtnContainer.style.display = "block";
            } else {
                backBtnContainer.style.display = "none";
            }
        }

        function toggleFullScreen() {
            const icon = document.getElementById('fullscreen-icon');
            if (!document.fullscreenElement) {
                document.documentElement.requestFullscreen();
                icon.className = 'fa-solid fa-compress';
            } else {
                if (document.exitFullscreen) {
                    document.exitFullscreen();
                    icon.className = 'fa-solid fa-expand';
                }
            }
        }

        iframe.onload = function() {
            try {
                const currentLoc = iframe.contentWindow.location.pathname;
                if (!currentLoc.includes('dashboard.php')) {
                    backBtnContainer.style.display = "block";
                }
            } catch(e) {}
        };
    </script>
</body>
</html>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>sidebar</title>

    <style>
        :root {
            --primary-bg: #1A3636;
            --accent-color: #677D6A;
            --sidebar-width: 200px;
            --sidebar-collapsed-width: 85px;
            --transition-speed: 0.4s;
        }

        .sidebar {
            width: var(--sidebar-width);
            background: var(--primary-bg);
            height: 95vh;
            position: fixed;
            left: 15px;
            top: 2.5vh;
            display: flex;
            flex-direction: column;
            padding: 30px 15px;
            border-radius: 30px;
            z-index: 1050;
            transition: all var(--transition-speed) cubic-bezier(0.77, 0, 0.175, 1);
            overflow: hidden;
        }

        /*Sidebar Collapse */
        .sidebar.collapsed {
            width: var(--sidebar-collapsed-width);
        }

        .sidebar.collapsed .nav-text {
            opacity: 0;
            visibility: hidden;
            transform: translateX(10px);
        }

        .profile-icon {
            width: 50px;
            height: 50px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
            color: white;
            font-size: 24px;
        }

        /* Navigasi */
        .nav-link {
            width: 100%;
            height: 55px;
            margin: 8px 0;
            display: flex;
            align-items: center;
            padding: 0 15px;
            color: rgba(255, 255, 255, 0.7);
            font-size: 18px;
            border-radius: 15px;
            text-decoration: none;
            transition: all 0.3s ease;
            white-space: nowrap;
            z-index: 1;
        }

        .nav-link i {
            min-width: 35px;
            font-size: 24px;
        }

        .nav-link:hover {
            color: #677D6A;
        }

        .nav-text {
            font-weight: 600;
            margin-left: 10px;
            transition: all 0.3s ease;
        }

        .nav-link.active {
            color: var(--primary-bg);
        }


        #nav-indicator {
            position: absolute;
            left: 0;
            width: 100%;
            height: 55px;
            background: #fff;
            border-radius: 15px;
            z-index: 0;

            opacity: 0;
            transform: scale(0.95);
            transition:
                opacity 0.35s ease,
                transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
        }


        /*Responsive*/
        .sidebar-toggle-btn {
            position: fixed;
            top: 20px;
            left: 20px;
            z-index: 1100;
            background: var(--primary-bg);
            color: white;
            border-radius: 10px;
        }

        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.4);
            display: none;
            z-index: 1040;
            backdrop-filter: blur(4px);
        }

        @media (max-width: 768px) {
            .sidebar {
                left: -300px;
                top: 0;
                height: 100vh;
                border-radius: 0 30px 30px 0;
                width: 260px;
            }

            .sidebar.mobile-show {
                left: 0;
            }

            .sidebar-overlay.active {
                display: block;
            }
        }
    </style>

</head>

<body>
    <button class="btn d-md-none sidebar-toggle-btn" onclick="toggleSidebar()">
        <i class='bx bx-menu-alt-left'></i>
    </button>

    <div class="sidebar shadow collapsed" id="sidebar">
        <div class="profile-section text-center mb-4">
            <div class="profile-icon">
                <i class="bx bx-user"></i>
            </div>
        </div>

        <nav class="nav flex-column position-relative">
            <div id="nav-indicator"></div>

            <a class="nav-link" href="index.php" onclick="saveNav(this)">
                <i class='bx bxs-dashboard'></i>
                <span class="nav-text">dashboard</span>
            </a>
        </nav>

        <div class="mt-auto text-center d-none d-md-block">
            <button class="btn text-white opacity-50" onclick="toggleDesktopCollapse()">
                <i class='bx bx-chevron-right fs-3' id="collapseIcon"></i>
            </button>
        </div>
    </div>

    <div class="sidebar-overlay" id="overlay" onclick="toggleSidebar()"></div>

    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        const indicator = document.getElementById('nav-indicator');

        function moveIndicator(el) {
            document.querySelectorAll('.nav-link').forEach(link => link.classList.remove('active'));
            el.classList.add('active');
            indicator.style.top = el.offsetTop + 'px';

            if (window.innerWidth <= 768) toggleSidebar();
        }

        function toggleSidebar() {
            sidebar.classList.toggle('mobile-show');
            overlay.classList.toggle('active');
        }

        function toggleDesktopCollapse() {
            sidebar.classList.toggle('collapsed');
            const icon = document.getElementById('collapseIcon');


            if (sidebar.classList.contains('collapsed')) {
                icon.classList.replace('bx-chevron-left', 'bx-chevron-right');
            } else {
                icon.classList.replace('bx-chevron-right', 'bx-chevron-left');
            }
        }


        function saveNav(el) {
            localStorage.setItem('navHref', el.getAttribute('href'));
        }

        window.onload = () => {
            const links = document.querySelectorAll('.nav-link');
            const indicator = document.getElementById('nav-indicator');

            const currentPath = window.location.pathname.split('/').pop();
            let activeLink = null;

            links.forEach(link => {
                const href = link.getAttribute('href');
                if (href === currentPath) {
                    link.classList.add('active');
                    activeLink = link;
                } else {
                    link.classList.remove('active');
                }
            });

            if (activeLink) {
                indicator.style.top = activeLink.offsetTop + 'px';

                // animasi fade + scale
                requestAnimationFrame(() => {
                    indicator.style.opacity = '1';
                    indicator.style.transform = 'scale(1)';
                });
            }
        };
    </script>
</body>

</html>
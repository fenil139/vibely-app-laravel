<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Header</title>
</head>
<body>
    <div class="header">
            <div class="list-navbar">
                <header class="topbar" id="nav-list">
                    <ul class="nav nav-pills">

                        <li class="nav-item">
                            <button type="button" class="menu-toggle" id="menuToggle" aria-label="Open menu">
                                <i class="fa-solid fa-bars"></i>
                            </button>
                        </li>

                        <li class="nav-item nav-search">
                            <label class="search-box">
                                <i class="fa-solid fa-magnifying-glass"></i>
                                <input type="search" placeholder="Search songs, artists, users...">
                            </label>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('notification') }}">
                                <i class="fa-solid fa-bell"></i>
                                <span class="nav-label">Notification</span>
                                <span class="notif-badge">3</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('settings') }}">
                                <i class="fa-solid fa-gear"></i>
                                <span class="nav-label">Settings</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('users') }}">
                                <i class="fa-solid fa-user-shield"></i>
                                <span class="nav-label">Admin</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link logout" href="logout.html">
                                <i class="fa-solid fa-right-from-bracket"></i>
                                <span class="nav-label">Logout</span>
                            </a>
                        </li>

                    </ul>
                </header>
            </div>
        </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Open and close the sidebar drawer on small screens
        const menuToggle = document.getElementById("menuToggle");
        const sidebarBackdrop = document.getElementById("sidebarBackdrop");

        menuToggle.addEventListener("click", function () {
            document.body.classList.toggle("sidebar-open");
        });

        sidebarBackdrop.addEventListener("click", function () {
            document.body.classList.remove("sidebar-open");
        });
    </script>
</body>
</html>
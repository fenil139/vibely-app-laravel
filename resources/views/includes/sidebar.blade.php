<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Sidebar</title>
</head>
<body>
	 <div class="sidebar">
            <aside class="sidebar admin-sidebar" id="sidebar">

                <a href="{{ route('home') }}" class="brand">
                    <img src="{{ asset('assets/images/vibely_logo.png') }}" alt="Vibely">
                </a>

                <h3 class="menu-title">MAIN</h3>
                <nav class="sidebar-nav">
                    <a href="{{ route('home') }}" class="active" aria-current="page">
                        <span><i class="fa-solid fa-chart-pie"></i></span> Dashboard
                    </a>
                </nav>

                <h3 class="menu-title library-title">CONTENT</h3>
                <nav class="sidebar-nav">
                    <a href="{{ route('songs') }}">
                        <span><i class="fa-solid fa-music"></i></span> Songs
                    </a>
                    <a href="{{ route('artist') }}">
                        <span><i class="fa-solid fa-microphone-lines"></i></span> Artists
                    </a>
                    <a href="{{ route('albums') }}">
                        <span><i class="fa-solid fa-compact-disc"></i></span> Albums
                    </a>
                    <a href="{{ route('categories') }}">
                        <span><i class="fa-solid fa-icons"></i></span> Categories
                    </a>
                </nav>

                <h3 class="menu-title library-title">MANAGE</h3>
                <nav class="sidebar-nav">
                    <a href="{{ route('users') }}">
                        <span><i class="fa-solid fa-users"></i></span> Users
                    </a>
                    <a href="{{ route('messages') }}">
                        <span><i class="fa-solid fa-envelope"></i></span> Messages
                    </a>
                    <a href="{{ route('settings') }}">
                        <span><i class="fa-solid fa-gear"></i></span> Settings
                    </a>
                </nav>

                <a href="#" class="guest-profile" id="logoutBtn">
                    <div class="guest-avatar">A</div>
                    <div>
                        <h4>Admin</h4>
                        <small>Log out</small>
                    </div>
                </a>

            </aside>
        </div>
        <div class="sidebar-backdrop" id="sidebarBackdrop"></div>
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
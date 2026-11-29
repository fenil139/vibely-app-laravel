<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Footer</title>
</head>
<body>
        <div class="footer">
            <footer class="admin-footer">
                <p>© 2026 Vibely Admin Panel · v1.0</p>
                <div>
                    <a href="{{ route('home') }}">View site</a>
                    <a href="{{ route('settings') }}">Settings</a>
                    <a href="{{ route('notification') }}">Support</a>
                </div>
            </footer>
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
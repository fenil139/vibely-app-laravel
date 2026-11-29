<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Vibely | Notifications</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/dashboard.css') }}">
    <link rel="stylesheet" href="dashboard-extra.css">
    <link rel="stylesheet" href="{{ asset('assets/css/songs.css') }}">
</head>

<body>
    <div class="main-container">

        <!-- Hidden checkbox: controls the mobile sidebar without JavaScript -->
        <input type="checkbox" class="menu-check" id="menuCheck" aria-hidden="true">

        <!-- ==================== TOP NAVBAR ==================== -->
        @include('includes.header');

        <!-- ====================== SIDEBAR ====================== -->
        @include('includes.sidebar');

        <!-- ==================== MAIN SECTION ==================== -->
        <div class="main-section">

            <div class="page-head">
                <div>
                    <h1 class="page-title">Notifications</h1>
                    <p class="page-subtitle">You have 3 unread notifications.</p>
                </div>
            </div>

            <section class="panel">

                <!-- Tabs (display only, no JavaScript) -->
                <div class="tab-row">
                    <a href="#" class="tab active">All</a>
                    <a href="#" class="tab">Unread</a>
                    <a href="#" class="tab">Messages</a>
                    <a href="#" class="tab">Users</a>
                    <a href="#" class="btn-ghost">Mark all as read</a>
                </div>

                <!-- Notification list -->
                <ul class="notif-list">

                    <li class="notif-item">
                        <div class="notif-icon"><i class="fa-solid fa-user-plus"></i></div>
                        <div class="notif-text">
                            <strong>New user signed up</strong>
                            <p>Dev Solanki created a Premium account.</p>
                        </div>
                        <div class="notif-side">
                            <span>4 Nov 2026</span>
                            <a href="{{ route('users') }}">View users</a>
                        </div>
                    </li>

                    <li class="notif-item unread">
                        <div class="notif-icon"><i class="fa-solid fa-envelope"></i></div>
                        <div class="notif-text">
                            <strong>New message from Neha Mehta</strong>
                            <p>Subject: Add more songs</p>
                        </div>
                        <div class="notif-side">
                            <span>1 Nov 2026</span>
                            <a href="{{ route('messages') }}">Open message</a>
                        </div>
                    </li>

                    <li class="notif-item unread">
                        <div class="notif-icon"><i class="fa-solid fa-envelope"></i></div>
                        <div class="notif-text">
                            <strong>New message from Rahul Joshi</strong>
                            <p>Subject: Album page problem</p>
                        </div>
                        <div class="notif-side">
                            <span>30 Oct 2026</span>
                            <a href="{{ route('messages') }}">Open message</a>
                        </div>
                    </li>

                    <li class="notif-item unread">
                        <div class="notif-icon"><i class="fa-solid fa-envelope"></i></div>
                        <div class="notif-text">
                            <strong>New message from Sneha Parmar</strong>
                            <p>Subject: Cannot log in</p>
                        </div>
                        <div class="notif-side">
                            <span>27 Oct 2026</span>
                            <a href="{{ route('messages') }}">Open message</a>
                        </div>
                    </li>

                    <li class="notif-item">
                        <div class="notif-icon"><i class="fa-solid fa-music"></i></div>
                        <div class="notif-text">
                            <strong>A song is still a draft</strong>
                            <p>Tujhe Kitna Chahne Lage has not been published yet.</p>
                        </div>
                        <div class="notif-side">
                            <span>20 Oct 2026</span>
                            <a href="{{ route('songs') }}">Manage songs</a>
                        </div>
                    </li>

                    <li class="notif-item">
                        <div class="notif-icon"><i class="fa-solid fa-user-slash"></i></div>
                        <div class="notif-text">
                            <strong>An account was blocked</strong>
                            <p>Aman Shah can no longer sign in.</p>
                        </div>
                        <div class="notif-side">
                            <span>11 Oct 2026</span>
                            <a href="{{ route('users') }}">View users</a>
                        </div>
                    </li>

                </ul>

            </section>
        </div>


        <!-- ======================= FOOTER ======================= -->
        @include('includes.footer');

    </div>

</body>

</html>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Vibely | Admin Dashboard</title>

    <!-- Icons and Bootstrap -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">

    <!-- Admin styles (keep the order: dashboard.css first) -->
    <link rel="stylesheet" href="{{ asset('assets/css/dashboard.css') }}">

</head>

<body>
    <div class="main-container">

        <!-- ==================== TOP NAVBAR ==================== -->
        @include('includes.header');       

        <!-- ====================== SIDEBAR ====================== -->
        @include('includes.sidebar');

        <!-- ==================== MAIN SECTION ==================== -->
        <div class="main-section">

            <!-- Page heading -->
            <div class="page-head">
                <div>
                    <h1 class="page-title">Dashboard</h1>
                    <p class="page-subtitle">Overview of songs, artists, albums and users.</p>
                </div>
                <a href="{{ route('songs') }}" class="btn-add">
                    <i class="fa-solid fa-plus"></i> Add song
                </a>
            </div>

            <!-- Stat cards -->
            <div class="stat-grid">

                <div class="stat-card">
                    <div class="stat-icon"><i class="fa-solid fa-music"></i></div>
                    <div>
                        <h3>25</h3>
                        <p>Total songs</p>
                        <span class="stat-note">+3 this month</span>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon"><i class="fa-solid fa-microphone-lines"></i></div>
                    <div>
                        <h3>10</h3>
                        <p>Artists</p>
                        <span class="stat-note">+1 this month</span>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon"><i class="fa-solid fa-compact-disc"></i></div>
                    <div>
                        <h3>5</h3>
                        <p>Albums</p>
                        <span class="stat-note">No change</span>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon"><i class="fa-solid fa-users"></i></div>
                    <div>
                        <h3>128</h3>
                        <p>Registered users</p>
                        <span class="stat-note">+32 this month</span>
                    </div>
                </div>

            </div>

            <!-- Chart + Top artists -->
            <div class="dash-row">

                <section class="panel">
                    <div class="panel-head">
                        <h2>Plays per month</h2>
                        <small>Jun to Nov 2026</small>
                    </div>

                    <div class="bars">
                        <div class="bar">
                            <b>1.2k</b>
                            <div class="bar-fill" style="height: 31%;"></div>
                            Jun
                        </div>
                        <div class="bar">
                            <b>1.8k</b>
                            <div class="bar-fill" style="height: 46%;"></div>
                            Jul
                        </div>
                        <div class="bar">
                            <b>2.1k</b>
                            <div class="bar-fill" style="height: 54%;"></div>
                            Aug
                        </div>
                        <div class="bar">
                            <b>2.6k</b>
                            <div class="bar-fill" style="height: 67%;"></div>
                            Sep
                        </div>
                        <div class="bar">
                            <b>3.1k</b>
                            <div class="bar-fill" style="height: 79%;"></div>
                            Oct
                        </div>
                        <div class="bar">
                            <b>3.9k</b>
                            <div class="bar-fill" style="height: 100%;"></div>
                            Nov
                        </div>
                    </div>
                </section>

                <section class="panel">
                    <div class="panel-head">
                        <h2>Top artists</h2>
                        <a href="{{ route('artist') }}">View all</a>
                    </div>

                    <ul class="artist-list">
                        <li>
                            <div class="artist-top">
                                <span>Arijit Singh</span>
                                <span>4,200 plays</span>
                            </div>
                            <div class="meter"><i style="width: 100%;"></i></div>
                        </li>
                        <li>
                            <div class="artist-top">
                                <span>The Weeknd</span>
                                <span>3,600 plays</span>
                            </div>
                            <div class="meter"><i style="width: 86%;"></i></div>
                        </li>
                        <li>
                            <div class="artist-top">
                                <span>Aditya Gadhvi</span>
                                <span>2,900 plays</span>
                            </div>
                            <div class="meter"><i style="width: 69%;"></i></div>
                        </li>
                        <li>
                            <div class="artist-top">
                                <span>Yo Yo Honey Singh</span>
                                <span>2,100 plays</span>
                            </div>
                            <div class="meter"><i style="width: 50%;"></i></div>
                        </li>
                        <li>
                            <div class="artist-top">
                                <span>Shreya Ghoshal</span>
                                <span>1,700 plays</span>
                            </div>
                            <div class="meter"><i style="width: 40%;"></i></div>
                        </li>
                    </ul>
                </section>

            </div>

            <!-- Recent songs + Latest messages -->
            <div class="dash-row">

                <section class="panel">
                    <div class="panel-head">
                        <h2>Recent songs</h2>
                        <a href="{{ route('songs') }}">Manage songs</a>
                    </div>

                    <div class="table-wrap">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Artist</th>
                                    <th>Category</th>
                                    <th>Plays</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Khalasi</td>
                                    <td>Aditya Gadhvi</td>
                                    <td>Folk</td>
                                    <td>1,520</td>
                                    <td><span class="status published">Published</span></td>
                                </tr>
                                <tr>
                                    <td>Millionare</td>
                                    <td>Yo Yo Honey Singh</td>
                                    <td>Party</td>
                                    <td>980</td>
                                    <td><span class="status published">Published</span></td>
                                </tr>
                                <tr>
                                    <td>Aari Aari</td>
                                    <td>Shashwat Sachdev</td>
                                    <td>Bollywood</td>
                                    <td>760</td>
                                    <td><span class="status published">Published</span></td>
                                </tr>
                                <tr>
                                    <td>Blinding Lights</td>
                                    <td>The Weeknd</td>
                                    <td>Pop</td>
                                    <td>2,400</td>
                                    <td><span class="status published">Published</span></td>
                                </tr>
                                <tr>
                                    <td>Tujhe Kitna Chahne Lage</td>
                                    <td>Arijit Singh</td>
                                    <td>Romance</td>
                                    <td>1,810</td>
                                    <td><span class="status draft">Draft</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>

                <section class="panel">
                    <div class="panel-head">
                        <h2>Latest messages</h2>
                        <a href="{{ route('messages') }}">Open inbox</a>
                    </div>

                    <ul class="msg-list">
                        <li class="msg-item unread">
                            <div class="msg-top">
                                <span>Neha</span>
                                <small>1 Nov</small>
                            </div>
                            <p>Please add more Gujarati songs.</p>
                        </li>
                        <li class="msg-item unread">
                            <div class="msg-top">
                                <span>Rahul</span>
                                <small>30 Oct</small>
                            </div>
                            <p>The Calm album page is not loading.</p>
                        </li>
                        <li class="msg-item">
                            <div class="msg-top">
                                <span>Pooja</span>
                                <small>28 Oct</small>
                            </div>
                            <p>Thank you, I love the playlists.</p>
                        </li>
                    </ul>
                </section>

            </div>

        </div>


        <!-- ======================= FOOTER ======================= -->
        @include('includes.footer');

    </div>


    <!-- ======================= SCRIPTS ======================= -->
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
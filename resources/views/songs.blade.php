<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Vibely | Songs</title>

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
                    <h1 class="page-title">Songs</h1>
                    <p class="page-subtitle">Add, edit and remove the songs shown on Vibely.</p>
                </div>
                <a href="#addSong" class="btn-add">
                    <i class="fa-solid fa-plus"></i> Add song
                </a>
            </div>

            <section class="panel">

                <!-- Search + filters (display only, no JavaScript) -->
                <div class="toolbar">
                    <label class="search-box">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="search" placeholder="Search by title, artist or album">
                    </label>
                    <select aria-label="Filter by category">
                        <option>All categories</option>
                        <option>Bollywood</option>
                        <option>Folk</option>
                        <option>Party</option>
                        <option>Pop</option>
                        <option>Romance</option>
                        <option>Chill</option>
                        <option>Classic</option>
                    </select>
                    <select aria-label="Filter by status">
                        <option>All statuses</option>
                        <option>Published</option>
                        <option>Draft</option>
                    </select>
                    <span class="result-count">Showing 8 of 8 songs</span>
                </div>

                <!-- Songs table -->
                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Title</th>
                                <th>Artist</th>
                                <th>Album</th>
                                <th>Category</th>
                                <th>Duration</th>
                                <th>Plays</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="cell-muted">1</td>
                                <td class="cell-title">Khalasi</td>
                                <td>Aditya Gadhvi</td>
                                <td class="cell-muted">Most Streamed</td>
                                <td>Folk</td>
                                <td>4:24</td>
                                <td>1,520</td>
                                <td><span class="status published">Published</span></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="#editSong" class="icon-btn edit" aria-label="Edit Khalasi"><i class="fa-solid fa-pen"></i></a>
                                        <a href="#deleteSong" class="icon-btn delete" aria-label="Delete Khalasi"><i class="fa-solid fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td class="cell-muted">2</td>
                                <td class="cell-title">Millionare</td>
                                <td>Yo Yo Honey Singh</td>
                                <td class="cell-muted">Party Songs</td>
                                <td>Party</td>
                                <td>3:29</td>
                                <td>980</td>
                                <td><span class="status published">Published</span></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="#editSong" class="icon-btn edit" aria-label="Edit Millionare"><i class="fa-solid fa-pen"></i></a>
                                        <a href="#deleteSong" class="icon-btn delete" aria-label="Delete Millionare"><i class="fa-solid fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td class="cell-muted">3</td>
                                <td class="cell-title">Aari Aari</td>
                                <td>Shashwat Sachdev</td>
                                <td class="cell-muted">Most Streamed</td>
                                <td>Bollywood</td>
                                <td>3:48</td>
                                <td>760</td>
                                <td><span class="status published">Published</span></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="#editSong" class="icon-btn edit" aria-label="Edit Aari Aari"><i class="fa-solid fa-pen"></i></a>
                                        <a href="#deleteSong" class="icon-btn delete" aria-label="Delete Aari Aari"><i class="fa-solid fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td class="cell-muted">4</td>
                                <td class="cell-title">Blinding Lights</td>
                                <td>The Weeknd</td>
                                <td class="cell-muted">Most Streamed</td>
                                <td>Pop</td>
                                <td>4:23</td>
                                <td>2,400</td>
                                <td><span class="status published">Published</span></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="#editSong" class="icon-btn edit" aria-label="Edit Blinding Lights"><i class="fa-solid fa-pen"></i></a>
                                        <a href="#deleteSong" class="icon-btn delete" aria-label="Delete Blinding Lights"><i class="fa-solid fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td class="cell-muted">5</td>
                                <td class="cell-title">Tujhe Kitna Chahne Lage</td>
                                <td>Arijit Singh</td>
                                <td class="cell-muted">Romantic Hits</td>
                                <td>Romance</td>
                                <td>4:53</td>
                                <td>1,810</td>
                                <td><span class="status draft">Draft</span></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="#editSong" class="icon-btn edit" aria-label="Edit Tujhe Kitna Chahne Lage"><i class="fa-solid fa-pen"></i></a>
                                        <a href="#deleteSong" class="icon-btn delete" aria-label="Delete Tujhe Kitna Chahne Lage"><i class="fa-solid fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td class="cell-muted">6</td>
                                <td class="cell-title">Kesariya</td>
                                <td>Arijit Singh</td>
                                <td class="cell-muted">Romantic Hits</td>
                                <td>Romance</td>
                                <td>4:28</td>
                                <td>2,100</td>
                                <td><span class="status published">Published</span></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="#editSong" class="icon-btn edit" aria-label="Edit Kesariya"><i class="fa-solid fa-pen"></i></a>
                                        <a href="#deleteSong" class="icon-btn delete" aria-label="Delete Kesariya"><i class="fa-solid fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td class="cell-muted">7</td>
                                <td class="cell-title">Save Your Tears</td>
                                <td>The Weeknd</td>
                                <td class="cell-muted">Calm</td>
                                <td>Chill</td>
                                <td>3:36</td>
                                <td>1,340</td>
                                <td><span class="status published">Published</span></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="#editSong" class="icon-btn edit" aria-label="Edit Save Your Tears"><i class="fa-solid fa-pen"></i></a>
                                        <a href="#deleteSong" class="icon-btn delete" aria-label="Delete Save Your Tears"><i class="fa-solid fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td class="cell-muted">8</td>
                                <td class="cell-title">Main Agar Kahoon</td>
                                <td>Sonu Nigam</td>
                                <td class="cell-muted">Classic</td>
                                <td>Classic</td>
                                <td>5:11</td>
                                <td>870</td>
                                <td><span class="status published">Published</span></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="#editSong" class="icon-btn edit" aria-label="Edit Main Agar Kahoon"><i class="fa-solid fa-pen"></i></a>
                                        <a href="#deleteSong" class="icon-btn delete" aria-label="Delete Main Agar Kahoon"><i class="fa-solid fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </section>
        </div>

        <!-- ======================= FOOTER ======================= -->
        @include('includes.footer');

    </div>


    <!-- ================= ADD SONG (opens with #addSong) ================= -->
    <div class="modal-overlay" id="addSong">
        <div class="modal-box" role="dialog" aria-labelledby="addTitle">

            <div class="modal-head">
                <h2 id="addTitle">Add song</h2>
                <a href="#" class="modal-close" aria-label="Close"><i class="fa-solid fa-xmark"></i></a>
            </div>

            <form>
                <div class="form-grid">
                    <div class="form-field full">
                        <label for="aTitle">Song title</label>
                        <input type="text" id="aTitle" placeholder="Khalasi">
                    </div>
                    <div class="form-field">
                        <label for="aArtist">Artist</label>
                        <input type="text" id="aArtist" placeholder="Aditya Gadhvi">
                    </div>
                    <div class="form-field">
                        <label for="aAlbum">Album</label>
                        <select id="aAlbum">
                            <option>Romantic Hits</option>
                            <option>Calm</option>
                            <option>Party Songs</option>
                            <option>Classic</option>
                            <option>Most Streamed</option>
                            <option>No album</option>
                        </select>
                    </div>
                    <div class="form-field">
                        <label for="aCategory">Category</label>
                        <select id="aCategory">
                            <option>Bollywood</option>
                            <option>Folk</option>
                            <option>Party</option>
                            <option>Pop</option>
                            <option>Romance</option>
                            <option>Chill</option>
                            <option>Classic</option>
                        </select>
                    </div>
                    <div class="form-field">
                        <label for="aDuration">Duration</label>
                        <input type="text" id="aDuration" placeholder="3:45">
                    </div>
                    <div class="form-field">
                        <label for="aStatus">Status</label>
                        <select id="aStatus">
                            <option>Published</option>
                            <option>Draft</option>
                        </select>
                    </div>
                </div>

                <div class="modal-actions">
                    <a href="#" class="btn-ghost">Cancel</a>
                    <a href="#" class="btn-add">Save song</a>
                </div>
            </form>

        </div>
    </div>


    <!-- ================= EDIT SONG (opens with #editSong) ================= -->
    <div class="modal-overlay" id="editSong">
        <div class="modal-box" role="dialog" aria-labelledby="editTitle">

            <div class="modal-head">
                <h2 id="editTitle">Edit song</h2>
                <a href="#" class="modal-close" aria-label="Close"><i class="fa-solid fa-xmark"></i></a>
            </div>

            <form>
                <div class="form-grid">
                    <div class="form-field full">
                        <label for="eTitle">Song title</label>
                        <input type="text" id="eTitle" value="Khalasi">
                    </div>
                    <div class="form-field">
                        <label for="eArtist">Artist</label>
                        <input type="text" id="eArtist" value="Aditya Gadhvi">
                    </div>
                    <div class="form-field">
                        <label for="eAlbum">Album</label>
                        <select id="eAlbum">
                            <option>Romantic Hits</option>
                            <option>Calm</option>
                            <option>Party Songs</option>
                            <option>Classic</option>
                            <option selected>Most Streamed</option>
                            <option>No album</option>
                        </select>
                    </div>
                    <div class="form-field">
                        <label for="eCategory">Category</label>
                        <select id="eCategory">
                            <option>Bollywood</option>
                            <option selected>Folk</option>
                            <option>Party</option>
                            <option>Pop</option>
                            <option>Romance</option>
                            <option>Chill</option>
                            <option>Classic</option>
                        </select>
                    </div>
                    <div class="form-field">
                        <label for="eDuration">Duration</label>
                        <input type="text" id="eDuration" value="4:24">
                    </div>
                    <div class="form-field">
                        <label for="eStatus">Status</label>
                        <select id="eStatus">
                            <option selected>Published</option>
                            <option>Draft</option>
                        </select>
                    </div>
                </div>

                <div class="modal-actions">
                    <a href="#" class="btn-ghost">Cancel</a>
                    <a href="#" class="btn-add">Save changes</a>
                </div>
            </form>

        </div>
    </div>


    <!-- ============== DELETE CONFIRM (opens with #deleteSong) ============== -->
    <div class="modal-overlay" id="deleteSong">
        <div class="modal-box" role="dialog" aria-labelledby="deleteTitle">

            <div class="modal-head">
                <h2 id="deleteTitle">Delete song</h2>
                <a href="#" class="modal-close" aria-label="Close"><i class="fa-solid fa-xmark"></i></a>
            </div>

            <p class="modal-text">This song will be removed from the library. This cannot be undone.</p>

            <div class="modal-actions">
                <a href="#" class="btn-ghost">Cancel</a>
                <a href="#" class="btn-add btn-danger">Delete song</a>
            </div>

        </div>
    </div>

</body>

</html>
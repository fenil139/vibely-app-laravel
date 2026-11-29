<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Vibely | Artists</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/dashboard.css') }}">
    <link rel="stylesheet" href="dashboard-extra.css">
    <link rel="stylesheet" href="{{ asset('assets/css/songs.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/artist.css') }}s">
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
                    <h1 class="page-title">Artists</h1>
                    <p class="page-subtitle">Manage the artists listed on Vibely.</p>
                </div>
                <a href="#addArtist" class="btn-add">
                    <i class="fa-solid fa-plus"></i> Add artist
                </a>
            </div>

            <section class="panel">

                <!-- Search + filters (display only, no JavaScript) -->
                <div class="toolbar">
                    <label class="search-box">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="search" placeholder="Search by artist name">
                    </label>
                    <select aria-label="Filter by genre">
                        <option>All genres</option>
                        <option>Bollywood</option>
                        <option>Pop</option>
                        <option>Folk</option>
                        <option>Party</option>
                        <option>Classic</option>
                    </select>
                    <select aria-label="Filter by status">
                        <option>All statuses</option>
                        <option>Active</option>
                        <option>Inactive</option>
                    </select>
                    <span class="result-count">Showing 10 of 10 artists</span>
                </div>

                <!-- Artists table -->
                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Artist</th>
                                <th>Genre</th>
                                <th>Songs</th>
                                <th>Total plays</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="cell-muted">1</td>
                                <td><div class="artist-cell"><span class="avatar-sm">AS</span> Arijit Singh</div></td>
                                <td>Bollywood</td>
                                <td>4</td>
                                <td>4,200</td>
                                <td><span class="status active">Active</span></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="#editArtist" class="icon-btn edit" aria-label="Edit Arijit Singh"><i class="fa-solid fa-pen"></i></a>
                                        <a href="#deleteArtist" class="icon-btn delete" aria-label="Delete Arijit Singh"><i class="fa-solid fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td class="cell-muted">2</td>
                                <td><div class="artist-cell"><span class="avatar-sm">SG</span> Shreya Ghoshal</div></td>
                                <td>Bollywood</td>
                                <td>2</td>
                                <td>1,700</td>
                                <td><span class="status active">Active</span></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="#editArtist" class="icon-btn edit" aria-label="Edit Shreya Ghoshal"><i class="fa-solid fa-pen"></i></a>
                                        <a href="#deleteArtist" class="icon-btn delete" aria-label="Delete Shreya Ghoshal"><i class="fa-solid fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td class="cell-muted">3</td>
                                <td><div class="artist-cell"><span class="avatar-sm">TW</span> The Weeknd</div></td>
                                <td>Pop</td>
                                <td>3</td>
                                <td>3,600</td>
                                <td><span class="status active">Active</span></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="#editArtist" class="icon-btn edit" aria-label="Edit The Weeknd"><i class="fa-solid fa-pen"></i></a>
                                        <a href="#deleteArtist" class="icon-btn delete" aria-label="Delete The Weeknd"><i class="fa-solid fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td class="cell-muted">4</td>
                                <td><div class="artist-cell"><span class="avatar-sm">SN</span> Sonu Nigam</div></td>
                                <td>Bollywood</td>
                                <td>2</td>
                                <td>1,250</td>
                                <td><span class="status active">Active</span></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="#editArtist" class="icon-btn edit" aria-label="Edit Sonu Nigam"><i class="fa-solid fa-pen"></i></a>
                                        <a href="#deleteArtist" class="icon-btn delete" aria-label="Delete Sonu Nigam"><i class="fa-solid fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td class="cell-muted">5</td>
                                <td><div class="artist-cell"><span class="avatar-sm">ES</span> Ed Sheeran</div></td>
                                <td>Pop</td>
                                <td>1</td>
                                <td>940</td>
                                <td><span class="status active">Active</span></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="#editArtist" class="icon-btn edit" aria-label="Edit Ed Sheeran"><i class="fa-solid fa-pen"></i></a>
                                        <a href="#deleteArtist" class="icon-btn delete" aria-label="Delete Ed Sheeran"><i class="fa-solid fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td class="cell-muted">6</td>
                                <td><div class="artist-cell"><span class="avatar-sm">AR</span> A.R. Rahman</div></td>
                                <td>Bollywood</td>
                                <td>1</td>
                                <td>1,120</td>
                                <td><span class="status active">Active</span></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="#editArtist" class="icon-btn edit" aria-label="Edit A.R. Rahman"><i class="fa-solid fa-pen"></i></a>
                                        <a href="#deleteArtist" class="icon-btn delete" aria-label="Delete A.R. Rahman"><i class="fa-solid fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td class="cell-muted">7</td>
                                <td><div class="artist-cell"><span class="avatar-sm">AA</span> Atif Aslam</div></td>
                                <td>Bollywood</td>
                                <td>1</td>
                                <td>830</td>
                                <td><span class="status active">Active</span></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="#editArtist" class="icon-btn edit" aria-label="Edit Atif Aslam"><i class="fa-solid fa-pen"></i></a>
                                        <a href="#deleteArtist" class="icon-btn delete" aria-label="Delete Atif Aslam"><i class="fa-solid fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td class="cell-muted">8</td>
                                <td><div class="artist-cell"><span class="avatar-sm">KK</span> Kishore Kumar</div></td>
                                <td>Classic</td>
                                <td>1</td>
                                <td>610</td>
                                <td><span class="status inactive">Inactive</span></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="#editArtist" class="icon-btn edit" aria-label="Edit Kishore Kumar"><i class="fa-solid fa-pen"></i></a>
                                        <a href="#deleteArtist" class="icon-btn delete" aria-label="Delete Kishore Kumar"><i class="fa-solid fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td class="cell-muted">9</td>
                                <td><div class="artist-cell"><span class="avatar-sm">HS</span> Yo Yo Honey Singh</div></td>
                                <td>Party</td>
                                <td>1</td>
                                <td>2,100</td>
                                <td><span class="status active">Active</span></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="#editArtist" class="icon-btn edit" aria-label="Edit Yo Yo Honey Singh"><i class="fa-solid fa-pen"></i></a>
                                        <a href="#deleteArtist" class="icon-btn delete" aria-label="Delete Yo Yo Honey Singh"><i class="fa-solid fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td class="cell-muted">10</td>
                                <td><div class="artist-cell"><span class="avatar-sm">AG</span> Aditya Gadhvi</div></td>
                                <td>Folk</td>
                                <td>2</td>
                                <td>2,900</td>
                                <td><span class="status active">Active</span></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="#editArtist" class="icon-btn edit" aria-label="Edit Aditya Gadhvi"><i class="fa-solid fa-pen"></i></a>
                                        <a href="#deleteArtist" class="icon-btn delete" aria-label="Delete Aditya Gadhvi"><i class="fa-solid fa-trash"></i></a>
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


    <!-- ================ ADD ARTIST (opens with #addArtist) ================ -->
    <div class="modal-overlay" id="addArtist">
        <div class="modal-box" role="dialog" aria-labelledby="addTitle">

            <div class="modal-head">
                <h2 id="addTitle">Add artist</h2>
                <a href="#" class="modal-close" aria-label="Close"><i class="fa-solid fa-xmark"></i></a>
            </div>

            <form>
                <div class="form-grid">
                    <div class="form-field full">
                        <label for="aName">Artist name</label>
                        <input type="text" id="aName" placeholder="Arijit Singh">
                    </div>
                    <div class="form-field">
                        <label for="aGenre">Genre</label>
                        <select id="aGenre">
                            <option>Bollywood</option>
                            <option>Pop</option>
                            <option>Folk</option>
                            <option>Party</option>
                            <option>Classic</option>
                        </select>
                    </div>
                    <div class="form-field">
                        <label for="aStatus">Status</label>
                        <select id="aStatus">
                            <option>Active</option>
                            <option>Inactive</option>
                        </select>
                    </div>
                    <div class="form-field full">
                        <label for="aBio">Short bio</label>
                        <textarea id="aBio" rows="3" placeholder="A few lines about the artist"></textarea>
                    </div>
                </div>

                <div class="modal-actions">
                    <a href="#" class="btn-ghost">Cancel</a>
                    <a href="#" class="btn-add">Save artist</a>
                </div>
            </form>

        </div>
    </div>


    <!-- ============== EDIT ARTIST (opens with #editArtist) ============== -->
    <div class="modal-overlay" id="editArtist">
        <div class="modal-box" role="dialog" aria-labelledby="editTitle">

            <div class="modal-head">
                <h2 id="editTitle">Edit artist</h2>
                <a href="#" class="modal-close" aria-label="Close"><i class="fa-solid fa-xmark"></i></a>
            </div>

            <form>
                <div class="form-grid">
                    <div class="form-field full">
                        <label for="eName">Artist name</label>
                        <input type="text" id="eName" value="Arijit Singh">
                    </div>
                    <div class="form-field">
                        <label for="eGenre">Genre</label>
                        <select id="eGenre">
                            <option selected>Bollywood</option>
                            <option>Pop</option>
                            <option>Folk</option>
                            <option>Party</option>
                            <option>Classic</option>
                        </select>
                    </div>
                    <div class="form-field">
                        <label for="eStatus">Status</label>
                        <select id="eStatus">
                            <option selected>Active</option>
                            <option>Inactive</option>
                        </select>
                    </div>
                    <div class="form-field full">
                        <label for="eBio">Short bio</label>
                        <textarea id="eBio" rows="3">Playback singer known for romantic Bollywood songs.</textarea>
                    </div>
                </div>

                <div class="modal-actions">
                    <a href="#" class="btn-ghost">Cancel</a>
                    <a href="#" class="btn-add">Save changes</a>
                </div>
            </form>

        </div>
    </div>


    <!-- ========== DELETE CONFIRM (opens with #deleteArtist) ========== -->
    <div class="modal-overlay" id="deleteArtist">
        <div class="modal-box" role="dialog" aria-labelledby="deleteTitle">

            <div class="modal-head">
                <h2 id="deleteTitle">Delete artist</h2>
                <a href="#" class="modal-close" aria-label="Close"><i class="fa-solid fa-xmark"></i></a>
            </div>

            <p class="modal-text">This artist will be removed from the library. Their songs will stay but will no longer be linked to an artist. This cannot be undone.</p>

            <div class="modal-actions">
                <a href="#" class="btn-ghost">Cancel</a>
                <a href="#" class="btn-add btn-danger">Delete artist</a>
            </div>

        </div>
    </div>

</body>

</html>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Vibely | Albums</title>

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
                    <h1 class="page-title">Albums</h1>
                    <p class="page-subtitle">Manage the albums that group songs on Vibely.</p>
                </div>
                <a href="#addAlbum" class="btn-add">
                    <i class="fa-solid fa-plus"></i> Add album
                </a>
            </div>

            <section class="panel">

                <!-- Search + filter (display only, no JavaScript) -->
                <div class="toolbar">
                    <label class="search-box">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="search" placeholder="Search by album title">
                    </label>
                    <select aria-label="Filter by status">
                        <option>All statuses</option>
                        <option>Published</option>
                        <option>Draft</option>
                    </select>
                    <span class="result-count">Showing 5 of 5 albums</span>
                </div>

                <!-- Albums table -->
                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Album</th>
                                <th>Description</th>
                                <th>Songs</th>
                                <th>Total plays</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="cell-muted">1</td>
                                <td><div class="artist-cell"><span class="avatar-sm"><i class="fa-solid fa-compact-disc"></i></span> Romantic Hits</div></td>
                                <td class="cell-muted">Love songs for every mood</td>
                                <td>2</td>
                                <td>3,910</td>
                                <td><span class="status published">Published</span></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="#editAlbum" class="icon-btn edit" aria-label="Edit Romantic Hits"><i class="fa-solid fa-pen"></i></a>
                                        <a href="#deleteAlbum" class="icon-btn delete" aria-label="Delete Romantic Hits"><i class="fa-solid fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td class="cell-muted">2</td>
                                <td><div class="artist-cell"><span class="avatar-sm"><i class="fa-solid fa-compact-disc"></i></span> Calm</div></td>
                                <td class="cell-muted">Relaxing tracks</td>
                                <td>1</td>
                                <td>1,340</td>
                                <td><span class="status published">Published</span></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="#editAlbum" class="icon-btn edit" aria-label="Edit Calm"><i class="fa-solid fa-pen"></i></a>
                                        <a href="#deleteAlbum" class="icon-btn delete" aria-label="Delete Calm"><i class="fa-solid fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td class="cell-muted">3</td>
                                <td><div class="artist-cell"><span class="avatar-sm"><i class="fa-solid fa-compact-disc"></i></span> Party Songs</div></td>
                                <td class="cell-muted">High-energy club anthems</td>
                                <td>1</td>
                                <td>980</td>
                                <td><span class="status published">Published</span></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="#editAlbum" class="icon-btn edit" aria-label="Edit Party Songs"><i class="fa-solid fa-pen"></i></a>
                                        <a href="#deleteAlbum" class="icon-btn delete" aria-label="Delete Party Songs"><i class="fa-solid fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td class="cell-muted">4</td>
                                <td><div class="artist-cell"><span class="avatar-sm"><i class="fa-solid fa-compact-disc"></i></span> Classic</div></td>
                                <td class="cell-muted">Timeless favourites</td>
                                <td>1</td>
                                <td>870</td>
                                <td><span class="status published">Published</span></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="#editAlbum" class="icon-btn edit" aria-label="Edit Classic"><i class="fa-solid fa-pen"></i></a>
                                        <a href="#deleteAlbum" class="icon-btn delete" aria-label="Delete Classic"><i class="fa-solid fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td class="cell-muted">5</td>
                                <td><div class="artist-cell"><span class="avatar-sm"><i class="fa-solid fa-compact-disc"></i></span> Most Streamed</div></td>
                                <td class="cell-muted">Top played songs</td>
                                <td>3</td>
                                <td>4,680</td>
                                <td><span class="status published">Published</span></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="#editAlbum" class="icon-btn edit" aria-label="Edit Most Streamed"><i class="fa-solid fa-pen"></i></a>
                                        <a href="#deleteAlbum" class="icon-btn delete" aria-label="Delete Most Streamed"><i class="fa-solid fa-trash"></i></a>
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


    <!-- ================= ADD ALBUM (opens with #addAlbum) ================= -->
    <div class="modal-overlay" id="addAlbum">
        <div class="modal-box" role="dialog" aria-labelledby="addTitle">

            <div class="modal-head">
                <h2 id="addTitle">Add album</h2>
                <a href="#" class="modal-close" aria-label="Close"><i class="fa-solid fa-xmark"></i></a>
            </div>

            <form>
                <div class="form-grid">
                    <div class="form-field full">
                        <label for="aTitle">Album title</label>
                        <input type="text" id="aTitle" placeholder="Romantic Hits">
                    </div>
                    <div class="form-field full">
                        <label for="aDesc">Description</label>
                        <textarea id="aDesc" rows="3" placeholder="A short line about the album"></textarea>
                    </div>
                    <div class="form-field">
                        <label for="aCover">Cover image file</label>
                        <input type="text" id="aCover" placeholder="romantic_album_cover.jpg">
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
                    <a href="#" class="btn-add">Save album</a>
                </div>
            </form>

        </div>
    </div>


    <!-- ============== EDIT ALBUM (opens with #editAlbum) ============== -->
    <div class="modal-overlay" id="editAlbum">
        <div class="modal-box" role="dialog" aria-labelledby="editTitle">

            <div class="modal-head">
                <h2 id="editTitle">Edit album</h2>
                <a href="#" class="modal-close" aria-label="Close"><i class="fa-solid fa-xmark"></i></a>
            </div>

            <form>
                <div class="form-grid">
                    <div class="form-field full">
                        <label for="eTitle">Album title</label>
                        <input type="text" id="eTitle" value="Romantic Hits">
                    </div>
                    <div class="form-field full">
                        <label for="eDesc">Description</label>
                        <textarea id="eDesc" rows="3">Love songs for every mood</textarea>
                    </div>
                    <div class="form-field">
                        <label for="eCover">Cover image file</label>
                        <input type="text" id="eCover" value="romantic_album_cover.jpg">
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


    <!-- ========== DELETE CONFIRM (opens with #deleteAlbum) ========== -->
    <div class="modal-overlay" id="deleteAlbum">
        <div class="modal-box" role="dialog" aria-labelledby="deleteTitle">

            <div class="modal-head">
                <h2 id="deleteTitle">Delete album</h2>
                <a href="#" class="modal-close" aria-label="Close"><i class="fa-solid fa-xmark"></i></a>
            </div>

            <p class="modal-text">This album will be removed from the library. Its songs will stay but will no longer belong to an album. This cannot be undone.</p>

            <div class="modal-actions">
                <a href="#" class="btn-ghost">Cancel</a>
                <a href="#" class="btn-add btn-danger">Delete album</a>
            </div>

        </div>
    </div>

</body>

</html>
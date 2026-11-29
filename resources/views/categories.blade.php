<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Vibely | Categories</title>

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
                    <h1 class="page-title">Categories</h1>
                    <p class="page-subtitle">Manage the moods and genres used to group songs.</p>
                </div>
                <a href="#addCategory" class="btn-add">
                    <i class="fa-solid fa-plus"></i> Add category
                </a>
            </div>

            <section class="panel">

                <!-- Search + filter (display only, no JavaScript) -->
                <div class="toolbar">
                    <label class="search-box">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="search" placeholder="Search by category name">
                    </label>
                    <select aria-label="Filter by status">
                        <option>All statuses</option>
                        <option>Active</option>
                        <option>Inactive</option>
                    </select>
                    <span class="result-count">Showing 8 of 8 categories</span>
                </div>

                <!-- Categories table -->
                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Category</th>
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
                                <td><div class="artist-cell"><span class="avatar-sm"><i class="fa-solid fa-film"></i></span> Bollywood</div></td>
                                <td class="cell-muted">Hindi film songs</td>
                                <td>1</td>
                                <td>760</td>
                                <td><span class="status active">Active</span></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="#editCategory" class="icon-btn edit" aria-label="Edit Bollywood"><i class="fa-solid fa-pen"></i></a>
                                        <a href="#deleteCategory" class="icon-btn delete" aria-label="Delete Bollywood"><i class="fa-solid fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td class="cell-muted">2</td>
                                <td><div class="artist-cell"><span class="avatar-sm"><i class="fa-solid fa-guitar"></i></span> Folk</div></td>
                                <td class="cell-muted">Traditional and Gujarati folk</td>
                                <td>1</td>
                                <td>1,520</td>
                                <td><span class="status active">Active</span></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="#editCategory" class="icon-btn edit" aria-label="Edit Folk"><i class="fa-solid fa-pen"></i></a>
                                        <a href="#deleteCategory" class="icon-btn delete" aria-label="Delete Folk"><i class="fa-solid fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td class="cell-muted">3</td>
                                <td><div class="artist-cell"><span class="avatar-sm"><i class="fa-solid fa-champagne-glasses"></i></span> Party</div></td>
                                <td class="cell-muted">High-energy club anthems</td>
                                <td>1</td>
                                <td>980</td>
                                <td><span class="status active">Active</span></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="#editCategory" class="icon-btn edit" aria-label="Edit Party"><i class="fa-solid fa-pen"></i></a>
                                        <a href="#deleteCategory" class="icon-btn delete" aria-label="Delete Party"><i class="fa-solid fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td class="cell-muted">4</td>
                                <td><div class="artist-cell"><span class="avatar-sm"><i class="fa-solid fa-star"></i></span> Pop</div></td>
                                <td class="cell-muted">Chart-topping pop hits</td>
                                <td>1</td>
                                <td>2,400</td>
                                <td><span class="status active">Active</span></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="#editCategory" class="icon-btn edit" aria-label="Edit Pop"><i class="fa-solid fa-pen"></i></a>
                                        <a href="#deleteCategory" class="icon-btn delete" aria-label="Delete Pop"><i class="fa-solid fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td class="cell-muted">5</td>
                                <td><div class="artist-cell"><span class="avatar-sm"><i class="fa-solid fa-heart"></i></span> Romance</div></td>
                                <td class="cell-muted">Love songs for every mood</td>
                                <td>2</td>
                                <td>3,910</td>
                                <td><span class="status active">Active</span></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="#editCategory" class="icon-btn edit" aria-label="Edit Romance"><i class="fa-solid fa-pen"></i></a>
                                        <a href="#deleteCategory" class="icon-btn delete" aria-label="Delete Romance"><i class="fa-solid fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td class="cell-muted">6</td>
                                <td><div class="artist-cell"><span class="avatar-sm"><i class="fa-solid fa-mug-hot"></i></span> Chill</div></td>
                                <td class="cell-muted">Relaxing tracks to unwind</td>
                                <td>1</td>
                                <td>1,340</td>
                                <td><span class="status active">Active</span></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="#editCategory" class="icon-btn edit" aria-label="Edit Chill"><i class="fa-solid fa-pen"></i></a>
                                        <a href="#deleteCategory" class="icon-btn delete" aria-label="Delete Chill"><i class="fa-solid fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td class="cell-muted">7</td>
                                <td><div class="artist-cell"><span class="avatar-sm"><i class="fa-solid fa-dumbbell"></i></span> Workout</div></td>
                                <td class="cell-muted">Fast tracks for the gym</td>
                                <td>0</td>
                                <td>0</td>
                                <td><span class="status inactive">Inactive</span></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="#editCategory" class="icon-btn edit" aria-label="Edit Workout"><i class="fa-solid fa-pen"></i></a>
                                        <a href="#deleteCategory" class="icon-btn delete" aria-label="Delete Workout"><i class="fa-solid fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td class="cell-muted">8</td>
                                <td><div class="artist-cell"><span class="avatar-sm"><i class="fa-solid fa-record-vinyl"></i></span> Classic</div></td>
                                <td class="cell-muted">Timeless favourites</td>
                                <td>1</td>
                                <td>870</td>
                                <td><span class="status active">Active</span></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="#editCategory" class="icon-btn edit" aria-label="Edit Classic"><i class="fa-solid fa-pen"></i></a>
                                        <a href="#deleteCategory" class="icon-btn delete" aria-label="Delete Classic"><i class="fa-solid fa-trash"></i></a>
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


    <!-- ============== ADD CATEGORY (opens with #addCategory) ============== -->
    <div class="modal-overlay" id="addCategory">
        <div class="modal-box" role="dialog" aria-labelledby="addTitle">

            <div class="modal-head">
                <h2 id="addTitle">Add category</h2>
                <a href="#" class="modal-close" aria-label="Close"><i class="fa-solid fa-xmark"></i></a>
            </div>

            <form>
                <div class="form-grid">
                    <div class="form-field">
                        <label for="aName">Category name</label>
                        <input type="text" id="aName" placeholder="Romance">
                    </div>
                    <div class="form-field">
                        <label for="aStatus">Status</label>
                        <select id="aStatus">
                            <option>Active</option>
                            <option>Inactive</option>
                        </select>
                    </div>
                    <div class="form-field full">
                        <label for="aDesc">Description</label>
                        <textarea id="aDesc" rows="3" placeholder="A short line about this category"></textarea>
                    </div>
                </div>

                <div class="modal-actions">
                    <a href="#" class="btn-ghost">Cancel</a>
                    <a href="#" class="btn-add">Save category</a>
                </div>
            </form>

        </div>
    </div>


    <!-- ============ EDIT CATEGORY (opens with #editCategory) ============ -->
    <div class="modal-overlay" id="editCategory">
        <div class="modal-box" role="dialog" aria-labelledby="editTitle">

            <div class="modal-head">
                <h2 id="editTitle">Edit category</h2>
                <a href="#" class="modal-close" aria-label="Close"><i class="fa-solid fa-xmark"></i></a>
            </div>

            <form>
                <div class="form-grid">
                    <div class="form-field">
                        <label for="eName">Category name</label>
                        <input type="text" id="eName" value="Bollywood">
                    </div>
                    <div class="form-field">
                        <label for="eStatus">Status</label>
                        <select id="eStatus">
                            <option selected>Active</option>
                            <option>Inactive</option>
                        </select>
                    </div>
                    <div class="form-field full">
                        <label for="eDesc">Description</label>
                        <textarea id="eDesc" rows="3">Hindi film songs</textarea>
                    </div>
                </div>

                <div class="modal-actions">
                    <a href="#" class="btn-ghost">Cancel</a>
                    <a href="#" class="btn-add">Save changes</a>
                </div>
            </form>

        </div>
    </div>


    <!-- ========= DELETE CONFIRM (opens with #deleteCategory) ========= -->
    <div class="modal-overlay" id="deleteCategory">
        <div class="modal-box" role="dialog" aria-labelledby="deleteTitle">

            <div class="modal-head">
                <h2 id="deleteTitle">Delete category</h2>
                <a href="#" class="modal-close" aria-label="Close"><i class="fa-solid fa-xmark"></i></a>
            </div>

            <p class="modal-text">This category will be removed. Songs in it will stay but will have no category until you assign a new one. This cannot be undone.</p>

            <div class="modal-actions">
                <a href="#" class="btn-ghost">Cancel</a>
                <a href="#" class="btn-add btn-danger">Delete category</a>
            </div>

        </div>
    </div>

</body>

</html>
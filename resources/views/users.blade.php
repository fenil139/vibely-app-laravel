<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Vibely | Users</title>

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
                    <h1 class="page-title">Users</h1>
                    <p class="page-subtitle">See who signed up, change their plan, or block an account.</p>
                </div>
                <a href="#addUser" class="btn-add">
                    <i class="fa-solid fa-plus"></i> Add user
                </a>
            </div>

            <section class="panel">

                <!-- Search + filters (display only, no JavaScript) -->
                <div class="toolbar">
                    <label class="search-box">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="search" placeholder="Search by name or email">
                    </label>
                    <select aria-label="Filter by plan">
                        <option>All plans</option>
                        <option>Free</option>
                        <option>Premium</option>
                    </select>
                    <select aria-label="Filter by status">
                        <option>All statuses</option>
                        <option>Active</option>
                        <option>Blocked</option>
                    </select>
                    <span class="result-count">Showing 8 users</span>
                </div>

                <!-- Users table -->
                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>User</th>
                                <th>Email</th>
                                <th>Joined</th>
                                <th>Plan</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="cell-muted">1</td>
                                <td><div class="artist-cell"><span class="avatar-sm">RP</span> Riya Patel</div></td>
                                <td class="cell-muted">riya@example.com</td>
                                <td>2 Oct 2026</td>
                                <td><span class="status free">Free</span></td>
                                <td><span class="status active">Active</span></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="#editUser" class="icon-btn edit" aria-label="Edit Riya Patel"><i class="fa-solid fa-pen"></i></a>
                                        <a href="#deleteUser" class="icon-btn delete" aria-label="Delete Riya Patel"><i class="fa-solid fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td class="cell-muted">2</td>
                                <td><div class="artist-cell"><span class="avatar-sm">AS</span> Aman Shah</div></td>
                                <td class="cell-muted">aman@example.com</td>
                                <td>11 Oct 2026</td>
                                <td><span class="status free">Free</span></td>
                                <td><span class="status blocked">Blocked</span></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="#editUser" class="icon-btn edit" aria-label="Edit Aman Shah"><i class="fa-solid fa-pen"></i></a>
                                        <a href="#deleteUser" class="icon-btn delete" aria-label="Delete Aman Shah"><i class="fa-solid fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td class="cell-muted">3</td>
                                <td><div class="artist-cell"><span class="avatar-sm">NM</span> Neha Mehta</div></td>
                                <td class="cell-muted">neha@example.com</td>
                                <td>14 Oct 2026</td>
                                <td><span class="status premium">Premium</span></td>
                                <td><span class="status active">Active</span></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="#editUser" class="icon-btn edit" aria-label="Edit Neha Mehta"><i class="fa-solid fa-pen"></i></a>
                                        <a href="#deleteUser" class="icon-btn delete" aria-label="Delete Neha Mehta"><i class="fa-solid fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td class="cell-muted">4</td>
                                <td><div class="artist-cell"><span class="avatar-sm">RJ</span> Rahul Joshi</div></td>
                                <td class="cell-muted">rahul@example.com</td>
                                <td>19 Oct 2026</td>
                                <td><span class="status free">Free</span></td>
                                <td><span class="status active">Active</span></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="#editUser" class="icon-btn edit" aria-label="Edit Rahul Joshi"><i class="fa-solid fa-pen"></i></a>
                                        <a href="#deleteUser" class="icon-btn delete" aria-label="Delete Rahul Joshi"><i class="fa-solid fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td class="cell-muted">5</td>
                                <td><div class="artist-cell"><span class="avatar-sm">PD</span> Pooja Desai</div></td>
                                <td class="cell-muted">pooja@example.com</td>
                                <td>23 Oct 2026</td>
                                <td><span class="status premium">Premium</span></td>
                                <td><span class="status active">Active</span></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="#editUser" class="icon-btn edit" aria-label="Edit Pooja Desai"><i class="fa-solid fa-pen"></i></a>
                                        <a href="#deleteUser" class="icon-btn delete" aria-label="Delete Pooja Desai"><i class="fa-solid fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td class="cell-muted">6</td>
                                <td><div class="artist-cell"><span class="avatar-sm">KT</span> Karan Trivedi</div></td>
                                <td class="cell-muted">karan@example.com</td>
                                <td>27 Oct 2026</td>
                                <td><span class="status free">Free</span></td>
                                <td><span class="status active">Active</span></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="#editUser" class="icon-btn edit" aria-label="Edit Karan Trivedi"><i class="fa-solid fa-pen"></i></a>
                                        <a href="#deleteUser" class="icon-btn delete" aria-label="Delete Karan Trivedi"><i class="fa-solid fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td class="cell-muted">7</td>
                                <td><div class="artist-cell"><span class="avatar-sm">SP</span> Sneha Parmar</div></td>
                                <td class="cell-muted">sneha@example.com</td>
                                <td>1 Nov 2026</td>
                                <td><span class="status free">Free</span></td>
                                <td><span class="status active">Active</span></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="#editUser" class="icon-btn edit" aria-label="Edit Sneha Parmar"><i class="fa-solid fa-pen"></i></a>
                                        <a href="#deleteUser" class="icon-btn delete" aria-label="Delete Sneha Parmar"><i class="fa-solid fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td class="cell-muted">8</td>
                                <td><div class="artist-cell"><span class="avatar-sm">DS</span> Dev Solanki</div></td>
                                <td class="cell-muted">dev@example.com</td>
                                <td>4 Nov 2026</td>
                                <td><span class="status premium">Premium</span></td>
                                <td><span class="status blocked">Blocked</span></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="#editUser" class="icon-btn edit" aria-label="Edit Dev Solanki"><i class="fa-solid fa-pen"></i></a>
                                        <a href="#deleteUser" class="icon-btn delete" aria-label="Delete Dev Solanki"><i class="fa-solid fa-trash"></i></a>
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


    <!-- ================ ADD USER (opens with #addUser) ================ -->
    <div class="modal-overlay" id="addUser">
        <div class="modal-box" role="dialog" aria-labelledby="addTitle">

            <div class="modal-head">
                <h2 id="addTitle">Add user</h2>
                <a href="#" class="modal-close" aria-label="Close"><i class="fa-solid fa-xmark"></i></a>
            </div>

            <form>
                <div class="form-grid">
                    <div class="form-field full">
                        <label for="aName">Full name</label>
                        <input type="text" id="aName" placeholder="Riya Patel">
                    </div>
                    <div class="form-field full">
                        <label for="aEmail">Email</label>
                        <input type="email" id="aEmail" placeholder="riya@example.com">
                    </div>
                    <div class="form-field">
                        <label for="aPlan">Plan</label>
                        <select id="aPlan">
                            <option>Free</option>
                            <option>Premium</option>
                        </select>
                    </div>
                    <div class="form-field">
                        <label for="aStatus">Status</label>
                        <select id="aStatus">
                            <option>Active</option>
                            <option>Blocked</option>
                        </select>
                    </div>
                </div>

                <div class="modal-actions">
                    <a href="#" class="btn-ghost">Cancel</a>
                    <a href="#" class="btn-add">Save user</a>
                </div>
            </form>

        </div>
    </div>


    <!-- ============== EDIT USER (opens with #editUser) ============== -->
    <div class="modal-overlay" id="editUser">
        <div class="modal-box" role="dialog" aria-labelledby="editTitle">

            <div class="modal-head">
                <h2 id="editTitle">Edit user</h2>
                <a href="#" class="modal-close" aria-label="Close"><i class="fa-solid fa-xmark"></i></a>
            </div>

            <form>
                <div class="form-grid">
                    <div class="form-field full">
                        <label for="eName">Full name</label>
                        <input type="text" id="eName" value="Riya Patel">
                    </div>
                    <div class="form-field full">
                        <label for="eEmail">Email</label>
                        <input type="email" id="eEmail" value="riya@example.com">
                    </div>
                    <div class="form-field">
                        <label for="ePlan">Plan</label>
                        <select id="ePlan">
                            <option selected>Free</option>
                            <option>Premium</option>
                        </select>
                    </div>
                    <div class="form-field">
                        <label for="eStatus">Status</label>
                        <select id="eStatus">
                            <option selected>Active</option>
                            <option>Blocked</option>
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


    <!-- ========== DELETE CONFIRM (opens with #deleteUser) ========== -->
    <div class="modal-overlay" id="deleteUser">
        <div class="modal-box" role="dialog" aria-labelledby="deleteTitle">

            <div class="modal-head">
                <h2 id="deleteTitle">Delete user</h2>
                <a href="#" class="modal-close" aria-label="Close"><i class="fa-solid fa-xmark"></i></a>
            </div>

            <p class="modal-text">This account and its favorites and playlists will be removed. To stop someone from signing in without deleting their data, set their status to Blocked instead. This cannot be undone.</p>

            <div class="modal-actions">
                <a href="#" class="btn-ghost">Cancel</a>
                <a href="#" class="btn-add btn-danger">Delete user</a>
            </div>

        </div>
    </div>

</body>

</html>
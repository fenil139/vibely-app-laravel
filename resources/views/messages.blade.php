<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Vibely | Messages</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/dashboard.css') }}">
    <link rel="stylesheet" href="dashboard-extra.css">
    <link rel="stylesheet" href="{{ asset('assets/css/songs.css') }}.css">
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
                    <h1 class="page-title">Messages</h1>
                    <p class="page-subtitle">Messages sent from the Contact page. 3 are waiting for a reply.</p>
                </div>
            </div>

            <section class="panel">

                <!-- Search + filter (display only, no JavaScript) -->
                <div class="toolbar">
                    <label class="search-box">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="search" placeholder="Search by name, email or subject">
                    </label>
                    <select aria-label="Filter by status">
                        <option>All messages</option>
                        <option>New</option>
                        <option>Read</option>
                    </select>
                    <span class="result-count">Showing 6 messages</span>
                </div>

                <!-- Messages table -->
                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>From</th>
                                <th>Subject</th>
                                <th>Message</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="cell-muted">1</td>
                                <td><div class="artist-cell"><span class="avatar-sm">NM</span> Neha Mehta</div></td>
                                <td class="cell-title">Add more songs</td>
                                <td class="cell-preview">Please add more Gujarati songs.</td>
                                <td>1 Nov 2026</td>
                                <td><span class="status new">New</span></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="#viewMessage" class="icon-btn edit" aria-label="Open message from Neha Mehta"><i class="fa-solid fa-eye"></i></a>
                                        <a href="#deleteMessage" class="icon-btn delete" aria-label="Delete message from Neha Mehta"><i class="fa-solid fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td class="cell-muted">2</td>
                                <td><div class="artist-cell"><span class="avatar-sm">RJ</span> Rahul Joshi</div></td>
                                <td class="cell-title">Album page problem</td>
                                <td class="cell-preview">The Calm album page is not loading.</td>
                                <td>30 Oct 2026</td>
                                <td><span class="status new">New</span></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="#viewMessage" class="icon-btn edit" aria-label="Open message from Rahul Joshi"><i class="fa-solid fa-eye"></i></a>
                                        <a href="#deleteMessage" class="icon-btn delete" aria-label="Delete message from Rahul Joshi"><i class="fa-solid fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td class="cell-muted">3</td>
                                <td><div class="artist-cell"><span class="avatar-sm">PD</span> Pooja Desai</div></td>
                                <td class="cell-title">Thank you</td>
                                <td class="cell-preview">Thank you, I love the playlists.</td>
                                <td>28 Oct 2026</td>
                                <td><span class="status read">Read</span></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="#viewMessage" class="icon-btn edit" aria-label="Open message from Pooja Desai"><i class="fa-solid fa-eye"></i></a>
                                        <a href="#deleteMessage" class="icon-btn delete" aria-label="Delete message from Pooja Desai"><i class="fa-solid fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td class="cell-muted">4</td>
                                <td><div class="artist-cell"><span class="avatar-sm">SP</span> Sneha Parmar</div></td>
                                <td class="cell-title">Cannot log in</td>
                                <td class="cell-preview">I forgot my password. How can I reset it?</td>
                                <td>27 Oct 2026</td>
                                <td><span class="status new">New</span></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="#viewMessage" class="icon-btn edit" aria-label="Open message from Sneha Parmar"><i class="fa-solid fa-eye"></i></a>
                                        <a href="#deleteMessage" class="icon-btn delete" aria-label="Delete message from Sneha Parmar"><i class="fa-solid fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td class="cell-muted">5</td>
                                <td><div class="artist-cell"><span class="avatar-sm">AS</span> Aman Shah</div></td>
                                <td class="cell-title">Account blocked</td>
                                <td class="cell-preview">My account is blocked. Can you tell me why?</td>
                                <td>25 Oct 2026</td>
                                <td><span class="status read">Read</span></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="#viewMessage" class="icon-btn edit" aria-label="Open message from Aman Shah"><i class="fa-solid fa-eye"></i></a>
                                        <a href="#deleteMessage" class="icon-btn delete" aria-label="Delete message from Aman Shah"><i class="fa-solid fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td class="cell-muted">6</td>
                                <td><div class="artist-cell"><span class="avatar-sm">KT</span> Karan Trivedi</div></td>
                                <td class="cell-title">Song request</td>
                                <td class="cell-preview">Could you add more songs by Atif Aslam?</td>
                                <td>22 Oct 2026</td>
                                <td><span class="status read">Read</span></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="#viewMessage" class="icon-btn edit" aria-label="Open message from Karan Trivedi"><i class="fa-solid fa-eye"></i></a>
                                        <a href="#deleteMessage" class="icon-btn delete" aria-label="Delete message from Karan Trivedi"><i class="fa-solid fa-trash"></i></a>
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


    <!-- ============ VIEW MESSAGE (opens with #viewMessage) ============ -->
    <div class="modal-overlay" id="viewMessage">
        <div class="modal-box" role="dialog" aria-labelledby="viewTitle">

            <div class="modal-head">
                <h2 id="viewTitle">Message</h2>
                <a href="#" class="modal-close" aria-label="Close"><i class="fa-solid fa-xmark"></i></a>
            </div>

            <dl class="detail-list">
                <div>
                    <dt>From</dt>
                    <dd>Neha Mehta</dd>
                </div>
                <div>
                    <dt>Email</dt>
                    <dd>neha@example.com</dd>
                </div>
                <div>
                    <dt>Subject</dt>
                    <dd>Add more songs</dd>
                </div>
                <div>
                    <dt>Date</dt>
                    <dd>1 Nov 2026</dd>
                </div>
            </dl>

            <p class="message-body">Please add more Gujarati songs.</p>

            <div class="modal-actions">
                <a href="#" class="btn-ghost">Close</a>
                <a href="mailto:neha@example.com?subject=Re: Add more songs" class="btn-add">
                    <i class="fa-solid fa-reply"></i> Reply by email
                </a>
            </div>

        </div>
    </div>


    <!-- ========= DELETE CONFIRM (opens with #deleteMessage) ========= -->
    <div class="modal-overlay" id="deleteMessage">
        <div class="modal-box" role="dialog" aria-labelledby="deleteTitle">

            <div class="modal-head">
                <h2 id="deleteTitle">Delete message</h2>
                <a href="#" class="modal-close" aria-label="Close"><i class="fa-solid fa-xmark"></i></a>
            </div>

            <p class="modal-text">This message will be removed from the inbox. This cannot be undone.</p>

            <div class="modal-actions">
                <a href="#" class="btn-ghost">Cancel</a>
                <a href="#" class="btn-add btn-danger">Delete message</a>
            </div>

        </div>
    </div>

</body>

</html>
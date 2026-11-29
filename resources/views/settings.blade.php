<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Vibely | Settings</title>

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
                    <h1 class="page-title">Settings</h1>
                    <p class="page-subtitle">Update your admin account and how Vibely behaves.</p>
                </div>
            </div>

            <div class="settings-grid">

                <!-- Admin profile -->
                <section class="panel">
                    <div class="panel-head">
                        <h2>Admin profile</h2>
                    </div>

                    <form>
                        <div class="form-grid">
                            <div class="form-field full">
                                <label for="pName">Full name</label>
                                <input type="text" id="pName" value="Admin">
                            </div>
                            <div class="form-field full">
                                <label for="pEmail">Email</label>
                                <input type="email" id="pEmail" value="admin@vibely.com">
                            </div>
                            <div class="form-field full">
                                <label for="pRole">Role</label>
                                <input type="text" id="pRole" value="Administrator" readonly>
                            </div>
                        </div>

                        <div class="panel-actions">
                            <a href="#" class="btn-add">Save profile</a>
                        </div>
                    </form>
                </section>

                <!-- Change password -->
                <section class="panel">
                    <div class="panel-head">
                        <h2>Change password</h2>
                    </div>

                    <p class="panel-note">Use at least 8 characters, with letters and numbers.</p>

                    <form>
                        <div class="form-grid">
                            <div class="form-field full">
                                <label for="cPass">Current password</label>
                                <input type="password" id="cPass" autocomplete="current-password">
                            </div>
                            <div class="form-field">
                                <label for="nPass">New password</label>
                                <input type="password" id="nPass" autocomplete="new-password">
                            </div>
                            <div class="form-field">
                                <label for="rPass">Confirm new password</label>
                                <input type="password" id="rPass" autocomplete="new-password">
                            </div>
                        </div>

                        <div class="panel-actions">
                            <a href="#" class="btn-add">Update password</a>
                        </div>
                    </form>
                </section>

                <!-- Site settings -->
                <section class="panel">
                    <div class="panel-head">
                        <h2>Site settings</h2>
                    </div>

                    <form>
                        <div class="form-grid">
                            <div class="form-field">
                                <label for="sName">Site name</label>
                                <input type="text" id="sName" value="Vibely">
                            </div>
                            <div class="form-field">
                                <label for="sLang">Default language</label>
                                <select id="sLang">
                                    <option selected>English</option>
                                    <option>Hindi</option>
                                    <option>Gujarati</option>
                                </select>
                            </div>
                            <div class="form-field full">
                                <label for="sTag">Tagline</label>
                                <input type="text" id="sTag" value="Music for every mood">
                            </div>
                            <div class="form-field full">
                                <label for="sMail">Support email</label>
                                <input type="email" id="sMail" value="support@vibely.com">
                            </div>
                        </div>

                        <div class="panel-actions">
                            <a href="#" class="btn-add">Save site settings</a>
                        </div>
                    </form>
                </section>

                <!-- Preferences -->
                <section class="panel">
                    <div class="panel-head">
                        <h2>Preferences</h2>
                    </div>

                    <label class="switch-row">
                        <span>
                            <strong>Email me about new messages</strong>
                            <small>Get an email when someone uses the Contact page.</small>
                        </span>
                        <span class="switch">
                            <input type="checkbox" checked>
                            <i class="slider"></i>
                        </span>
                    </label>

                    <label class="switch-row">
                        <span>
                            <strong>Alert me about new sign-ups</strong>
                            <small>Show a notification each time a user registers.</small>
                        </span>
                        <span class="switch">
                            <input type="checkbox" checked>
                            <i class="slider"></i>
                        </span>
                    </label>

                    <label class="switch-row">
                        <span>
                            <strong>Show draft songs on the site</strong>
                            <small>Draft songs stay hidden from visitors when this is off.</small>
                        </span>
                        <span class="switch">
                            <input type="checkbox">
                            <i class="slider"></i>
                        </span>
                    </label>

                    <label class="switch-row">
                        <span>
                            <strong>Maintenance mode</strong>
                            <small>Visitors see a "back soon" page while you make changes.</small>
                        </span>
                        <span class="switch">
                            <input type="checkbox">
                            <i class="slider"></i>
                        </span>
                    </label>

                    <div class="panel-actions">
                        <a href="#" class="btn-add">Save preferences</a>
                    </div>
                </section>

            </div>
        </div>

        <!-- ======================= FOOTER ======================= -->
        @include('includes.footer');

    </div>

</body>

</html>
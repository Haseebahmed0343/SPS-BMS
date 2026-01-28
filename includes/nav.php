<?php
session_start();
?>

<header id="page-topbar">
    <div class="navbar-header">
        <div class="d-flex">
            <!-- LOGO -->
            <div class="navbar-brand-box horizontal-logo">
                <a href="index.html" class="logo logo-dark">
                    <span class="logo-sm text-light fs-1">
                        SPS &nbsp;BMS
                    </span>
                    <span class="logo-lg text-light fs-1">
                        SPS &nbsp;BMS
                    </span>
                </a>

                <a href="index.html" class="logo logo-light">
                    <span class="logo-sm text-light fs-1">
                        SPS &nbsp;BMS
                    </span>
                    <span class="logo-lg text-light fs-3">
                        SPS &nbsp;BMS
                    </span>
                </a>
            </div>
        </div>

        <div class="d-flex align-items-center">
            <div class="ms-1 header-item d-none d-sm-flex">
                <button type="button" class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle"
                    data-toggle="fullscreen">
                    <i class='bx bx-fullscreen fs-22'></i>
                </button>
            </div>

            <div class="ms-1 header-item d-none d-sm-flex">
                <button type="button"
                    class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle light-dark-mode">
                    <i class='bx bx-moon fs-22'></i>
                </button>
            </div>
            <div class="dropdown ms-sm-3 header-item topbar-user">
                <button type="button" class="btn" id="page-header-user-dropdown" data-bs-toggle="dropdown"
                    aria-haspopup="true" aria-expanded="false">
                    <span class="d-flex align-items-center">
                        <img class="rounded-circle header-profile-user"
                            src="<?php echo $app_path.'assets/uploaded_files/employ-management/'.htmlspecialchars(basename($_SESSION['emp_picture'])); ?>" alt="Header Avatar">
                        <span class="text-start ms-xl-2">
                            <?php
                            echo '<span class="d-none d-xl-inline-block ms-1 fw-medium user-name-text">' . htmlspecialchars($_SESSION['emp_name']) . '</span>
                            <span class="d-none d-xl-block ms-1 fs-12 text-muted user-name-sub-text">' . htmlspecialchars($_SESSION['role_name']) . '</span>';
                            ?>
                        </span>
                    </span>
                </button>
                <div class="dropdown-menu dropdown-menu-end">
                    <!-- item-->
                    <h6 class="dropdown-header">Welcome <?= htmlspecialchars($_SESSION['emp_name']) ?></h6>
                    <a class="dropdown-item" href="pages-profile.html"><i
                            class="mdi mdi-account-circle text-muted fs-16 align-middle me-1"></i> <span
                            class="align-middle">Profile</span></a>
                    <a class="dropdown-item" href="apps-chat.html"><i
                            class="mdi mdi-message-text-outline text-muted fs-16 align-middle me-1"></i>
                        <span class="align-middle">Messages</span></a>
                    <a class="dropdown-item" href="apps-tasks-kanban.html"><i
                            class="mdi mdi-calendar-check-outline text-muted fs-16 align-middle me-1"></i>
                        <span class="align-middle">Taskboard</span></a>
                    <a class="dropdown-item" href="pages-faqs.html"><i
                            class="mdi mdi-lifebuoy text-muted fs-16 align-middle me-1"></i> <span
                            class="align-middle">Help</span></a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="pages-profile.html"><i
                            class="mdi mdi-wallet text-muted fs-16 align-middle me-1"></i> <span
                            class="align-middle">Balance : <b>$5971.67</b></span></a>
                    <a class="dropdown-item" href="pages-profile-settings.html"><span
                            class="badge bg-soft-success text-success mt-1 float-end">New</span><i
                            class="mdi mdi-cog-outline text-muted fs-16 align-middle me-1"></i> <span
                            class="align-middle">Settings</span></a>
                    <a class="dropdown-item" href="auth-lockscreen-basic.html"><i
                            class="mdi mdi-lock text-muted fs-16 align-middle me-1"></i> <span class="align-middle">Lock
                            screen</span></a>
                    <a class="dropdown-item" href="<?= $app_path ?>logout.php"><i
                            class="mdi mdi-logout text-muted fs-16 align-middle me-1"></i> <span class="align-middle"
                            data-key="t-logout">Logout</span></a>
                </div>
            </div>
        </div>
    </div>
</header>
<!-- ========== App Menu ========== -->
<div class="app-menu navbar-menu">
    <div id="scrollbar">

        <ul class="navbar-nav" id="navbar-nav">
            <!-- <li class="menu-title"><span data-key="t-menu">Menu</span></li> -->
            <li class="nav-item">
                <a class="nav-link menu-link <?php if ($current_tab === 'home') { echo 'active'; } ?>" href="<?= $app_path ?>modules/index.php">
                    <i class="fa-solid fa-house"></i> <span data-key="t-landing">Home</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link menu-link collapsed <?php if ($current_tab === 'hr') { echo 'active'; } ?>" href="#" data-bs-toggle="collapse" role="button"
                    aria-expanded="false" aria-controls="sidebarDashboards">
                    <i class="fa-solid fa-users"></i> <span data-key="t-dashboards">HR</span>
                </a>
                <div class="collapse menu-dropdown" id="sidebarDashboards">
                    <ul class="nav nav-sm flex-column">
                        <li class="nav-item">
                            <a href="<?= $app_path ?>modules/employ-management/index.php" class="nav-link <?php if ($current_page === 'employee-management') { echo 'active'; } ?>"
                                data-key="t-analytics">Employ Managment</a>
                        </li>
                    </ul>
                </div>
            </li>

            <li class="nav-item">
                <a class="nav-link menu-link collapsed" href="#sidebarApps" data-bs-toggle="collapse" role="button"
                    aria-expanded="false" aria-controls="sidebarApps">
                    <i class="bi bi-credit-card"></i> <span data-key="t-apps">Accounting</span>
                </a>
                <div class="collapse menu-dropdown" id="sidebarApps">
                    <ul class="nav nav-sm flex-column">

                    </ul>
                </div>
            </li>

            <li class="nav-item">
                <a class="nav-link menu-link collapsed" href="#sidebarLayouts" data-bs-toggle="collapse" role="button"
                    aria-expanded="false" aria-controls="sidebarLayouts">
                    <i class="fa-solid fa-gavel"></i> <span data-key="t-layouts">Legal</span>
                </a>
                <div class="collapse menu-dropdown" id="sidebarLayouts">
                    <ul class="nav nav-sm flex-column">

                    </ul>
                </div>
            </li>

            <li class="nav-item">
                <a class="nav-link menu-link collapsed" href="#sidebarAuth" data-bs-toggle="collapse" role="button"
                    aria-expanded="false" aria-controls="sidebarAuth">
                    <i class="fa-solid fa-microchip"></i> <span data-key="t-authentication">IT</span>
                </a>
                <div class="collapse menu-dropdown" id="sidebarAuth">
                    <ul class="nav nav-sm flex-column">

                    </ul>
                </div>
            </li>
            <li class="nav-item">
                <a class="nav-link menu-link collapsed" href="#sidebarAuth" data-bs-toggle="collapse" role="button"
                    aria-expanded="false" aria-controls="sidebarAuth">
                    <i class="bi bi-card-text"></i> <span data-key="t-authentication">Services</span>
                </a>
                <div class="collapse menu-dropdown" id="sidebarAuth">
                    <ul class="nav nav-sm flex-column">

                    </ul>
                </div>
            </li>

            <li class="nav-item">
                <a class="nav-link menu-link collapsed" href="#sidebarPages" data-bs-toggle="collapse" role="button"
                    aria-expanded="false" aria-controls="sidebarPages">
                    <i class="bi bi-book-half"></i> <span data-key="t-pages">Education</span>
                </a>
                <div class="collapse menu-dropdown" id="sidebarPages">
                    <ul class="nav nav-sm flex-column">

                    </ul>
                </div>
            </li>

            <li class="nav-item">
                <a class="nav-link menu-link collapsed" href="#sidebarUI" data-bs-toggle="collapse" role="button"
                    aria-expanded="false" aria-controls="sidebarUI">
                    <i class="fa-solid fa-scale-balanced"></i> <span data-key="t-base-ui">Sales</span>
                </a>
                <div class="collapse menu-dropdown" id="sidebarPages">
                    <ul class="nav nav-sm flex-column">

                    </ul>
                </div>
            </li>

            <li class="nav-item">
                <a class="nav-link collapsed" href="#sidebarMore" data-bs-toggle="collapse" role="button"
                    aria-expanded="false" aria-controls="sidebarMore">
                    <i class="bi bi-card-heading"></i>Marketing
                </a>
                <div class="collapse menu-dropdown show" id="sidebarMore">
                    <ul class="nav nav-sm flex-column">

                    </ul>
                </div>
            </li>

            <li class="nav-item">
                <a class="nav-link menu-link collapsed" href="#sidebarUI" data-bs-toggle="collapse" role="button"
                    aria-expanded="false" aria-controls="sidebarUI">
                    <i class="fa-solid fa-flask"></i> <span data-key="t-base-ui">Spinlabs</span>
                </a>
                <div class="collapse menu-dropdown" id="sidebarPages">
                    <ul class="nav nav-sm flex-column">

                    </ul>
                </div>
            </li>

            <li class="nav-item">
                <a class="nav-link menu-link" href="landing.html">
                    <span data-key="t-landing">Jobcode</span>
                </a>
            </li>

        </ul>

        <!-- Sidebar -->
    </div>
</div>
<!-- Left Sidebar End -->
<!-- Vertical Overlay-->
<div class="vertical-overlay"></div>

<!-- ============================================================== -->
<!-- Start right Content here -->
<!-- ============================================================== -->
<?php
    require_once __DIR__ . '/../class/user.php';
    require_once __DIR__ . '/../class/role.php';
    
    $user = $_SESSION['user'] ?? null;
 ?>
<body>
    <div class="container">
        <nav class="navbar md:navbar-expand bg-1">
            <div class="container-fluid">
                <a class="navbar-brand" href="index.php">Ticket Support</a>
                <button class="btn-icon navbar-toggler" type="button" data-bs-toggle="drawer" data-bs-target="#navbarDrawer" aria-controls="navbarDrawer" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon" aria-hidden="true"></span>
                </button>
                <dialog class="drawer drawer-end" tabindex="-1" id="navbarDrawer" aria-labelledby="navbarDrawerLabel">
                    <div class="drawer-header">
                            <h5 class="drawer-title" id="navbarDrawerLabel">Menu</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="drawer" aria-label="Close"></button>
                    </div>
                    <div class="drawer-body mb-2 md:mb-0">
                        <ul class="nav navbar-nav me-auto">
                            <li class="nav-item">
                                <a class="nav-link active" aria-current="page" href="index.php">Home</a>
                            </li>
                            <?php if ($user != NULL):
                                if ($user->isAdmin()):?>
                                    <li class="nav-item">
                                        <a class="nav-link active" aria-current="page" href="managedUser.php">Managed User</a>
                                    </li>
                                <?php endif;?>
                            <?php endif;?>
                        </ul>
                        <ul class="nav justify-content-end">
                            <?php if($user != NULL) :?>
                                <?php if ($user->isAdmin()) :?>
                                    <li class="nav-item">
                                        <button type="button" class="theme-warning btn-solid">
                                            Admin
                                        </button>
                                    </li>
                                <?php endif;?>
                                <?php if ($user->isClient()) :?>
                                    <li class="nav-item">
                                        <button type="button" class="theme-success btn-solid">
                                            Client
                                        </button>
                                    </li>
                                <?php endif;?>
                                <?php if ($user->isTechnician()) :?>
                                    <li class="nav-item">
                                        <button type="button" class="theme-info btn-solid">
                                            Technician
                                        </button>
                                    </li>
                                <?php endif;?>
                            <?php endif;?> 
                            <li class="nav-item">
                                <a class="nav-link active" aria-current="page" href="account.php">Account</a>
                            </li>
                            <?php if($user != NULL) :?>
                                <a href="logout.php">
                                    <button type="button" class="theme-primary btn-outline justify-self-start">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-box-arrow-right" viewBox="0 0 16 16">
                                            <path fill-rule="evenodd" d="M10 12.5a.5.5 0 0 1-.5.5h-8a.5.5 0 0 1-.5-.5v-9a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 .5.5v2a.5.5 0 0 0 1 0v-2A1.5 1.5 0 0 0 9.5 2h-8A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h8a1.5 1.5 0 0 0 1.5-1.5v-2a.5.5 0 0 0-1 0z"/>
                                            <path fill-rule="evenodd" d="M15.854 8.354a.5.5 0 0 0 0-.708l-3-3a.5.5 0 0 0-.708.708L14.293 7.5H5.5a.5.5 0 0 0 0 1h8.793l-2.147 2.146a.5.5 0 0 0 .708.708z"/>
                                        </svg>
                                    </button>
                                </a>
                            <?php endif;?>
                        </ul>
                    </div>
                </dialog>
            </div>
        </nav>
    </div>
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-1a/pXj49ZQ1aHEmrJ+gMw1otqoVsYwlEnlD8mIfY2TV03r20Y0CN7uqx1tQogjPL" crossorigin="anonymous"></script>
</body>
</html>
<nav class="header navbar navbar-light fixed-top bg-white w-100 border-bottom-1 m-0 p-0 border-bottom flex-nowrap">
    <div class="container-fluid d-flex justify-content-between w-100 pt-4 pe-5 pb-4 ps-5">
        <!-- Logo and Brand -->
        <a class="navbar-brand d-flex align-items-center justify-content-center align-self-start gap-2" href="index.php">
            <img src="images/logo-icon.svg" width="28" height="28" class="d-inline-block align-top" alt="">
            <p class="h4 m-0 p-0">PicyBuzz</p>
        </a>

        <!-- Search Bar -->
        <div class="form-group has-search d-flex align-items-center flex-column">
            <form id="search-bar-form" autocomplete="off">
                <div class="autocomplete d-flex align-items-center" style="width:300px;">
                    <span class="bi bi-search form-control-feedback"></span>
                    <input id="search-bar" type="search" class="form-control mr-sm-2 bg-light" placeholder="Search"
                        aria-label="Search">
                </div>
                <ul id="search-results"
                    class="d-flex flex-column align-items-center justify-content-center m-0 p-0 mt-2 p-2 border rounded gap-2 hidden">
                </ul>
            </form>
        </div>

        <!-- Nav Icons and Create Post Button -->
        <div class="d-flex align-items-center gap-3">
            <!-- Home Icon -->
            <a href="index.php" class="text-decoration-none text-dark">
                <i class="bi bi-house-door fs-4"></i>
            </a>
            
            <!-- Messages Icon -->
            <a href="chat/index.php" class="text-decoration-none text-dark">
                <i class="bi bi-chat fs-4"></i>
            </a>
            
            <!-- Notifications Icon -->
            <a href="notifications.php" class="text-decoration-none text-dark">
                <i class="bi bi-bell fs-4"></i>
            </a>
            
            <!-- Settings Icon -->
            <a href="settings.php" class="text-decoration-none text-dark">
                <i class="bi bi-gear fs-4"></i>
            </a>

            <!-- Create Post Button -->
            <button type="button" class="btn btn-primary d-flex align-items-center justify-content-center text-nowrap fw-semibold"
                data-toggle="modal" data-target="#post-modal" id="post-modal-trigger">
                <i class="bi bi-plus fs-4 d-flex me-1"></i>
                Create Post
            </button>
        </div>
    </div>
</nav>

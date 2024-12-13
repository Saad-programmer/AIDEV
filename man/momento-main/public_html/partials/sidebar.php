<?php
require_once('../core/db_functions.php');
require_once('../core/utility_functions.php');

$conn = connect_to_db();
$user_id = $_SESSION['user_id'];
$user_post_count = get_user_post_count($conn, $user_id);
$user_followers = get_user_followers($conn, $user_id);
$user_followers_count = count($user_followers);
$user_following = get_followed_users_by_user($conn, $user_id);
$user_following_count = count($user_following);

$active_page = get_active_page();

$poster_profile_picture = $_SESSION['user_profile_picture_path'];
$profile_pic_compression_settings = "w_500/f_auto,q_auto:eco";
$profile_pic_transformed_url = add_transformation_parameters($poster_profile_picture, $profile_pic_compression_settings);

$user_profile_link = 'user_profile.php?user_id=' . $user_id . '"';
?>

<!-- Sidebar Navigation -->
<nav id="sidebar" class="fixed-top sidebar navbar navbar-light bg-white h-100 border-end p-0">
    <div class="d-flex flex-column position-sticky h-100 w-100">
        <div class="sidebar-container d-flex flex-column h-100 pt-3 pb-3">

            <!-- User Profile -->
            <div class="home-navbar-profile-container d-flex flex-column align-items-center text-center mb-3">
                <a href="<?php echo $user_profile_link; ?>" class="text-decoration-none">
                    <img class="home-navbar-user-profile-picture mb-2" src="<?php echo $profile_pic_transformed_url; ?>"
                        alt="User profile picture">
                    <div class="home-navbar-user-profile-info-container d-flex flex-column justify-content-center">
                        <p class="user-profile-name fs-5 fw-bold p-0 m-0 text-nowrap text-body">
                            <?php echo $_SESSION['user_display_name']; ?>
                        </p>
                        <p class="user-profile-username text-secondary fs-6 p-0 m-0 text-nowrap">
                            <?php echo '@' . $_SESSION['user_username']; ?>
                        </p>
                    </div>
                </a>
            </div>

            <!-- User Profile Information -->
            <div class="d-flex align-items-center justify-content-between navbar-user-info mx-3 mb-3">
                <a href="<?php echo $user_profile_link; ?>" class="text-decoration-none">
                    <div class="d-flex flex-column align-items-center">
                        <p class="fw-bold mb-1 text-body"><?php echo $user_post_count ?></p>
                        <p class="m-0 text-secondary"><?php echo strval($user_post_count) === '1' ? 'Post' : 'Posts' ?></p>
                    </div>
                </a>
                <p class="p-0 m-0"><small>.</small></p>
                <a href="#" class="text-decoration-none">
                    <div class="d-flex flex-column align-items-center">
                        <p class="fw-bold mb-1 text-body" id="sidebar-user-followers-count"><?php echo $user_followers_count ?></p>
                        <p class="m-0 text-secondary"><?php echo strval($user_followers_count) === '1' ? 'Follower' : 'Followers' ?></p>
                    </div>
                </a>
                <p class="p-0 m-0"><small>.</small></p>
                <a href="#" class="text-decoration-none">
                    <div class="d-flex flex-column align-items-center">
                        <p class="fw-bold mb-1 text-body" id="sidebar-user-following-count"><?php echo $user_following_count ?></p>
                        <p class="m-0 text-secondary">Following</p>
                    </div>
                </a>
            </div>

            <!-- User Bio -->
            <div class="mb-4 mx-3 d-flex flex-column align-items-start">
                <p class="user-profile-name fs-6 fw-bold p-0 m-0 mb-2 text-nowrap"><?php echo $_SESSION['user_display_name']; ?></p>
                <p class="sidebar-bio-text m-0 text-secondary fs-6"><?php echo $_SESSION['user_bio']; ?></p>
            </div>

            <!-- Menu Links -->
            <ul class="navbar-menu-links-container d-flex flex-column navbar-nav w-100 ps-0 mb-4">
                <li class="nav-item d-flex mb-2 align-items-center <?php echo ($active_page === 'feed') ? 'fw-semibold active' : ''; ?>">
                    <a class="nav-link d-flex px-2 ms-3 w-100" href="index.php">
                        <i class="nav-link-icon bi <?php echo ($active_page === 'feed') ? 'bi-house-door-fill' : 'bi-house-door'; ?> me-3"></i>
                        Home
                    </a>
                </li>
                <li class="nav-item d-flex align-items-center <?php echo ($active_page === 'profile') ? 'fw-semibold active' : ''; ?>">
                    <a class="nav-link d-flex px-2 ms-3 w-100" href="user_profile.php?user_id=<?php echo $user_id; ?>">
                        <i class="nav-link-icon bi <?php echo ($active_page === 'profile') ? 'bi-person-fill' : 'bi-person'; ?> me-3"></i>
                        Profile
                    </a>
                </li>
                <li class="nav-item d-flex align-items-center <?php echo ($active_page === 'chat') ? 'fw-semibold active' : ''; ?>">
                    <a class="nav-link d-flex px-2 ms-3 w-100" href="chat/index.php">
                        <i class="nav-link-icon bi <?php echo ($active_page === 'chat') ? 'bi-chat-fill' : 'bi-chat'; ?> me-3"></i>
                        Message
                    </a>
                </li>
                <li class="nav-item d-flex align-items-center <?php echo ($active_page === 'settings') ? 'fw-semibold active' : ''; ?>">
                    <a class="nav-link d-flex px-2 ms-3 w-100" href="edit_profile.php">
                        <i class="nav-link-icon bi <?php echo ($active_page === 'settings') ? 'bi-gear-fill' : 'bi-gear'; ?> me-3"></i>
                        Settings
                    </a>
                </li>
            </ul>

            <!-- Logout Link -->
            <div class="w-100 navbar-nav mt-auto">
                <a class="nav-link d-flex px-2 ms-3 w-100" href="logout.php">
                    <i class="nav-link-icon bi bi-box-arrow-right me-3"></i>
                    Logout
                </a>
            </div>
        </div>
    </div>
</nav>

<!-- Toggle Button -->


<style>
    .sidebar {
        background-color: #f8f9fa; /* Light background color for the sidebar */
        box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.1); /* Subtle shadow for depth */
        width: 240px; /* Set a fixed width for a modern sidebar */
        transition: transform 0.3s ease; /* Add transition for sliding effect */
        transform: translateX(0); /* Default position */
    }

    .sidebar.hidden {
        transform: translateX(-100%); /* Move sidebar off-screen to the left */
    }

    .sidebar-container {
        overflow-y: auto; /* Enable vertical scrolling */
        overflow-x: hidden; /* Prevent horizontal scrolling */
        padding: 0.5rem; /* Reduce padding for a more compact layout */
    }

    .home-navbar-profile-container {
        padding: 0.5rem; /* Reduce padding */
        background-color: #ffffff;
        border-radius: 10px;
        box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        margin-bottom: 0.5rem; /* Reduce margin */
    }

    .home-navbar-user-profile-picture {
        width: 60px; /* Adjust size */
        height: 60px; /* Adjust size */
        border-radius: 50%; /* Make profile picture circular */
        object-fit: cover;
    }

    .user-profile-name {
        color: #333;
        font-weight: bold;
    }

    .user-profile-username {
        color: #6c757d; /* Light gray for the username */
    }

    .navbar-user-info {
        background-color: #ffffff;
        padding: 0.5rem; /* Reduce padding */
        border-radius: 10px;
        box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
    }

    .nav-item a.nav-link {
        color: #333;
        font-size: 0.9rem; /* Slightly larger text */
    }

    .nav-item a.nav-link:hover {
        background-color: #e9ecef; /* Light hover effect */
    }

    .active {
        background-color: #007bff; /* Active link color */
        color: white; /* White text on active link */
    }

    .nav-link-icon {
        font-size: 1.2rem; /* Adjust icon size */
    }
</style>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const sidebar = document.getElementById('sidebar');
        const toggleButton = document.getElementById('toggle-sidebar');

        toggleButton.addEventListener('click', function () {
            sidebar.classList.toggle('hidden'); // Toggle hidden class
        });
    });
</script>

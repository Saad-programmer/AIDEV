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

$poster_profile_picture = $_SESSION['profile_picture_path'];
$profile_pic_compression_settings = "w_500/f_auto,q_auto:eco";
$profile_pic_transformed_url = add_transformation_parameters($poster_profile_picture, $profile_pic_compression_settings);

$user_profile_link = 'user_profile.php?user_id=' . $user_id . '"';

// Fetch other users from the users_table
$query = "SELECT id, username, profile_picture_path, _isonline FROM users_table WHERE id != ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<nav class="fixed-top sidebar navbar navbar-light bg-white h-100 border-end p-0">
    <div class="d-flex flex-column position-sticky h-100 w-100">
        <!-- User's main profile and navigation links code here... -->

    </div>
</nav>

<!-- Right Sidebar: Display Other Users -->
<aside class="fixed-top right-sidebar navbar navbar-light bg-light h-100 border-start p-3" style="right: 0; width: 250px;">
    <div class="sidebar-container d-flex flex-column position-sticky h-100 pt-5 pb-4">
        <h5 class="mb-3">Other Users</h5>
        <ul class="list-unstyled">
            <?php while ($row = $result->fetch_assoc()) { ?>
                <li class="d-flex align-items-center mb-3">
                    <img src="<?php echo add_transformation_parameters($row['profile_picture_path'], $profile_pic_compression_settings); ?>"
                         alt="User profile picture" class="rounded-circle me-2" style="width: 30px; height: 30px;">
                    <div class="d-flex flex-column">
                        <a href="user_profile.php?user_id=<?php echo $row['id']; ?>" class="text-decoration-none">
                            <p class="m-0 fw-bold"><?php echo $row['username']; ?></p>
                        </a>
                        <span class="small text-secondary">
                            <i class="bi <?php echo ($row['_isonline'] ? 'bi-circle-fill text-success' : 'bi-circle text-secondary'); ?>"></i>
                            <?php echo $row['_isonline'] ? 'Online' : 'Offline'; ?>
                        </span>
                    </div>
                </li>
            <?php } ?>
        </ul>
    </div>
</aside>

<style>
    .sidebar-container, .right-sidebar .sidebar-container {
        overflow-y: auto; /* Enable vertical scrolling */
        overflow-x: hidden; /* Prevent horizontal scrolling */
    }
    .right-sidebar {
        width: 250px;
        height: 100%;
        background-color: #f8f9fa;
    }
</style>

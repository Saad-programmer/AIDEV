
<div class="sidebar">
<a href="dashboard.php" class="logo">
    <div class="logo-name">
        <img src="../../img/icon.png" alt="Logo" style="height: 200px; width: 200px; max-width: none; right: 100px; top: -100px;">
    </div>  
</a>
    
    <ul class="side-menu-opener">
        <!-- <li>
            <div class='open-arrow SidebarOpener'><i class='bx bxs-chevron-right'></i></div>
        </li> -->
    </ul>

    
    <ul class="side-menu main-side-board">
        <li><a href="dashboard.php"><i class='bx bxs-dashboard'></i>Dashboard</a></li>
        <li><a href="student.php"><i class='bx bxs-user-detail'></i>Users</a></li>
        <!-- <li><a href="subjects.php"><i class='bx bx-book-bookmark'></i>Subjects</a></li> -->
        <li><a href="noticeboard.php"><i class='bx bxs-bookmark'></i>Notice Board</a></li>
        <li><a href="syllabus.php"><i class='bx bxs-file-blank'></i>Syllabus</a></li>
        <li><a href="event/from.php"><i class='bx bx-file-blank'></i>Events</a></li>
        <li><a href="settings.php"><i class='bx bx-cog'></i>Settings</a></li>
    </ul>
    <ul class="side-menu">
        <li>
            <a class="logout" data-bs-toggle="modal" data-bs-target="#logout-modal">
                <i class='bx bx-log-out-circle'></i>
                Logout
            </a>
        </li>
    </ul>
</div>

<div class="modal fade" id="logout-modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog  modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
            </div>
            <div class="modal-body">
                <strong>Do you really want to logout?</strong>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-danger" onclick="logout()">Logout</button>
            </div>
        </div>
    </div>
    <style>
        .sidebar .logo-name img {
            display: flex;
            justify-content: center; /* Centers the logo horizontally */
            padding: 0;
            margin: 0;
}

.sidebar {
    width: 250px; /* Ensure the sidebar is wide enough */
}

    </style>
</div>

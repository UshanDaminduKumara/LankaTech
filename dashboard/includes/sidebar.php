<!-- 🧱 SIDEBAR (MAIN NAVIGATION) -->
<div id="sidebar-wrapper" class="text-white">
    <div class="sidebar-heading fw-bold d-flex align-items-center">
        <i class="fas fa-laptop-code text-primary fs-4 me-2"></i>
        <span class="fs-5 tracking-wide">LankaTech</span>
    </div>
    
    <ul class="sidebar-nav mt-3">
        <!-- Dashboard -->
        <li>
            <a class="sidebar-link active nav-trigger" data-page="views/dashboard.php">
                <i class="fas fa-tachometer-alt main-icon"></i> Dashboard
            </a>
        </li>

        <!-- Courses -->
        <li>
            <a class="sidebar-link" data-bs-toggle="collapse" href="#coursesMenu" role="button" aria-expanded="false">
                <i class="fas fa-book-open main-icon"></i> Courses <i class="fas fa-chevron-right caret fs-7"></i>
            </a>
            <div class="collapse" id="coursesMenu">
                <ul class="sidebar-submenu">
                    <li><a class="sidebar-link nav-trigger" data-page="views/courses/create.php">Create Course</a></li>
                    <li><a class="sidebar-link nav-trigger" data-page="views/courses/manage.php">Manage Courses</a></li>
                </ul>
            </div>
        </li>

        <!-- Instructors -->
        <li>
            <a class="sidebar-link" data-bs-toggle="collapse" href="#instructorsMenu" role="button" aria-expanded="false">
                <i class="fas fa-chalkboard-teacher main-icon"></i> Instructors <i class="fas fa-chevron-right caret fs-7"></i>
            </a>
            <div class="collapse" id="instructorsMenu">
                <ul class="sidebar-submenu">
                    <li><a class="sidebar-link nav-trigger" data-page="views/instructors/create.php">Create Instructor</a></li>
                    <li><a class="sidebar-link nav-trigger" data-page="views/instructors/manage.php">Manage Instructors</a></li>
                </ul>
            </div>
        </li>

        <!-- Students -->
        <li>
            <a class="sidebar-link" data-bs-toggle="collapse" href="#studentsMenu" role="button" aria-expanded="false">
                <i class="fas fa-user-graduate main-icon"></i> Students <i class="fas fa-chevron-right caret fs-7"></i>
            </a>
            <div class="collapse" id="studentsMenu">
                <ul class="sidebar-submenu">
                    <li><a class="sidebar-link nav-trigger" data-page="views/students/applications.php">Applications</a></li>
                    <li><a class="sidebar-link nav-trigger" data-page="views/students/manage.php">Manage Students</a></li>
                </ul>
            </div>
        </li>

        <!-- Users -->
        <li>
            <a class="sidebar-link" data-bs-toggle="collapse" href="#usersMenu" role="button" aria-expanded="false">
                <i class="fas fa-users-cog main-icon"></i> Users <i class="fas fa-chevron-right caret fs-7"></i>
            </a>
            <div class="collapse" id="usersMenu">
                <ul class="sidebar-submenu">
                    <li><a class="sidebar-link nav-trigger" data-page="views/users/manage.php">Manage Users</a></li>
                </ul>
            </div>
        </li>
    </ul>
</div>
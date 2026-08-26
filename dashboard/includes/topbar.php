<!-- 🖥️ TOP BAR (HEADER) -->
<nav class="navbar navbar-expand-lg topbar px-4 d-flex justify-content-between align-items-center">
    <div class="d-flex align-items-center">
        <button class="btn btn-light me-3 d-md-none" id="menu-toggle"><i class="fas fa-bars"></i></button>
        <!-- Search Bar -->
        <div class="input-group d-none d-md-flex">
            <span class="input-group-text bg-light border-0 rounded-start-pill text-muted"><i class="fas fa-search"></i></span>
            <input type="text" class="form-control search-bar rounded-end-pill" placeholder="Search system...">
        </div>
    </div>

    <div class="d-flex align-items-center">
        <!-- Notifications -->
        <div class="position-relative me-4" style="cursor: pointer;">
            <i class="fas fa-bell fs-5 text-secondary"></i>
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.65rem;">4</span>
        </div>
        
        <!-- Admin Profile Dropdown -->
        <div class="dropdown">
            <a class="text-decoration-none text-dark d-flex align-items-center" href="#" data-bs-toggle="dropdown">
                <div class="text-end me-2 d-none d-md-block">
                    <h6 class="mb-0 fw-bold fs-6">Admin</h6>
                    <small class="text-muted" style="font-size: 0.75rem;">System Administrator</small>
                </div>
                <img src="https://ui-avatars.com/api/?name=Dinesh+Jayawardena&background=0d6efd&color=fff" class="rounded-circle" width="40" height="40" alt="Admin">
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">
                <li><a class="dropdown-item" href="#"><i class="fas fa-user-circle me-2 text-muted"></i> My Profile</a></li>
                <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2 text-muted"></i> Settings</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item text-danger" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
            </ul>
        </div>
    </div>
</nav>
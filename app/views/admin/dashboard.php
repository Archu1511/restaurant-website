<div class="py-4">
    <h2 class="section-title mb-5">
        <i class="fas fa-shield-alt me-2"></i> Admin Panel
    </h2>

    <?php include Config::get('base_path') . 'app/views/common/flash_message.php'; ?>

    <div class="row g-4">
        <!-- Add Menu Item -->
        <div class="col-md-6 col-lg-4">
            <a href="<?= Utility::pathToQuery('/admin/addMenu') ?>" class="text-decoration-none">
                <div class="neumorphic-card h-100 text-center hover-lift">
                    <div class="mb-3">
                        <i class="fas fa-utensils fa-3x text-accent"></i>
                    </div>
                    <h5 class="mb-2">Add Menu Item</h5>
                    <p class="text-secondary small mb-0">Create new dishes and add them to menu</p>
                </div>
            </a>
        </div>

        <!-- Add Staff -->
        <div class="col-md-6 col-lg-4">
            <a href="<?= Utility::pathToQuery('/admin/addStaff') ?>" class="text-decoration-none">
                <div class="neumorphic-card h-100 text-center hover-lift">
                    <div class="mb-3">
                        <i class="fas fa-users fa-3x text-primary"></i>
                    </div>
                    <h5 class="mb-2">Add Staff</h5>
                    <p class="text-secondary small mb-0">Manage your restaurant staff members</p>
                </div>
            </a>
        </div>

        <!-- View Menu -->
        <div class="col-md-6 col-lg-4">
            <a href="<?= Utility::pathToQuery('/menu') ?>" class="text-decoration-none">
                <div class="neumorphic-card h-100 text-center hover-lift">
                    <div class="mb-3">
                        <i class="fas fa-book-open fa-3x text-info"></i>
                    </div>
                    <h5 class="mb-2">View Menu</h5>
                    <p class="text-secondary small mb-0">Preview all available menu items</p>
                </div>
            </a>
        </div>

        <!-- View Bookings -->
        <div class="col-md-6 col-lg-4">
            <a href="<?= Utility::pathToQuery('/admin/bookings') ?>" class="text-decoration-none">
                <div class="neumorphic-card h-100 text-center hover-lift">
                    <div class="mb-3">
                        <i class="fas fa-calendar-alt fa-3x text-warning"></i>
                    </div>
                    <h5 class="mb-2">Manage Bookings</h5>
                    <p class="text-secondary small mb-0">View and manage table reservations</p>
                </div>
            </a>
        </div>

        <!-- View All Users (Optional) -->
        <div class="col-md-6 col-lg-4">
            <a href="<?= Utility::pathToQuery('/') ?>" class="text-decoration-none">
                <div class="neumorphic-card h-100 text-center hover-lift">
                    <div class="mb-3">
                        <i class="fas fa-chart-bar fa-3x text-success"></i>
                    </div>
                    <h5 class="mb-2">Statistics</h5>
                    <p class="text-secondary small mb-0">View restaurant analytics</p>
                </div>
            </a>
        </div>

        <!-- Logout -->
        <div class="col-md-6 col-lg-4">
            <a href="<?= Utility::pathToQuery('/auth/logout') ?>" class="text-decoration-none">
                <div class="neumorphic-card h-100 text-center hover-lift border-start border-4 border-danger">
                    <div class="mb-3">
                        <i class="fas fa-sign-out-alt fa-3x text-danger"></i>
                    </div>
                    <h5 class="mb-2">Logout</h5>
                    <p class="text-secondary small mb-0">Sign out from admin account</p>
                </div>
            </a>
        </div>
    </div>
</div>

<style>
    .hover-lift {
        transition: var(--transition);
        cursor: pointer;
    }

    .hover-lift:hover {
        transform: translateY(-8px);
        box-shadow: var(--shadow-lg);
    }

    a.text-decoration-none {
        color: inherit;
    }

    a.text-decoration-none:hover {
        color: inherit;
    }
</style>
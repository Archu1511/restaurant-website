<div class="row justify-content-center py-4">
    <div class="col-md-6 col-lg-5">
        <h2 class="section-title mb-4">
            <i class="fas fa-user-plus me-2"></i> Add Staff Member
        </h2>

        <?php include Config::get('base_path') . 'app/views/common/flash_message.php'; ?>

        <div class="neumorphic-card">
            <form method="POST">
                <div class="mb-4">
                    <label class="form-label">
                        <i class="fas fa-user text-primary me-2"></i> Full Name
                    </label>
                    <input type="text" name="username" class="form-control" 
                           placeholder="John Doe" required>
                </div>

                <div class="mb-4">
                    <label class="form-label">
                        <i class="fas fa-envelope text-primary me-2"></i> Email Address
                    </label>
                    <input type="email" name="email" class="form-control" 
                           placeholder="staff@example.com" required>
                </div>

                <div class="mb-4">
                    <label class="form-label">
                        <i class="fas fa-lock text-primary me-2"></i> Password
                    </label>
                    <input type="password" name="password" class="form-control" 
                           placeholder="Create a strong password" required>
                </div>

                <div class="d-flex gap-3">
                    <button type="submit" class="btn btn-success flex-grow-1">
                        <i class="fas fa-plus me-2"></i> Add Staff
                    </button>
                    <a href="<?= Utility::pathToQuery('/admin') ?>" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i> Back
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
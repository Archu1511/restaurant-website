<div class="row justify-content-center py-5">
    <div class="col-md-5 col-lg-4">
        <div class="neumorphic-card">
            <div class="text-center mb-4">
                <div class="mb-3">
                    <i class="fas fa-user-plus fa-3x text-accent"></i>
                </div>
                <h3 class="mb-2">Create Account</h3>
                <p class="text-secondary small">Join us for amazing dining experience</p>
            </div>

            <?php include Config::get('base_path') . 'app/views/common/flash_message.php'; ?>

            <form method="POST">
                <div class="mb-4">
                    <label class="form-label">Full Name</label>
                    <div class="input-group">
                        <span class="input-group-text" style="border-radius: 12px 0 0 12px;">
                            <i class="fas fa-user"></i>
                        </span>
                        <input type="text" name="username" class="form-control" 
                               placeholder="John Doe" required
                               style="border-radius: 0 12px 12px 0;">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text" style="border-radius: 12px 0 0 12px;">
                            <i class="fas fa-envelope"></i>
                        </span>
                        <input type="email" name="email" class="form-control" 
                               placeholder="you@example.com" required
                               style="border-radius: 0 12px 12px 0;">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text" style="border-radius: 12px 0 0 12px;">
                            <i class="fas fa-lock"></i>
                        </span>
                        <input type="password" name="password" class="form-control" 
                               placeholder="Create a strong password" required
                               style="border-radius: 0 12px 12px 0;">
                    </div>
                    <small class="text-secondary d-block mt-2">
                        <i class="fas fa-info-circle me-1"></i> At least 8 characters recommended
                    </small>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-3 mb-3">
                    <i class="fas fa-user-check me-2"></i> Create Account
                </button>
            </form>

            <hr class="my-4">

            <p class="text-center text-secondary small mb-0">
                Already have an account? 
                <a href="<?= Utility::pathToQuery('/auth/login') ?>" class="text-primary fw-600">
                    Login here
                </a>
            </p>
        </div>

        
    </div>
</div>
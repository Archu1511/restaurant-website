<div class="row justify-content-center py-4">
    <div class="col-md-6 col-lg-5">
        <h2 class="section-title mb-4">
            <i class="fas fa-calendar-check me-2"></i> Book a Table
        </h2>

        <?php include Config::get('base_path') . 'app/views/common/flash_message.php'; ?>

        <div class="neumorphic-card">
            <form method="POST">
                <div class="mb-4">
                    <label class="form-label">
                        <i class="fas fa-calendar-alt text-primary me-2"></i> Date
                    </label>
                    <input type="date" name="date" class="form-control" 
                           min="<?= date('Y-m-d') ?>" required
                           style="font-size: 1rem;">
                </div>

                <div class="mb-4">
                    <label class="form-label">
                        <i class="fas fa-clock text-primary me-2"></i> Time
                    </label>
                    <select name="time" class="form-select" required>
                        <option value="">-- Select Time --</option>
                        <?php
                        $times = ['18:00', '18:30', '19:00', '19:30', '20:00', '20:30', '21:00', '21:30'];
                        foreach ($times as $t): ?>
                            <option value="<?= $t ?>"><?= date('h:i A', strtotime($t)) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label">
                        <i class="fas fa-door-open text-primary me-2"></i> Table
                    </label>
                    <select name="table_id" class="form-select" required>
                        <option value="">-- Select Table --</option>
                        <?php foreach ($tables as $t): ?>
                            <option value="<?= $t['id'] ?>">
                                Table <?= htmlspecialchars($t['table_number']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="d-flex gap-3">
                    <button type="submit" class="btn btn-success flex-grow-1">
                        <i class="fas fa-check me-2"></i> Confirm Booking
                    </button>
                    <a href="<?= Utility::pathToQuery('/bookings/my') ?>" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i> Back
                    </a>
                </div>
            </form>
        </div>

        <!-- Info Box -->
        <div class="neumorphic-card mt-4 bg-light border-start border-4 border-info">
            <h6 class="mb-3">
                <i class="fas fa-info-circle text-info me-2"></i> Booking Info
            </h6>
            <ul class="list-unstyled small text-secondary mb-0">
                <li class="mb-2">
                    <i class="fas fa-check-circle text-success me-2"></i> 
                    Confirmation will be sent to your email
                </li>
                <li class="mb-2">
                    <i class="fas fa-clock me-2"></i> 
                    Please arrive 5 minutes early
                </li>
                <li>
                    <i class="fas fa-phone me-2"></i> 
                    Call us for any changes: +1 (555) 123-4567
                </li>
            </ul>
        </div>
    </div>
</div>
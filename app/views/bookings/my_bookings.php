<div class="py-4">
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
        <h2 class="section-title mb-0">
            <i class="fas fa-calendar-check me-2"></i> My Bookings
        </h2>
        <a href="<?= Utility::pathToQuery('/bookings/book') ?>" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i> Book New Table
        </a>
    </div>

    <?php include Config::get('base_path') . 'app/views/common/flash_message.php'; ?>

    <?php if (empty($bookings)): ?>
        <div class="alert alert-info border-0 py-5">
            <div class="text-center">
                <i class="fas fa-calendar-alt fa-3x mb-3"></i>
                <p class="mb-3">No bookings yet. Make your first reservation!</p>
                <a href="<?= Utility::pathToQuery('/bookings/book') ?>" class="btn btn-primary">
                    <i class="fas fa-calendar-check me-2"></i> Book Now
                </a>
            </div>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th><i class="fas fa-calendar me-2"></i> Date</th>
                        <th><i class="fas fa-clock me-2"></i> Time</th>
                        <th><i class="fas fa-door-open me-2"></i> Table</th>
                        <th><i class="fas fa-info-circle me-2"></i> Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bookings as $b): ?>
                        <tr class="<?= 
                            $b['status'] === 'confirmed' ? 'table-light' : 
                            ($b['status'] === 'cancelled' ? 'table-light opacity-75' : 'table-light') 
                        ?>">
                            <td>
                                <strong><?= date('d M Y', strtotime($b['booking_date'])) ?></strong>
                            </td>
                            <td>
                                <strong><?= date('h:i A', strtotime($b['booking_time'])) ?></strong>
                            </td>
                            <td>
                                <span class="badge bg-info">Table <?= htmlspecialchars($b['table_id']) ?></span>
                            </td>
                            <td>
                                <?php if ($b['status'] === 'confirmed'): ?>
                                    <span class="badge-success badge-status">
                                        <i class="fas fa-check-circle me-1"></i> Confirmed
                                    </span>
                                <?php elseif ($b['status'] === 'cancelled'): ?>
                                    <span class="badge-danger badge-status">
                                        <i class="fas fa-times-circle me-1"></i> Cancelled
                                    </span>
                                <?php else: ?>
                                    <span class="badge-warning badge-status">
                                        <i class="fas fa-clock me-1"></i> Pending
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($b['status'] === 'pending'): ?>
                                    <form method="POST" action="<?= Utility::pathToQuery('/bookings/cancel') ?>" class="d-inline">
                                        <input type="hidden" name="id" value="<?= $b['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-danger" 
                                                onclick="return confirm('Are you sure you want to cancel this booking?')">
                                            <i class="fas fa-trash me-1"></i> Cancel
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <span class="text-muted small">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<style>
    .badge-status {
        font-size: 0.85rem !important;
        padding: 0.5em 0.95em !important;
        border-radius: 8px !important;
        font-weight: 600 !important;
        display: inline-block !important;
        letter-spacing: 0.3px !important;
    }

    .badge-success {
        background: linear-gradient(135deg, #d1f4e0, #a3e9c7) !important;
        color: #047857 !important;
    }

    .badge-warning {
        background: linear-gradient(135deg, #fef3c7, #fde68a) !important;
        color: #92400e !important;
    }

    .badge-danger {
        background: linear-gradient(135deg, #fee2e2, #fca5a5) !important;
        color: #991b1b !important;
    }
</style>
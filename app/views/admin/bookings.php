<!-- app/views/admin/bookings.php -->
<div class="py-4">
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
        <h2 class="section-title mb-0">
            <i class="fas fa-calendar-alt me-2"></i> Manage Table Bookings
        </h2>
        <a href="<?= Utility::pathToQuery('/admin') ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i> Back to Admin
        </a>
    </div>

    <?php include Config::get('base_path') . 'app/views/common/flash_message.php'; ?>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th><i class="fas fa-user me-2"></i> User</th>
                    <th><i class="fas fa-calendar me-2"></i> Date</th>
                    <th><i class="fas fa-clock me-2"></i> Time</th>
                    <th><i class="fas fa-door-open me-2"></i> Party Size</th>
                    <th><i class="fas fa-info-circle me-2"></i> Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bookings as $b): ?>
                <tr>
                    <td>
                        <strong><?= htmlspecialchars($b['username']) ?></strong><br>
                        <small class="text-secondary"><?= htmlspecialchars($b['email']) ?></small>
                    </td>
                    <td>
                        <strong><?= date('d M Y', strtotime($b['date'])) ?></strong>
                    </td>
                    <td>
                        <strong><?= date('h:i A', strtotime($b['time'])) ?></strong>
                    </td>
                    <td>
                        <span class="badge bg-info">
                            <i class="fas fa-users me-1"></i> <?= $b['size'] ?> Persons
                        </span>
                    </td>
                    <td>
                        <?php if ($b['status'] === 'pending'): ?>
                            <span class="badge-warning badge-status">
                                <i class="fas fa-clock me-1"></i> Pending
                            </span>
                        <?php elseif ($b['status'] === 'confirmed'): ?>
                            <span class="badge-success badge-status">
                                <i class="fas fa-check-circle me-1"></i> Confirmed
                            </span>
                        <?php else: ?>
                            <span class="badge-danger badge-status">
                                <i class="fas fa-times-circle me-1"></i> Rejected
                            </span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($b['status'] === 'pending'): ?>
                            <div class="d-flex gap-2">
                                <form method="POST" action="<?= Utility::pathToQuery('/admin/approveBooking') ?>" class="d-inline">
                                    <input type="hidden" name="booking_id" value="<?= $b['id'] ?>">
                                    <button class="btn btn-sm btn-success" onclick="return confirm('Approve this booking?')">
                                        <i class="fas fa-check me-1"></i> Approve
                                    </button>
                                </form>
                                <form method="POST" action="<?= Utility::pathToQuery('/admin/rejectBooking') ?>" class="d-inline">
                                    <input type="hidden" name="booking_id" value="<?= $b['id'] ?>">
                                    <button class="btn btn-sm btn-danger" onclick="return confirm('Reject this booking?')">
                                        <i class="fas fa-times me-1"></i> Reject
                                    </button>
                                </form>
                            </div>
                        <?php else: ?>
                            <span class="text-muted small">Finalized</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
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
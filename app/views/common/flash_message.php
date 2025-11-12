<?php
if (isset($_SESSION['flash'])): 
    $status = $_SESSION['flash']['status'] ?? 'info'; // bootstrap alert type
    $message = $_SESSION['flash']['message'] ?? '';
?>
<div class=" mt-3">
    <div class="alert alert-<?= htmlspecialchars($status) ?> alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($message) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
</div>
<?php 
    unset($_SESSION['flash']); // clear flash after showing
endif; 
?>
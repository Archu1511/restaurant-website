<!-- app/views/menu/index.php -->
<div class="py-4 mb-5">
    <h2 class="section-title">
        <i class="fas fa-book-open me-2"></i> Our Menu
    </h2>
</div>

<?php include Config::get('base_path') . 'app/views/common/flash_message.php'; ?>

<form method="POST" action="<?= Utility::pathToQuery('/order/addToCart') ?>">
    <?php if (empty($menu)): ?>
        <div class="alert alert-info text-center py-5">
            <i class="fas fa-inbox fa-3x mb-3"></i>
            <p class="mb-0">No items available in menu at the moment.</p>
        </div>
    <?php else: ?>
        <?php foreach ($menu as $cat => $items): ?>
            <div class="menu-section mb-5">
                <h3 class="text-accent mb-4 d-inline-block position-relative">
                    <i class="fas fa-fire me-2"></i> <?= htmlspecialchars($cat) ?>
                </h3>
                <div class="row g-4">
                    <?php foreach ($items as $i): ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="card menu-card h-100 shadow-sm position-relative overflow-hidden">
                                <?php if ($i['image']): ?>
                                    <img src="data:image/jpeg;base64,<?= base64_encode($i['image']) ?>" 
                                         class="card-img-top" 
                                         alt="<?= htmlspecialchars($i['name']) ?>"
                                         style="height: 200px; object-fit: cover;">
                                <?php else: ?>
                                    <div class="bg-light text-center p-5 text-muted" style="height: 200px; display: flex; align-items: center; justify-content: center;">
                                        <div>
                                            <i class="fas fa-image fa-2x mb-2"></i>
                                            <p>No Image</p>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title mb-2">
                                        <?= htmlspecialchars($i['name']) ?>
                                    </h5>
                                    <p class="card-text text-muted flex-grow-1 mb-3 small">
                                        <?= htmlspecialchars($i['description']) ?>
                                    </p>
                                    <div class="d-flex justify-content-between align-items-center mt-auto">
                                        <span class="price text-accent fw-bold fs-5">
                                            ₹<?= number_format($i['price'], 2) ?>
                                        </span>
                                        <div class="input-group" style="width: 130px;">
                                            <input type="number" name="qty[<?= $i['id'] ?>]" 
                                                   class="form-control text-center" min="0" value="0"
                                                   style="border-radius: 12px 0 0 12px; width: 50px; font-weight: 600;">
                                            <button type="submit" class="btn btn-accent"
                                                    style="border-radius: 0 12px 12px 0; padding: 0.85rem 1rem;"
                                                    title="Add to cart">ADD
                                                <i class="fas fa-plus"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <!-- Mobile Cart Bar -->
    <div class="cart-summary bg-white shadow p-3 d-md-none" 
         style="position: fixed; bottom: 0; left: 0; right: 0; z-index: 1000; border-top: 2px solid #f0f3f7;">
        <div class="d-flex justify-content-between align-items-center">
            <div class="text-secondary">
                <strong class="text-dark fs-6"><?= $cartCount ?></strong>
                <span class="ms-2">items | </span>
                <strong class="text-accent fs-6">₹<?= number_format($cartTotal, 2) ?></strong>
            </div>
            <a href="<?= Utility::pathToQuery('/order/cart') ?>" class="btn btn-success btn-sm fw-600">
                <i class="fas fa-arrow-right me-2"></i> View Cart
            </a>
        </div>
    </div>
</form>

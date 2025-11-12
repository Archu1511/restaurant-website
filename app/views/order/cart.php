<!-- app/views/order/cart.php -->
<div class="py-4">
    <h2 class="section-title mb-4">
        <i class="fas fa-shopping-cart me-2"></i> Your Cart
    </h2>

    <?php include Config::get('base_path') . 'app/views/common/flash_message.php'; ?>

    <?php
    $cart = $_SESSION['cart'] ?? [];
    $db = Config::get('db');
    $total = 0;
    ?>

    <?php if (empty($cart)): ?>
        <div class="alert alert-info border-0 py-5">
            <div class="text-center">
                <i class="fas fa-shopping-cart fa-3x mb-3"></i>
                <p class="mb-3">Your cart is empty.</p>
                <a href="<?= Utility::pathToQuery('/menu') ?>" class="btn btn-primary">
                    <i class="fas fa-book-open me-2"></i> Continue Shopping
                </a>
            </div>
        </div>
    <?php else: ?>
        <div class="table-responsive mb-4">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th><i class="fas fa-box me-2"></i> Item</th>
                        <th class="text-center"><i class="fas fa-calculator me-2"></i> Qty</th>
                        <th class="text-end"><i class="fas fa-tag me-2"></i> Price</th>
                        <th class="text-end"><i class="fas fa-receipt me-2"></i> Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cart as $id => $qty): ?>
                        <?php 
                        $item = $db->select('menu', ['id' => $id])[0];
                        $sub = $item['price'] * $qty;
                        $total += $sub;
                        ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($item['name']) ?></strong>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-light text-dark"><?= $qty ?></span>
                            </td>
                            <td class="text-end">
                                <strong>₹<?= number_format($item['price'], 2) ?></strong>
                            </td>
                            <td class="text-end">
                                <strong class="text-accent">₹<?= number_format($sub, 2) ?></strong>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Summary Card -->
        <div class="row justify-content-end g-4">
            <div class="col-md-5 col-lg-4">
                <div class="neumorphic-card">
                    <h5 class="mb-4">Order Summary</h5>
                    <div class="d-flex justify-content-between mb-3">
                        <span>Subtotal</span>
                        <strong>₹<?= number_format($total, 2) ?></strong>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span>Delivery Fee</span>
                        <strong>₹0.00</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span>Tax (5%)</span>
                        <strong class="text-accent">₹<?= number_format($total * 0.05, 2) ?></strong>
                    </div>
                    <hr class="my-3">
                    <div class="d-flex justify-content-between mb-4">
                        <strong>Total Amount</strong>
                        <h5 class="text-accent mb-0">₹<?= number_format($total * 1.05, 2) ?></h5>
                    </div>
                    <a href="<?= Utility::pathToQuery('/order/checkout') ?>" class="btn btn-success w-100 py-3 mb-3">
                        <i class="fas fa-check-circle me-2"></i> Proceed to Checkout
                    </a>
                    <a href="<?= Utility::pathToQuery('/menu') ?>" class="btn btn-secondary w-100">
                        <i class="fas fa-arrow-left me-2"></i> Continue Shopping
                    </a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
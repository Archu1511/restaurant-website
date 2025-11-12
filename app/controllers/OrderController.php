<?php
class OrderController extends Controller {
    public function __construct($data) {
        parent::__construct($data);
        $this->requireLogin();
    }

    private function requireLogin() {
        if (!isset($_SESSION['user_id'])) {
            Utility::setFlashMessage('Login required', 'danger');
            Utility::redirect('/auth/login');
        }
    }

    public function addToCartAction() {
    $this->requireLogin();
    $qty = $_POST['qty'] ?? [];
    $cart = [];

    $db = Config::get('db');
    foreach ($qty as $id => $q) {
        $q = (int)$q;
        if ($q > 0) {
            $item = $db->select('menu', ['id' => $id])[0] ?? null;
            if ($item) $cart[$id] = $q;
        }
    }

    $_SESSION['cart'] = $cart;
    Utility::setFlashMessage('Cart updated!', 'success');
    Utility::redirect('/menu');
}
    public function myBookingsAction() {
    $this->requireLogin(); // from previous code

    $db = Config::get('db');
    $bookings = $db->select('bookings', [
        'user_id' => $_SESSION['user_id']
    ], ['booking_date' => 'DESC', 'booking_time' => 'DESC']);

    // Join with tables to get size
    foreach ($bookings as &$b) {
        $table = $db->select('tables', ['id' => $b['table_id']])[0] ?? null;
        $b['size'] = $table['size'] ?? 'Unknown';
    }

    $this->data['bookings'] = $bookings;
    $this->data['title'] = 'My Bookings';
    $this->render('bookings/my_bookings');
}
    // app/controllers/OrderController.php
    public function cancelBookingAction() {
    $this->requireLogin();
    $booking_id = $_POST['booking_id'] ?? 0;

    $db = Config::get('db');
    $booking = $db->select('bookings', ['id' => $booking_id, 'user_id' => $_SESSION['user_id']])[0] ?? null;

    if ($booking && $booking['status'] === 'pending') {
        $db->update('bookings', ['status' => 'cancelled'], ['id' => $booking_id]);
        $db->update('tables', ['status' => 'available'], ['id' => $booking['table_id']]);
        Utility::setFlashMessage('Booking cancelled.', 'warning');
    } else {
        Utility::setFlashMessage('Cannot cancel this booking.', 'danger');
    }

    Utility::redirect('/order/myBookings');
    }
       
    public function cartAction() {
        $this->data['title'] = 'Cart';
        $this->render('order/cart');
    }

    public function checkoutAction() {
        $this->requireLogin();
        $cart = $_SESSION['cart'] ?? [];

        if (empty($cart)) {
            Utility::setFlashMessage('Cart is empty.', 'danger');
            Utility::redirect('/menu');
        }

        $db = Config::get('db');
        $total = 0;
        $items = [];

        foreach ($cart as $id => $qty) {
            $item = $db->select('menu', ['id' => $id])[0];
            $total += $item['price'] * $qty;
            $items[] = ['menu_id' => $id, 'quantity' => $qty, 'price' => $item['price']];
        }

        $db->insert('orders', [
            'user_id' => $_SESSION['user_id'],
            'total' => $total,
            'order_type' => 'dine_in',
            'status' => 'pending'
        ]);
        $order_id = $db->db->lastInsertId();

        foreach ($items as $i) {
            $db->insert('order_items', array_merge($i, ['order_id' => $order_id]));
        }

        unset($_SESSION['cart']);
        Utility::setFlashMessage("Order placed! Total: " . Utility::formatRupee($total), 'success');
        Utility::redirect('/order/cart');
    }
    



   public function bookTableAction() {
    $this->requireLogin();
    $size = $_POST['size'];
    $date = $_POST['date'];
    $time = $_POST['time'];

    $db = Config::get('db');
    $tables = $db->select('tables', ['size' => $size, 'status' => 'available'], [], 1);

    if ($tables) {
        $table = $tables[0];
        $db->insert('bookings', [
            'user_id' => $_SESSION['user_id'],
            'table_id' => $table['id'],
            'booking_date' => $date,
            'booking_time' => $time,
            'status' => 'confirmed'  // ← SUCCESS in DB
        ]);
        $db->update('tables', ['status' => 'booked'], ['id' => $table['id']]);

        $formatted = date('d M Y \a\t h:i A', strtotime("$date $time"));
        Utility::setFlashMessage(
            "Table for <strong>$size persons</strong> booked on <strong>$formatted</strong>!",
            'success'  // ← Green alert (UI only)
        );
    } else {
        Utility::setFlashMessage("No table available for $size persons.", 'danger');
    }
    Utility::redirect('/menu');
}
}
<?php
class BookingsController extends Controller {
     private function requireLogin() {
        if (!isset($_SESSION['user_id'])) {
            Utility::setFlashMessage('Please login', 'danger');
            Utility::redirect('/auth/login');
        }
    }
    public function indexAction() {
        $this->requireLogin();
        if (!in_array($_SESSION['role'] ?? '', ['admin', 'staff'])) {
            Utility::setFlashMessage('Access denied', 'danger');
            Utility::redirect('/');
        }

        $db = Config::get('db');
        $bookings = $db->select('bookings', [], ['booking_date' => 'DESC', 'booking_time' => 'DESC']);

        // Join with users & tables
        foreach ($bookings as &$b) {
            $user = $db->select('users', ['id' => $b['user_id']])[0] ?? null;
            $table = $db->select('tables', ['id' => $b['table_id']])[0] ?? null;
            $b['customer'] = $user['username'] ?? 'Walk-in';
            $b['table_no'] = $table['table_number'] ?? 'N/A';
        }

        $this->data['bookings'] = $bookings;
        $this->data['title'] = 'Bookings';
        $this->render('bookings/index');
    }
// app/controllers/BookingsController.php
public function myAction() {
    $this->requireLogin(); // Only logged-in users

    $db = Config::get('db');
    $userId = $_SESSION['user_id'];

    // Get user's bookings
    $bookings = $db->select('bookings', ['user_id' => $userId], ['booking_date' => 'DESC', 'booking_time' => 'DESC']);

    foreach ($bookings as &$b) {
        $table = $db->select('tables', ['id' => $b['table_id']])[0] ?? null;
        $b['table_no'] = $table['table_number'] ?? 'N/A';
    }

    $this->data['bookings'] = $bookings;
    $this->data['title'] = 'My Bookings';
    $this->render('bookings/my_bookings');
}

public function bookAction() {
    $this->requireLogin();

    $db = Config::get('db');
    $userId = $_SESSION['user_id'];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $date = $_POST['date'] ?? '';
        $time = $_POST['time'] ?? '';
        $tableId = $_POST['table_id'] ?? 0;

        if ($date && $time && $tableId) {
            // Check if table is free
            $existing = $db->select('bookings', [
                'table_id' => $tableId,
                'booking_date' => $date,
                'booking_time' => $time,
                'status' => ['pending', 'confirmed']
            ]);

            if (empty($existing)) {
                $db->insert('bookings', [
                    'user_id' => $userId,
                    'table_id' => $tableId,
                    'booking_date' => $date,
                    'booking_time' => $time,
                    'status' => 'pending'
                ]);
                Utility::setFlashMessage('Table booked! Waiting for confirmation.', 'success');
                Utility::redirect('/bookings/my');
            } else {
                Utility::setFlashMessage('Table already booked for this time.', 'danger');
            }
        }
    }

    // Load available tables
    $tables = $db->select('tables');
    $this->data['tables'] = $tables;
    $this->data['title'] = 'Book a Table';
    $this->render('bookings/book_table');
}

public function cancelBookingAction() {
    $this->requireLogin();
    $id = $_POST['id'] ?? 0;
    $db = Config::get('db');

    // Verify ownership
    $booking = $db->select('bookings', ['id' => $id, 'user_id' => $_SESSION['user_id']])[0] ?? null;
    if ($booking && $booking['status'] === 'pending') {
        $db->update('bookings', ['status' => 'cancelled'], ['id' => $id]);
        Utility::setFlashMessage('Booking cancelled.', 'success');
    }

    Utility::redirect('/bookings/my');
}
    public function updateStatusAction() {
        $this->requireLogin();
        if (!in_array($_SESSION['role'] ?? '', ['admin', 'staff'])) {
            Utility::setFlashMessage('Access denied', 'danger');
            Utility::redirect('/');
        }

        $id = $_POST['id'] ?? 0;
        $status = $_POST['status'] ?? '';

        if ($id && in_array($status, ['confirmed', 'cancelled', 'rejected'])) {
            $db = Config::get('db');
            $db->update('bookings', ['status' => $status], ['id' => $id]);
            Utility::setFlashMessage("Booking #$id updated to $status", 'success');
        }

        Utility::redirect('/bookings');
    }
}
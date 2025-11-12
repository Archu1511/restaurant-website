<?php
class AdminController extends Controller {
    public function __construct($data) {
        parent::__construct($data);
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            Utility::setFlashMessage('Access denied', 'danger');
            Utility::redirect('/');
        }
        $this->cleanupExpiredBookings();
    }

    public function indexAction() {
        $this->data['title'] = 'Admin Panel';
        $this->render('admin/dashboard');
    }
    private function requireLogin() {
        if (!isset($_SESSION['user_id'])) {
            Utility::setFlashMessage('Please login', 'danger');
            Utility::redirect('/auth/login');
        }
    }
    public function addStaffAction() {
        $this->requireLogin();
        if ($_SESSION['role'] !== 'admin') {
            Utility::setFlashMessage('Access denied', 'danger');
            Utility::redirect('/');
        }

        if ($_POST) {
            $db = Config::get('db');
            $hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $success = $db->insert('users', [
                'username' => $_POST['username'],
                'email'    => $_POST['email'],
                'password' => $hash,
                'role'     => 'staff'
            ]);
            if ($success) {
                Utility::setFlashMessage('Staff added!', 'success');
                Utility::redirect('/admin');
            } else {
                Utility::setFlashMessage('Email/username exists', 'danger');
            }
        }

        $this->data['title'] = 'Add Staff';
        $this->render('admin/add_staff');
    }
    // app/controllers/AdminController.php
public function addMenuAction() {
    $this->requireLogin();
    if ($_SESSION['role'] !== 'admin') {
        Utility::setFlashMessage('Access denied', 'danger');
        Utility::redirect('/');
    }

    if ($_POST) {
        $db = Config::get('db');

        $image = null;
        if (!empty($_FILES['image']['tmp_name'])) {
            // Validate image
            $file = $_FILES['image'];
            $allowed = ['image/jpeg', 'image/png', 'image/webp'];
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);

            if (!in_array($mime, $allowed) || $file['size'] > 2 * 1024 * 1024) {
                Utility::setFlashMessage('Invalid image. Use JPG/PNG less than 2MB.', 'danger');
                Utility::redirect('/admin/addMenu');
            }

            $image = file_get_contents($file['tmp_name']);
        }

        $success = $db->insert('menu', [
            'name' => $_POST['name'],
            'price' => $_POST['price'],
            'description' => $_POST['description'],
            'category' => $_POST['category'],
            'image' => $image
        ]);

        if ($success) {
            Utility::setFlashMessage('Item added!', 'success');
            Utility::redirect('/menu');
        } else {
            Utility::setFlashMessage('Failed to add item.', 'danger');
        }
    }

    $this->data['title'] = 'Add Menu Item';
    $this->render('admin/add_menu');
}
        public function bookingsAction() {
        $db = Config::get('db');

        $allBookings = $db->select('bookings', [], ['booking_datetime' => 'DESC']);
        $bookings = [];

        foreach ($allBookings as $b) {
            $user  = $db->select('users',  ['id' => $b['user_id']])[0]  ?? null;
            $table = $db->select('tables', ['id' => $b['table_id']])[0] ?? null;

            $bookings[] = [
                'id'        => $b['id'],
                'username'  => $user['username'] ?? 'Unknown',
                'email'     => $user['email'] ?? '',
                'date'      => $b['booking_date'],
                'time'      => $b['booking_time'],
                'size'      => $table['size'] ?? 'N/A',
                'status'    => $b['status'],
                'created_at'=> $b['created_at']
            ];
        }

        $this->data['bookings'] = $bookings;
        $this->data['title'] = 'Manage Bookings';
        $this->render('admin/bookings');
    }

    // app/controllers/AdminController.php

    public function approveBookingAction() {
        $this->requireLogin(); // ← ADD THIS
        if ($_SESSION['role'] !== 'admin') {
            Utility::setFlashMessage('Access denied', 'danger');
            Utility::redirect('/');
        }

        $id = $_POST['booking_id'] ?? 0;
        $db = Config::get('db');
        $booking = $db->select('bookings', ['id' => $id])[0] ?? null;

        if ($booking && $booking['status'] === 'pending') {
            $db->update('bookings', ['status' => 'confirmed'], ['id' => $id]);
            Utility::setFlashMessage('Booking approved!', 'success');
        } else {
            Utility::setFlashMessage('Invalid booking.', 'danger');
        }
        Utility::redirect('/admin/bookings');
    }

    public function rejectBookingAction() {
        $this->requireLogin();
            $id = $_POST['booking_id'] ?? 0;

            $db = Config::get('db');
            $booking = $db->select('bookings', ['id' => $id])[0] ?? null;

            if ($booking && $booking['status'] === 'pending') {
                $db->update('bookings', ['status' => 'rejected'], ['id' => $id]);
                $db->update('tables', ['status' => 'available'], ['id' => $booking['table_id']]);
                Utility::setFlashMessage('Booking rejected.', 'warning');
            } else {
                Utility::setFlashMessage('Invalid booking.', 'danger');
            }
        Utility::redirect('/admin/bookings');
    }
        private function cleanupExpiredBookings() {
        $db  = Config::get('db');
        $now = date('Y-m-d H:i:s');

        // Cancel confirmed bookings that have passed
        $db->update('bookings', ['status' => 'cancelled'], [
            'status'           => 'confirmed',
            'booking_datetime' => ['<', $now]
        ]);

        // Delete pending bookings that have passed
        $db->delete('bookings', [
            'status'           => 'pending',
            'booking_datetime' => ['<', $now]
        ]);
    }

}
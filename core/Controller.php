<?php
require_once Config::get("base_path") . "common/utility.php";

class Controller {

    public $data = [];

    public function __construct($data = []) {
      session_start();
      $this->data = $data;

      $this->data["scripts"] = [];
      $this->data["styles"] = [];
      $this->cleanupExpiredBookings();
}

private function cleanupExpiredBookings() {
    $db = Config::get('db');
    $now = date('Y-m-d H:i:s');

    // Cancel confirmed bookings that passed
    $db->update('bookings', ['status' => 'cancelled'], [
        'status' => 'confirmed',
        'booking_datetime' => ['<', $now] // Normal where
    ]);

    // Delete pending bookings that passed
    $db->delete('bookings', [
        'status' => 'pending',
        'booking_datetime' => ['<', $now]
    ]);
}
    

    public function render($view = '') {
      extract($this->data);
      
      if (empty($view)) {
        $viewFile = Config::get('base_path') . 'app/views/'.$controller.'/'.$action.'.php';          
      } else {
        $viewFile = Config::get('base_path') .'app/views/'. $view. '.php';
      }

      if (file_exists($viewFile)) {
        ob_start();
        include $viewFile;
        $contents = ob_get_clean();
      } else {
        echo "view file not exist ". $viewFile;
      }

      $layoutFile = Config::get('base_path') . 'app/views/layouts/'. Config::get('layout') . '.php';
      if(file_exists($layoutFile)) {
        include $layoutFile;
      } else {
        echo "layout file not exist ".$layoutFile;
      }
    }
}
<?php
require_once Config::get('base_apth') . "core/Controller.php";
require_once  Config::get('base_apth') ."app/models/Message.php";

class MenuController extends Controller {
    public function __construct($data) {
        parent::__construct($data);
        $this->requireLogin();
    }

    private function requireLogin() {
        if (!isset($_SESSION['user_id'])) {
            Utility::setFlashMessage('Please login', 'danger');
            Utility::redirect('/auth/login');
        }
    }
// app/controllers/MenuController.php
public function indexAction() {
    $this->requireLogin();

    $db = Config::get('db');
    $items = $db->select('menu', [], ['category' => 'ASC', 'name' => 'ASC']);

    // === CUSTOM ORDER (NO sort_order column!) ===
    $order = [
        'starters'               => 1,
        'soups'                  => 2,
        'main_course'            => 3,
        'tandoori_roti'          => 4,
        'rice_bowl'              => 5,
        'rice_and_noodle_combos' => 6,
        'mocktails'              => 7,
        'desserts'               => 8
    ];

    // Group by category
    $menu = [];
    foreach ($items as $i) {
        $cat = $i['category'];
        $key = ucwords(str_replace('_', ' ', $cat)); // e.g., main_course → Main Course
        $menu[$key] = $menu[$key] ?? [];
        $menu[$key][] = $i;
    }

    // Sort categories by custom order
    uksort($menu, function($a, $b) use ($order) {
        $aKey = strtolower(str_replace(' ', '_', $a));
        $bKey = strtolower(str_replace(' ', '_', $b));
        $posA = $order[$aKey] ?? 999;
        $posB = $order[$bKey] ?? 999;
        return $posA <=> $posB;
    });

    // === Cart Summary ===
    $cart = $_SESSION['cart'] ?? [];
    $cartCount = 0;
    $cartTotal = 0;
    foreach ($cart as $id => $qty) {
        $item = $db->select('menu', ['id' => $id])[0] ?? null;
        if ($item) {
            $cartCount += $qty;
            $cartTotal += $item['price'] * $qty;
        }
    }

    $this->data['menu'] = $menu;
    $this->data['cartCount'] = $cartCount;
    $this->data['cartTotal'] = $cartTotal;
    $this->data['title'] = 'Menu';
    $this->render('menu/index');
}
}
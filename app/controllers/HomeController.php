<?php
class HomeController extends Controller {
    public function indexAction() {
        if (isset($_SESSION['user_id'])) {
            Utility::redirect('/menu');
        } else {
            
            Utility::redirect('/auth/login');
        }
    }
    public function aboutAction() {
        $this->data['title'] = 'About Us';
        $this->render('about/index'); // ← new about page
    }
}

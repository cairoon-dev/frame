<?php 
class Home {

    use Controller;

    public function index($a = '', $b = '', $c = '') {
        $this->view('home');
    }

    public function edit() {
        echo "Edit Function";
    }
}
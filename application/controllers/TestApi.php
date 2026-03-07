<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class TestApi extends CI_Controller {
    
    public function index() {
        echo "Тестовый API работает!";
    }
    
    public function dishes() {
        $this->load->model('dish_model');
        $dishes = $this->dish_model->select_dishes();
        echo "<pre>";
        print_r($dishes);
        echo "</pre>";
    }
}
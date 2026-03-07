<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Director extends CI_Controller
{
    public function report()
    {
        $this->load->view('temp/header.php');
        if ($this->session->userdata('id_role') == 1) {
            redirect('guest/index');
        } else if ($this->session->userdata('id_role') == 2) {
            redirect('guest/index');
        } else if ($this->session->userdata('id_role') == 3) {
            redirect('guest/index');
        } else if ($this->session->userdata('id_role') == 4) {
            redirect('guest/index');
        } else if ($this->session->userdata('id_role') == 5) {
            redirect('guest/index');
        } else if ($this->session->userdata('id_role') == 6) {
            $this->load->view('temp/navbar_director.php');
        } else {
            redirect('auth/login');
        }
        $this->load->model('Order_model');
        $start_date = 0;
        $end_date = 0;
        if (!empty($_POST)) {
            $start_date = $_POST['start_date'];
            $end_date = $_POST['end_date'];
        }
        $data['ofitsiant'] = $this->Order_model->order_ofitsiant($start_date, $end_date);
        $this->load->view('director/reports.php', $data);
        $this->load->view('temp/footer.php');
    }
}
?>
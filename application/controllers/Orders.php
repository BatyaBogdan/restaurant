<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Orders extends CI_Controller
{
    public function ord()
    {
        if (!empty($_POST)) {
            $this->load->model('Dish_model');
            $id_category = $_POST['id_category'];
            $dish_name = $_POST['dish_name'];
            $description = $_POST['description'];
            $weight = $_POST['weight'];
            $price = $_POST['price'];
            $technology = $_POST['technology'];

            $url = "uploads/";
            $dish_image = "img/no_photo.jpg";

            if (!empty($_FILES['dish_image']['name'])) {
                $config['upload_path'] = 'uploads/';
                $config['allowed_types'] = 'jpg|png|jpeg|webp';
                $config['max_size'] = 2048;
                $config['max_width'] = 2048;
                $config['max_height'] = 2048;
                $config['file_name'] = uniqid();

                $this->load->library('upload', $config);

                if ($this->upload->do_upload('dish_image')) {
                    $upload = $this->upload->data();
                    $dish_image = $url . $upload['file_name'];
                } else {
                    $error = $this->upload->display_errors();
                }
            }

            $dish_created = date('Y-m-d H:i:s');
            $this->Dish_model->ord_dish($id_category, $dish_name, $description, $weight, $price, $technology, $dish_image, $dish_created);
            redirect('orders/ord_menu');
        }

        $this->load->model('Category_model');
        $data['categories'] = $this->Category_model->ord_cat();
        $this->load->view('temp/header.php');
        $this->load->view('temp/navbar_chef.php');
        $this->load->view('orders/dishes.php', $data);
        $this->load->view('temp/footer.php');
    }

    public function ord_menu()
    {
        $this->load->model('Dish_model');
        $data['dishes'] = $this->Dish_model->select_menu();
        $this->load->view('temp/header.php');
        $this->load->view('temp/navbar_chef.php');
        $this->load->view('orders/menu.php', $data);
        $this->load->view('temp/footer.php');
    }

    public function update()
    {
        if (!empty($_POST)) {
            $this->load->model('Dish_model');
            $id_dish = $_POST['id_dish'];
            $id_category = $_POST['id_category'];
            $dish_name = $_POST['dish_name'];
            $description = $_POST['description'];
            $weight = $_POST['weight'];
            $price = $_POST['price'];
            $technology = $_POST['technology'];
            $dish_created = date('Y-m-d H:i:s');
            $this->Dish_model->set_ord($id_category, $dish_name, $description, $weight, $price, $technology, $dish_created, $id_dish);
            redirect('orders/ord_menu');
        }
        redirect('orders/ord_menu');
    }


    public function edit($id_dish)
    {
        $this->load->model('Dish_model');
        $this->load->model('Category_model');

        $data['record'] = $this->Dish_model->get_dish($id_dish);
        $data['categories'] = $this->Category_model->ord_cat();

        if (empty($data['record'])) {
            show_404();
        }

        $this->load->view('temp/header.php');
        $this->load->view('temp/navbar_chef.php');
        $this->load->view('orders/dishes_tereason.php', $data);
        $this->load->view('temp/footer.php');
    }

    public function delete_dish($id_dish)
    {
        $this->load->model('Dish_model');
        $dish = $this->Dish_model->get_dish($id_dish);
        if ($dish && $dish->dish_image != "img/no_photo.jpg" && file_exists($dish->dish_image)) {
            unlink($dish->dish_image);
        }
        $this->Dish_model->delete_dish($id_dish);
        redirect('orders/ord_menu');
    }

    public function ord_cook()
{
    $this->load->model('Order_item_model');
    $data['orders'] = $this->Order_item_model->get_orders_item();
    $this->load->view('temp/header.php');
    $this->load->view('temp/navbar_cook.php');
    $this->load->view('orders/cook_orders.php', $data);
    $this->load->view('temp/footer.php');
}

public function take_item()
{
    if(!empty($_POST)){
        $this->load->model('Order_item_model');
        $this->load->model('Order_model');
        $id_order_item = $_POST['id_order_item'];
        $sql = "SELECT id_order FROM order_items WHERE id_order_item = ?";
        $query = $this->db->query($sql, array($id_order_item));
        $item = $query->row_array();
        $id_order = $item['id_order'];
        $this->Order_item_model->take_order($id_order_item);
        $sql = "UPDATE orders SET status = 'В работе' WHERE id_order = ? AND status = 'Новый заказ'";
        $this->db->query($sql, array($id_order));
        redirect('orders/ord_cook');
    }
}

public function complete_item()
{
    if(!empty($_POST)){
        $this->load->model('Order_item_model');
        $this->load->model('Order_model');
        $id_order_item = $_POST['id_order_item'];
        $sql = "SELECT id_order FROM order_items WHERE id_order_item = ?";
        $query = $this->db->query($sql, array($id_order_item));
        $item = $query->row_array();
        $id_order = $item['id_order'];
        $this->Order_item_model->complete_order($id_order_item);
        if($this->Order_item_model->check_order_status($id_order)) {
            $this->Order_model->update_order_status($id_order, 'Готов к подаче');
        }
        redirect('orders/ord_cook');
    }
}
}

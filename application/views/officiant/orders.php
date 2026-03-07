<div class="history">
    <div class="container">
        <h2 class="text-center">Заказы</h2>
        <div class="row row-cols-1 row-cols-md-3 g-4">
            <?php
            foreach ($orders as $row){
                if($row['status'] == 'Новый заказ'){
                    $edit = '<form action="officiant/order_cancel" method="post">
                        <input type="hidden" name="id_order" value="'.$row['id_order'].'">
                        <button type="submit" class="btn btn-danger">Отменить</button>
                    </form>';
                }
                else if($row['status'] == 'Отменен'){
                    $edit = '';
                }
                else if($row['status'] == 'В работе'){
                    $edit = '';
                }
                else if($row['status'] == 'Готов к подаче'){
                    $edit = '
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-success dropdown-toggle" data-bs-toggle="dropdown">
                            Оплатить
                        </button>
                        <ul class="dropdown-menu">
                            <li>
                                <form action="officiant/order_pay" method="post">
                                    <input type="hidden" name="id_order" value="'.$row['id_order'].'">
                                    <input type="hidden" name="payment_type" value="Наличные">
                                    <button type="submit" class="dropdown-item">Наличные</button>
                                </form>
                            </li>
                            <li>
                                <form action="officiant/order_pay" method="post">
                                    <input type="hidden" name="id_order" value="'.$row['id_order'].'">
                                    <input type="hidden" name="payment_type" value="Перевод по телефону">
                                    <button type="submit" class="dropdown-item">Перевод по телефону</button>
                                </form>
                            </li>
                            <li>
                                <form action="officiant/order_pay" method="post">
                                    <input type="hidden" name="id_order" value="'.$row['id_order'].'">
                                    <input type="hidden" name="payment_type" value="Банковская карта">
                                    <button type="submit" class="dropdown-item">Банковская карта</button>
                                </form>
                            </li>
                        </ul>
                    </div>';
                }
                else if($row['status'] == 'Оплачен'){
                    $edit = '<form action="officiant/order_complete" method="post">
                        <input type="hidden" name="id_order" value="'.$row['id_order'].'">
                        <button type="submit" class="btn btn-danger">Завершить</button>
                    </form>';
                }
                else {
                    $edit = '';
                }
                echo '<div class="col">
                        <div class="card h-100 shadow-sm border-secondary">
                            <div class="card-body d-flex flex-column">
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <h5 class="card-title text-dark fw-bold mb-1">Заказ №'.$row['id_order'].'</h5>
                                        <span class="badge bg-secondary">'.$row['status'].'</span>
                                    </div>
                                    <div class="d-flex align-items-center text-dark mt-2">
                                        <span class="me-3"><i class="bi bi-people me-1"></i>Столик №'.$row['id_table'].'</span>
                                    </div>
                                    <div class="d-flex align-items-center text-dark mt-2">
                                        <span class="me-3"><i class="bi bi-people me-1"></i>Количество гостей: 1 чел.</span>
                                    </div>
                                <div class="d-flex align-items-center text-dark mt-2">
                                        <span class="me-3"><i class="bi bi-people me-1"></i>Cоздан: '.$row['order_created'].'</span>
                                    </div>
                                </div>
                                <div class="mt-auto pt-3 border-top text-end">'.$edit.'</div>
                            </div>
                        </div>
                    </div>';
            }
            ?>
        </div>
    </div>
</div>
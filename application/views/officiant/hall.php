<div class="hall">
    <div class="container">
        <h2 class="text-center mt-3 mb-3">Основной зал</h2>
        <div class="row row-cols-1 row-cols-md-3 g-4">
            <?php
                foreach ($tables as $row) {
                    if($row['status'] == 'Свободен'){
                        $edit = '';
                    }
                    else if($row['status'] == 'Забронирован'){
                        // Проверяем, есть ли данные брони
                        if(isset($row['id_reservation']) && isset($row['id_user'])) {
                            $edit = '<form action="officiant/order_confirm" method="post">
                                <input type="hidden" name="id_table" value="'.$row['id_table'].'">
                                <input type="hidden" name="id_reservation" value="'.$row['id_reservation'].'">
                                <input type="hidden" name="id_user" value="'.$row['id_user'].'">
                                <button type="submit" class="btn btn-success">Подтвердить бронь</button>
                            </form>';
                        } else {
                            $edit = '<span class="text-muted">Нет активной брони</span>';
                        }
                    }
                    else {
                        $edit = '';
                    }
                    echo '<div class="col">
                            <div class="card h-100 shadow-sm border-secondary">
                                <div class="card-body d-flex flex-column">
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <h5 class="card-title text-dark fw-bold mb-1">Столик №' . $row['number'] . '</h5>
                                            <span class="badge bg-secondary">' . $row['status'] . '</span>
                                        </div>
                                        <div class="d-flex align-items-center text-dark mt-2">
                                            <span class="me-3"><i class="bi bi-people me-1"></i><b>Количество мест:</b> ' . $row['seats'] . ' мест</span>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <div class="d-flex align-items-start mb-2">
                                            <i class="bi bi-geo-alt text-primary mt-1 me-2"></i>
                                            <span class="text-dark"><b>Расположение:</b> ' . $row['description'] . '</span>
                                        </div>
                                    </div>
                                    <div class="mt-auto pt-3 border-top">
                                        '.$edit.'
                                    </a>
                                    </div>
                                </div>
                            </div>
                        </div>';
                    }
                    ?>
        </div>
        <h2 class="text-center mt-3 mb-3">Бронирования</h2>
        <table class="table">
            <tr>
                <th></th>
            </tr>
        </table>
    </div>
</div>
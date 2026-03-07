<main>
    <div class="container">
        <div class="row">
            <div class="col-lg-1"></div>
            <div class="col-lg-10">
                <div class="text-center mb-4">
                    <h2 class="display-7 fw-bold text-dark">Личный кабинет</h2>
                </div>
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th scope="col">№</th>
                            <th scope="col">Имя</th>
                            <th scope="col">Номер столика</th>
                            <th scope="col">Описание</th>
                            <th scope="col">Количество гостей</th>
                            <th scope="col">Дата</th>
                            <th scope="col">Время</th>
                            <th scope="col">Комментарий</th>
                            <th scope="col">Статус</th>
                            <th scope="col">Действие</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach ($reservation as $row) {
                            echo '
                            <tr>
                                <td>' . $row['id_reservation'] . '</td>
                                <td>' . $row['first_name'] . '</td>
                                <td>' . $row['number'] . '</td>
                                <td>' . $row['description'] . '</td>
                                <td>' . $row['guests_count'] . '</td>
                                <td>' . $row['reservation_date'] . '</td>
                                <td>' . $row['reservation_time'] . '</td>
                                <td>' . $row['comment'] . '</td>
                                <td><span class="badge bg-secondary">' . $row['status_bron'] . '</span></td>
                                 <td><a href="client/delete/' . $row['id_reservation'] . '"><button type="submit" class="btn btn-danger">Отменить</button></a></td>
                            </tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <div class="col-lg-1"></div>
        </div>
    </div>
</main>
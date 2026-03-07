<main>
    <div class="container">
        <div class="row">
            <div class="col-lg-1"></div>
            <div class="col-lg-10">
                <div class="text-center mb-4">
                    <h2 class="display-7 fw-bold text-dark">Мои заказы</h2>
                </div>
                
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th scope="col">№</th>
                            <th scope="col">Имя</th>
                            <th scope="col">Номер столика</th>
                            <th scope="col">Дата заказа</th>
                            <th scope="col">Тип платежей</th>
                            <th scope="col">Дата и время платежа</th>
                            <th scope="col">Статус</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // foreach ($order as $row) {
                        //     echo '
                        //     <tr>
                        //         <td>' . $row['id_order'] . '</td>
                        //         <td>' . $row['first_name'] . '</td>
                        //         <td>' . $row['number'] . '</td>
                        //         <td>' . $row['order_created'] . '</td>
                        //         <td>' . $row['payment_type'] . '</td>
                        //         <td>' . $row['payment_created'] . '</td>
                        //         <td><span class="badge bg-secondary">' . $row['status'] . '</span></td>
                        //     </tr>';
                        // }
                        ?>
                    </tbody>
                </table>
            </div>
            <div class="col-lg-1"></div>
        </div>
    </div>
</main>
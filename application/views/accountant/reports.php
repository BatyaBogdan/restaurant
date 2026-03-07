<main>
    <div class="container">
        <div class="row">
            <div class="col-lg-1"></div>
            <div class="col-lg-10">
                <div class="text-center mb-4">
                    <h2 class="display-7 fw-bold text-dark">Формирование отчета</h2>
                </div>
                <div class="container">
                    <div class="row">
                        <div class="col-lg-4"></div>
                        <div class="col-lg-4">
                            <div class="text-center">
                                <h4>За период</h4>
                            </div>
                            <form action="accountant/report" method="post">
                                <div class="mb-3">
                                    <label for="start_date" class="form-label">с</label>
                                    <input type="date" class="form-control" name="start_date" required>
                                </div>
                                <div class="mb-3">
                                    <label for="end_date" class="form-label">по</label>
                                    <input type="date" class="form-control" name="end_date" required>
                                </div>
                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <button class="btn btn-primary me-md-2" type="submit">Поиск</button>
                                </div>
                            </form>
                        </div>
                        <div class="col-lg-4"></div>
                    </div>
                </div>
                <?php
                $total_sum = 0;
                foreach ($ofitsiant as $row) {
                    $total_sum += $row['total'];
                }
                ?>
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th scope="col">№</th>
                            <th scope="col">Дата и время</th>
                            <th scope="col">Имя официанта</th>
                            <th scope="col">Сумма выручки, руб</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach ($ofitsiant as $row) {
                            echo '
                            <tr>
                                <td>' . $row['id_order'] . '</td>
                                <td>' . $row['order_closed'] . '</td>
                                <td>' . $row['first_name'] . '</td>
                                <td>' . number_format($row['total'], 0, ',', ' ') . '</td>
                            </tr>';
                        }
                        ?>
                        <tr>
                            <td colspan="3" class="text-end fw-normal"><b>Всего:</b></td>
                            <td class="fw-normal"><?php echo number_format($total_sum, 0, ',', ' '); ?> руб</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="col-lg-1"></div>
        </div>
    </div>
</main>
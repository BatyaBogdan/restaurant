<div class="container py-4">
    <div class="row">
        <div class="col-12">
            <h1>Заказы на приготовление</h1>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <p class="lead text-end">Дата: <span id="order-date"><?= date('Y-m-d'); ?></span></p>
        </div>
    </div>
    <hr class="my-4">

    <table class="table table-hover">
        <thead class="table-light">
            <tr>
                <th scope="col" class="ps-4">№</th>
                <th scope="col">Название</th>
                <th scope="col">Категория</th>
                <th scope="col">Количество</th>
                <th scope="col">Столик</th>
                <th scope="col">Статус</th>
                <th scope="col">Действите</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $row): ?>
                <tr>
                    <td class="ps-4 fw-medium"><?= $row['id_order_item'] ?></td>
                    <td><?= $row['dish_name'] ?></td>
                    <td><?= $row['category_name'] ?></td>
                    <td><?= $row['quantity'] ?></td>
                    <td><?= $row['id_table'] ?></td>
                    <td><?= $row['item_status'] ?></td>
                    <td>
                        <?php if ($row['item_status'] == 'Новый заказ'): ?>
                            <form action="/orders/take_item" method="post">
                                <input type="hidden" name="id_order_item" value="<?= $row['id_order_item'] ?>">
                                <button type="submit" class="btn btn-sm btn-warning">Взять в работу</button>
                            </form>
                        <?php elseif ($row['item_status'] == 'Готовится'): ?>
                            <form action="/orders/complete_item" method="post">
                                <input type="hidden" name="id_order_item" value="<?= $row['id_order_item'] ?>">
                                <button type="submit" class="btn btn-sm btn-success">Приготовлено</button>
                            </form>
                        <?php else: ?>
                            <span class="badge bg-secondary"><?= $row['item_status'] ?></span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
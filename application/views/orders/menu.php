<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <h2 class="h3 mb-4">Составление меню</h2>
            <div class="card shadow-sm border-0">
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th scope="col" class="ps-4">№</th>
                                <th scope="col">Название</th>
                                <th scope="col">Категория</th>
                                <th scope="col">Цена</th>
                                <th scope="col">Вес</th>
                                <th scope="col">Действия</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($dishes as $row): ?>
                                <tr>
                                    <td class="ps-4 fw-medium"><?= $row['id_dish'] ?></td>
                                    <td><?= $row['dish_name'] ?></td>
                                    <td><?= $row['category_name'] ?></td>
                                    <td><?= $row['price'] ?> ₽</td>
                                    <td><?= $row['weight'] ?> г</td>
                                    <td class="pe-4">
                                        <a href="/orders/edit/<?= $row['id_dish'] ?>" class="btn btn-sm btn-warning me-1" title="Изменить">
                                            <img src="img/edit.svg" width="16" height="16" alt="Изменить">
                                        </a>
                                        <a href="/orders/delete_dish/<?= $row['id_dish'] ?>" class="btn btn-sm btn-danger" title="Удалить" onclick="return confirm('Удалить блюдо <?= $row['dish_name'] ?>?')">
                                            <img src="img/dash.svg" width="16" height="16" alt="Удалить">
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
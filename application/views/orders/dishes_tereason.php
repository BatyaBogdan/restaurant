<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm mt-5 p-4">
                <h2 class="h3 mb-4">Изменение блюда</h2>
                <form action="/orders/update" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="id_dish" value="<?= $record->id_dish ?>">
                    <div class="mb-3">
                        <label class="form-label">Название</label>
                        <input type="text" name="dish_name" class="form-control"
                            value="<?= $record->dish_name ?>"
                            placeholder="Введите название" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Описание</label>
                        <textarea class="form-control" name="description" rows="3" required><?= $record->description ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Категория</label>
                        <select class="form-control" name="id_category" required>
                            <option value="" disabled>Выберите категорию</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?= $category['id_category'] ?>"
                                    <?= $category['id_category'] == $record->id_category ? 'selected' : '' ?>>
                                    <?= $category['category_name'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Цена (₽)</label>
                            <input type="number" step="0.01" name="price" class="form-control" value="<?= $record->price ?>" placeholder="0.00" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Вес (гр)</label>
                            <input type="number" name="weight" class="form-control" value="<?= $record->weight ?>" placeholder="0" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Технология приготовления</label>
                        <textarea class="form-control" name="technology" rows="3" placeholder="Опишите процесс приготовления..."><?= $record->technology ?></textarea>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <a href="/orders/ord_menu" class="btn btn-secondary px-3 py-1">Отмена</a>
                        <button type="submit" class="btn btn-primary px-3 py-1">Изменить</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
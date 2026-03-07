<div class="panel" data-base-url="<?=base_url()?>">
    <div class="container">
        <h2 class="text-center">Панель официанта</h2>
        <div class="card mb-3">
            <div class="card-body">
                <div class="row">
                    <div class="col-auto">
                        <label class="col-form-label">Столик</label>
                    </div>
                    <div class="col-auto">
                        <input type="number" id="tableNumber" class="form-control" value="1">
                    </div>
                    <div class="col-auto">
                        <button class="btn btn-primary" id="findOrderBtn">Найти</button>
                    </div>
                </div>
            </div>
        </div>
        <div id="orderInfo" style="display:none;">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            Заказ №<span id="orderDisplay"></span>
                        </h5>
                        <h5 class="mb-0">
                            Стол №<span class="text-muted" id="tableDisplay"></span>
                        </h5>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-3 align-items-center">
                        <div class="col-auto">
                            <label class="col-form-label">Поиск</label>
                        </div>
                        <div class="col-auto" style="width: 300px;">
                            <input type="text" id="dishSearch" class="form-control" placeholder="Введите название блюда..." list="dishList" autocomplete="off">
                            <datalist id="dishList">
                                <?php
                                foreach ($dishes as $row) {
                                    echo '<option value="' . $row['dish_name'] . '" data-id="' . $row['id_dish'] . '" data-price="' . $row['price'] . '">';
                                }
                                ?>
                            </datalist>
                        </div>
                        <div class="col-auto">
                            <input type="number" id="dishQuantity" class="form-control" value="1" min="1" style="width:70px;">
                        </div>
                        <div class="col-auto">
                            <button class="btn btn-success" id="addDishBtn">+ Добавить</button>
                        </div>
                    </div>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Блюдо</th>
                                <th>Количество</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody id="orderItemsList"></tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" id="totalAmount" class="text-end"><strong></strong></td>
                            </tr>
                        </tfoot>
                    </table>
                    <div class="text-end">
                        <button class="btn btn-success" id="saveBtn">Сохранить</button>
                    </div>
                </div>
            </div>
        </div>
        <div id="errorMessage" class="alert alert-danger mt-3" style="display:none;"></div>
    </div>
</div>

<script src="js/order.js"></script>
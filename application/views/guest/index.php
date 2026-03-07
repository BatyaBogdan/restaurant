<main>
    <div class="container">
        <div class="row">
            <div class="col-lg-1"></div>
            <div class="col-lg-10">
                <div class="text-center">
                    <h2>Red Square</h2>
                </div>
                <div class="container">
                    <div class="row">
                        <div class="col-lg-1"></div>
                        <div class="col-lg-10">
                            <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
                                <div class="carousel-indicators">
                                    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                                    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
                                    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
                                </div>
                                <div class="carousel-inner">
                                    <div class="carousel-item active">
                                        <img src="img/vid_restorana1.png" class="d-block w-100" alt="...">
                                    </div>
                                    <div class="carousel-item">
                                        <img src="img/vid_restorana2.png" class="d-block w-100" alt="...">
                                    </div>
                                    <div class="carousel-item">
                                        <img src="img/vid_restorana3.png" class="d-block w-100" alt="...">
                                    </div>
                                </div>
                                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Previous</span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Next</span>
                                </button>
                            </div>
                            <div class="col-lg-1"></div>
                        </div>
                    </div>
                </div>
                <!-- Меню -->
                <section id="menyu">
                    <div class="text-center">
                        <h2>Меню</h2>
                    </div>
                    <div class="">
                        <form action="guest/index" method="post" class="d-flex gap-3 ms-auto me-auto" style="width: 260px;">
                            <div class="mb-2">
                                <select name="category_name" class="form-control">
                                    <option value="">Все</option>
                                    <option value="1">Закуска</option>
                                    <option value="2">Первое блюдо</option>
                                    <option value="3">Второе блюдо</option>
                                    <option value="4">Десерт</option>
                                    <option value="5">Напитки</option>
                                </select>
                            </div>
                            <div class="mb-2">
                                <button type="submit" class="btn btn-secondary">Фильтр</button>
                            </div>
                        </form>
                        <div class="row row-cols-1 row-cols-md-3 g-4">
                            <?php
                            foreach ($menu as $row) {
                                echo '
                        <div class="col">
                            <div class="card h-100 border-secondary mb-3">
                                <img src="' . $row['dish_image'] . '" class="card-img-top" alt="...">
                                <div class="card-body">
                                    <h5 class="card-title">' . $row['dish_name'] . '</h5>
                                    <p class="card-text">' . $row['description'] . '</p>
                                    <p class="card-text"><b>Вес:</b> ' . $row['weight'] . '</p>
                                    <small class="text-body-dark"><b>' . $row['price'] . ' рублей</b></small>
                                </div>
                            </div>
                        </div>
                        ';
                            }
                            ?>
                        </div>
                    </div>
                </section>
                <section id="stoliki">
                    <!-- Столы -->
                    <div class="text-center">
                        <h2>Столы</h2>
                    </div>
                    <div class="row row-cols-1 row-cols-md-3 g-4">
                        <?php
                        foreach ($tables as $row) {
                            echo '
                        <div class="col">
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
                                    <a href="auth/login" class="btn btn-secondary w-100">
                                        Забронировать
                                    </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        ';
                        }
                        ?>
                    </div>
                </section>
                <!-- О нас -->
                <section id="o_nas">
                    <div class="text-center">
                        <h2>О нас</h2>
                    </div>
                    <div class="container">
                        <div style="display:flex;flex-wrap:wrap;gap:30px;justify-content:center">
                            <div style="flex:1 1 280px;background:#fff;border-radius:12px;padding:35px 20px;text-align:center;box-shadow:0 4px 15px #0000001a">
                                <div style="font-size:48px">🍽️</div>
                                <h3 style="margin:15px 0 10px;font-size:22px">Авторская кухня</h3>
                                <p style="margin:0;font-size:15px;line-height:1.5;color:#333">Шеф-повар создает уникальное меню.</p>
                            </div>
                            <div style="flex:1 1 280px;background:#fff;border-radius:12px;padding:35px 20px;text-align:center;box-shadow:0 4px 15px #0000001a">
                                <div style="font-size:48px">🏠</div>
                                <h3 style="margin:15px 0 10px;font-size:22px">Уютная атмосфера</h3>
                                <p style="margin:0;font-size:15px;line-height:1.5;color:#333">Интерьер для встреч и праздников.</p>
                            </div>
                            <div style="flex:1 1 280px;background:#fff;border-radius:12px;padding:35px 20px;text-align:center;box-shadow:0 4px 15px #0000001a">
                                <div style="font-size:48px">🎉</div>
                                <h3 style="margin:15px 0 10px;font-size:22px">Проведение мероприятий</h3>
                                <p style="margin:0;font-size:15px;line-height:1.5;color:#333">Банкеты, свадьбы, корпоративы.</p>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
            <div class="col-lg-1"></div>
        </div>
    </div>
</main>
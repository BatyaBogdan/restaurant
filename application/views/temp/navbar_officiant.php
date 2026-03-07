    <header>
        <nav class="navbar navbar-expand-lg bg-danger" data-bs-theme="dark">
            <div class="container">
                <a class="navbar-brand" href="guest/index"><img src="img/logo.svg" alt="Logo" width="30" height="24" class="d-inline-block align-text-top">Red Square</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link text-light" href="officiant/panel">Панель</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-light" href="officiant/hall">Зал</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-light" href="officiant/orders">Заказы</a>
                    </li>
                </ul>
                <div class="text-end">
                    
                    <span class="text-light me-2">Официант: <?php echo $this->session->userdata('first_name');?></span>
                    <a href="auth/logout" class="btn btn-outline-light">Выйти</a>
                </div>
                </div>
            </div>
        </nav>
    </header>
    <main class="flex-shrink-0">
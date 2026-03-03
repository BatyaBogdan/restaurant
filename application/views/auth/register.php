<div class="reg">
    <div class="container">
        <h2 class="text-center mb-4 mt-4">Регистрация</h2>
        <h3 class="text-center mb-4 text-danger"><?php echo $this->session->flashdata('login');?></h3>
        <h3 class="text-center mb-4 text-danger"><?php echo $this->session->flashdata('error');?></h3>
        <form action="auth/sign_up" class="card p-4 mb-4" method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="first_name" class="form-label">Имя</label>
                <input type="text" name="first_name" class="form-control" required placeholder="Введите свое имя">
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">E-mail</label>
                <input type="email" name="email" class="form-control" required placeholder="Введите E-mail">
            </div>
            <div class="mb-3">
                <label for="login" class="form-label">Логин</label>
                <input type="text" name="login" class="form-control" required placeholder="Придумайте логин">
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Пароль</label>
                <input type="password" name="password" class="form-control" required placeholder="Придумайте пароль">
            </div>
            <div class="mb-3">
                <label for="repass" class="form-label">Подтвердите пароль</label>
                <input type="password" name="repass" class="form-control" required placeholder="Введите еще раз пароль">
            </div>
            <button type="submit" class="btn btn-success">Создать</button>
        </form>
    </div>
</div>
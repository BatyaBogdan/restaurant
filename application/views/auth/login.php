<div class="login">
    <div class="container">
        <h2 class="text-center mb-4 mt-4">Авторизация</h2>
        <h3 class="text-center mb-4text-danger"><?php echo $this->session->flashdata('error');?></h3>
        <h3 class="text-center mb-4text-success"><?php echo $this->session->flashdata('reg');?></h3>
        <form action="auth/sign_in" class="card p-4 mb-4" method="post">
            <div class="mb-3">
                <label for="login" class="form-label">Логин</label>
                <input type="text" name="login" class="form-control" required placeholder="Введите логин">
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Пароль</label>
                <input type="password" name="password" class="form-control" required placeholder="Введите пароль">
            </div>
            <p class="text-center">У вас нет аккаунта? <a href="auth/register">Зарегистрируйтесь!</a></p>
            <button type="submit" class="btn btn-success">Войти</button>
        </form>
    </div>
</div>
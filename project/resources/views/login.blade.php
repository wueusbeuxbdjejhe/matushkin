


<div>
    <form action="{{route('login')}}" method="post">
        @csrf
        <br>
    <h1>Страница входа</h1>
        <br>
        <label for="">Логин:</label>
        <br>
        <input type="text" name="login" id="login">
        @error('login')
        <span style="color: red">{{ $message }}</span>
        @enderror
        <br><br>
        <label for="">Пароль:</label>
        <br>
        <input type="password" name="password" id="password">
        @error('password')
        <span style="color: red">{{ $message }}</span>
        @enderror
        <br><br>
        <button type="submit">Войти</button>
        <br>
        <a class="qwe"  href="/signup">Ещё не зарегистрированы</a>
        <br><br><br>
        <a href="/">Назад на главную страницу</a>
    </form>


</div>


<style>

.qwe {
    text-decoration: none;
}

    body {
        margin: 0 auto;
        text-align: center;
    }
</style>

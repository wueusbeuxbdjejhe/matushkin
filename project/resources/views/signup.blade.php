




<div>


    <form action="{{route('register')}}" method="post">
        @csrf
        <br>
        <h1>Страница регистрации</h1>
        <br>
        <label for="">Имя:</label>
        <br>
        <input type="text" name="name" id="name" >
        @error('name')
            <span style="color: red"> {{$message}}</span>
        @enderror
        <br><br>
        <label for="">Фамилия:</label>
        <br>
        <input type="text" name="surname" id="surname" >
        @error('surname')
        <span style="color: red"> {{$message}}</span>
        @enderror
        <br><br>
        <label for="">Отчество:</label>
        <br>
        <input type="text" name="patronymic" id="patronymic" >
        @error('patronymic')
        <span style="color: red"> {{$message}}</span>
        @enderror
        <br><br>
        <label for="">Телефон:</label>
        <br>
        <input type="number" name="phone" id="phone" placeholder="8(XXX)XXX-XX-XX)" >
        @error('phone')
        <span style="color: red"> {{$message}}</span>
        @enderror
        <br><br>
        <label for="">email:</label>
        <br>
        <input type="email" name="email" id="email" >
        @error('email')
        <span style="color: red"> {{$message}}</span>
        @enderror
        <br><br>
        <label for="">Логин:</label>
        <br>
        <input type="text" name="login" id="login" >
        @error('login')
        <span style="color: red"> {{$message}}</span>
        @enderror
        <br><br>
        <label for="">Пароль:</label>
        <br>
        <input type="password" name="password" id="password" >
        @error('password')
        <span style="color: red"> {{$message}}</span>
        @enderror
        <br><br>
        <button type="submit">Создать пользователя</button>
        <br>
        <a class="qwe" href="/logins">Если вы уже зарегистрированы</a>
        <br><br><br>
        <a href="/">Назад на главную страницу</a>
    </form>


</div>


<style>
    .qwe {
        text-decoration: none;
    }
    body {
        margin:  0 auto;
        text-align: center;
    }




</style>

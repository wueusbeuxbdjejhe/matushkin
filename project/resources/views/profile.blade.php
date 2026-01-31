<div>
    <form action="{{route('store')}}" method="post">

@csrf
        <h1>Демо экзамен</h1>
<nav>
            <a href="/signup">Регистрация</a>
            <a href="/logins">Вход</a>
            <a href="/zayavka">Создание заявки</a>
</nav>


    </form>


</div>


<style>
    nav {
        background-color: blue;
        width: 100%;
        height: 100px;
        color: white;
    }
    a {
        color: white;
        font-size: 30px;
        padding: 50px;
        text-decoration: none;
       position: relative;
        left: 660px;
    }




    h1 {
        margin: 0 auto;
        padding: 50px;
        text-align: center;
        position: relative;
    }
</style>

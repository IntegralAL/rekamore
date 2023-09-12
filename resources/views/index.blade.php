<html>
 <head>
<title>Главная страница</title>
 </head>
<body>
   <div>
       <h2>Главная страница</h2>
       @guest
           <a href="{{ route('register') }}">Регистрация пользователя</a><br>
           <a href="{{ route('login') }}">Авторизация пользователя</a><br>
           <a href="{{ route('admin.register') }}">Регистрация админа</a><br>
           <a href="{{ route('admin.login') }}">Авторизация админа</a><br>
       @else
           <a href="{{ route('admin.index') }}">Админка</a><br>
           <a href="{{ route('home') }}">Личный кабинет пользователя</a><br>
           <a href="{{ route('admin.logout') }}">Выйти</a><br>
       @endif


   </div>
</body>
</html>

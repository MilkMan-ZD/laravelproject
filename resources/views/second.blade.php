<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Second page</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <header>
        <div>
            <div>
                <img src="{{ Vite::asset('resources/images/logo.png') }}" alt="">
            </div>
            <div>
                <li><a href="/second">Главная</a></li>
                <li><a href="/second">Массивы</a></li>
            </div>
        </div>
    </header>
    <a href="/">Первая страница</a>
    <div class="container flex-row justify-center items-center">
        <div class="container text-center">
            <div class="row">
                <div class="col">
                    <img src="{{ Vite::asset('resources/images/papyasOne.png') }}" alt="">
                    <p>Папуас</p>
                </div>
                <div class="col">
                    <img src="{{ Vite::asset('resources/images/papyasOne.png') }}" alt="">
                    <p>Папуас</p>
                </div>
                <div class="col">
                    <img src="{{ Vite::asset('resources/images/papyasOne.png') }}" alt="">
                    <p>Папуас</p>
                </div>
            </div>
        </div>
    </div>
    <footer>
        <p>&copy Зарайский Данила Дмитриевич 2026</p>
    </footer>

</body>

</html>
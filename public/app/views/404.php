<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 — Страница не найдена</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">

    <!-- шапка -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/">Мой Сайт</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="/">Главная</a></li>
                    <li class="nav-item"><a class="nav-link" href="/portfolio">Портфолио</a></li>
                    <li class="nav-item"><a class="nav-link" href="/contacts">Контакты</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container py-5">
        <div class="row align-items-center g-4">
            
            <div class="col-md-6">
                <div class="error-number-wrapper">
                    <h1 class="display-1 fw-bold text-dark mb-3">404</h1>
                </div>
                <h2 class="fw-bold text-dark mb-4">Упс! Что-то пошло не так.</h2>
                <p class="text-muted mb-4">
                    Кажется, ты попал на страницу, которой не существует. Возможно, ссылка устарела, 
                    или ты опечатался в адресе. Не переживай, мы поможем тебе найти дорогу.
                </p>
                
                <div class="d-grid gap-2 d-md-flex justify-content-md-start">
                    <a href="/" class="btn btn-dark btn-lg px-4">На главную</a>
                    <a href="/portfolio" class="btn btn-outline-dark btn-lg px-4">В портфолио</a>
                </div>
            </div>

            <div class="col-md-6 d-flex justify-content-center">
                <div class="card h-100 border-0 shadow-sm bg-white p-4" style="max-width: 350px;">
                    <div class="text-center py-5">
                        <p class="text-muted">
                            🗺️ Мы не смогли найти эту страницу,<br>
                            но вот куда можно пойти прямо сейчас:
                        </p>
                        <ul class="list-unstyled text-start mt-4">
                            <li class="mb-2"><a href="/portfolio/cafe-landing" class="text-decoration-none">Лендинг для кафе</a></li>
                            <li class="mb-2"><a href="/portfolio/shop-mvc" class="text-decoration-none">Интернет-магазин (MVC)</a></li>
                            <li class="mb-2"><a href="/portfolio/blog-php" class="text-decoration-none">Блог на PHP</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Футер -->
    <footer class="bg-light text-center py-3 mt-5 text-muted">
        <p>&copy; <?= date('Y') ?> Мой Сайт. Все права защищены.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

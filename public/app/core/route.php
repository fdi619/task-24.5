<?php
class Route
{
    public static function start()
    {
        // контроллер и действие по умолчанию
        $controller_name = 'Main';
        $action_name = 'index';

        $routes = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $routes = preg_replace('/[^a-zA-Z0-9_\/]/', '', trim($routes, '/'));

        // получаем имя контроллера
        if (!empty($routes)) {
            $controller_name = $routes;
        }

        // добавляем префиксы
        $model_name      = 'model_' . $controller_name;
        $controller_name = 'controller_' . $controller_name;
        $action_name     = 'action_' . $action_name;

        // базовый путь к папке app (route.php лежит в app/core/)
        $app_path = dirname(__DIR__);

        // подцепляем файл с классом модели (модели может и не быть)
        $model_file = strtolower($model_name) . '.php';
        $model_path = $app_path . '/models/' . $model_file;
        if (file_exists($model_path)) {
            include $model_path;
        }

        // подцепляем файл с классом контроллера
        $controller_file = strtolower($controller_name) . '.php';
        $controller_path = $app_path . '/controllers/' . $controller_file;
        if (!file_exists($controller_path)) {
            self::ErrorPage404(); // выход внутри метода
        }
        include $controller_path;

        // создаём контроллер
        $controller = new $controller_name;
        $action = $action_name;

        if (method_exists($controller, $action)) {
            $controller->$action();
        } else {
            self::ErrorPage404();
        }
    }

    // показываем 404 напрямую и останавливаем скрипт
    public static function ErrorPage404()
    {
        header('HTTP/1.1 404 Not Found', true, 404);
        include dirname(__DIR__) . '/views/404.php';
        exit; // критично: без этого выполнение продолжится
    }
}

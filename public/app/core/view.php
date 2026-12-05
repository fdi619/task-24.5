<?php
class View
{
    public function generate($content_view, $template_view, $data = null)
    {
        // 1. Поднимаемся из core на 2 уровня вверх (в public), затем заходим в app/views
        $basePath = dirname(dirname(__DIR__)) . '/app/views/';
        
        // 2. Формируем полный путь. Добавляем .php, если пользователь забыл
        if (pathinfo($template_view, PATHINFO_EXTENSION) !== 'php') {
            $template_view .= '.php';
        }
        
        $fullPath = $basePath . $template_view;

        // 3. Жесткая проверка: если файла нет — выводим понятную ошибку и останавливаемся
        if (!file_exists($fullPath)) {
            die("Ошибка: Файл шаблона не найден!<br>
                 Ищем: $fullPath<br>
                 Проверьте имя файла в контроллере и наличие файла в папке app/views.");
        }

        // 4. Передаем \$data в контекст подключаемого файла.
        // В самом файле template_view.php переменная \$data будет доступна напрямую.
        // Мы убрали extract(), чтобы избежать конфликтов имен переменных.
        include $fullPath;
    }
}

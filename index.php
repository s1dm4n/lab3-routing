<?php
// index.php – фронт-контроллер

// Определяем путь к корню проекта относительно домена
$basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
// Если проект в корне сайта, $basePath будет пустой строкой

// Автозагрузка (если нужно)
spl_autoload_register(function (string $className) {
    require_once __DIR__ . '/handlers/' . $className . '.php';
});

// Получаем маршрут
$route = $_GET['route'] ?? '';

// Подключаем конфигурацию роутов
$routes = require __DIR__ . '/routes.php';

// Ищем подходящий маршрут
$isRouteFound = false;
foreach ($routes as $pattern => $controllerAndAction) {
    preg_match($pattern, $route, $matches);
    if (!empty($matches)) {
        $isRouteFound = true;
        break;
    }
}

if (!$isRouteFound) {
    http_response_code(404);
    echo '404 Страница не найдена';
    exit;
}

// Убираем полное совпадение (нулевой элемент)
unset($matches[0]);

// Извлекаем имя контроллера и метод
[$controllerName, $actionName] = $controllerAndAction;

// Создаём контроллер и вызываем метод с параметрами
$controller = new $controllerName();
$controller->$actionName(...$matches);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Работа с роутингом.</title>
</head>
<body>
    <br>
    <a href="<?= $basePath ?>/hello/Мир" class="btn btn-hello">Сказать Привет</a>
    <a href="<?= $basePath ?>/bye/Мир" class="btn btn-bye">Сказать Пока</a>
</body>
</html>
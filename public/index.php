<?php

declare(strict_types= 1);

// Загружаем автозагрузчик Composer
require_once __DIR__ . "\\..\\vendor\\autoload.php";

// Получаем контейнер
$container = App\Container\Container::getInstance();

// Обработка маршрута
$route = $_REQUEST['route'] ?? 'task/list'; // Используем $_REQUEST для GET и POST

try {
    $controller = $container->get(App\Controller\TaskController::class);
    
    switch ($route) {
        case 'task/list':
            echo $controller->list();
            break;
            
        case 'task/add':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                // Для POST обрабатываем добавление
                $controller->add();
            } else {
                // Для GET показываем форму
                echo $controller->add();
            }
            break;
            
        case 'task/toggle':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $controller->toggleComplete();
            } else {
                // Если не POST, редиректим на список
                header('Location: ?route=task/list');
                exit;
            }
            break;
            
        case 'task/delete':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $controller->delete();
            } else {
                header('Location: ?route=task/list');
                exit;
            }
            break;
            
        default:
            http_response_code(404);
            echo '<h1>404 - Страница не найдена</h1>';
            echo '<p>Доступные маршруты:</p>';
            echo '<ul>';
            echo '<li><a href="?route=task/list">Список задач</a></li>';
            echo '<li><a href="?route=task/add">Добавить задачу</a></li>';
            echo '</ul>';
            break;
    }
} catch (\PDOException $e) {
    http_response_code(500);
    echo '<h1>Ошибка базы данных</h1>';
    echo '<p>' . htmlspecialchars($e->getMessage()) . '</p>';
} catch (\Exception $e) {
    http_response_code(500);
    echo '<h1>Ошибка приложения</h1>';
    echo '<p>' . htmlspecialchars($e->getMessage()) . '</p>';
    if (ini_get('display_errors')) {
        echo '<pre>' . htmlspecialchars($e->getTraceAsString()) . '</pre>';
    }
}
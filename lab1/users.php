<?php

declare(strict_types=1);

use MyProject\Classes\User;
use MyProject\Classes\SuperUser;

// Вывод обычным текстом, чтобы переносы строк и print_r читались в браузере
header('Content-Type: text/plain; charset=utf-8');

/**
 * Автозагрузка классов: MyProject\Classes\User -> MyProject/Classes/User.php
 */
spl_autoload_register(function (string $class): void {
    $file = __DIR__ . '/' . str_replace('\\', '/', $class) . '.php';
    if (is_file($file)) {
        require_once $file;
    }
});

$user1 = new User('Иван Петров', 'ivan', 'qwerty123');
$user2 = new User('Мария Смирнова', 'maria', 'pass456');
$user3 = new User('Олег Кузнецов', 'oleg', 'secret789');

$user1->showInfo();
$user2->showInfo();
$user3->showInfo();

$user = new SuperUser('Анна Админова', 'admin', 'root000', 'administrator');
$user->showInfo();

print_r($user->getInfo());
echo PHP_EOL;

echo 'Всего обычных пользователей: ' . User::$count . PHP_EOL;
echo 'Всего супер-пользователей: ' . SuperUser::$count . PHP_EOL;
echo PHP_EOL;

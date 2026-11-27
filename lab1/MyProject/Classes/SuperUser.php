<?php

declare(strict_types=1);

namespace MyProject\Classes;

require_once __DIR__ . '/User.php';

/**
 * Супер-пользователь: обычный пользователь с ролью.
 *
 * @package MyProject\Classes
 */
class SuperUser extends User implements SuperUserInterface
{
    /**
     * Количество созданных объектов класса SuperUser.
     *
     * @var int
     */
    public static int $count = 0;

    /**
     * Роль пользователя.
     *
     * @var string
     */
    public string $role;

    /**
     * Создаёт супер-пользователя.
     *
     * @param string $name     Имя пользователя
     * @param string $login    Логин пользователя
     * @param string $password Пароль пользователя
     * @param string $role     Роль пользователя
     */
    public function __construct(string $name, string $login, string $password, string $role)
    {
        parent::__construct($name, $login, $password);
        $this->role = $role;
        self::$count++;
    }

    /**
     * Выводит информацию о пользователе вместе с ролью.
     *
     * @return void
     */
    public function showInfo(): void
    {
        echo "Имя: {$this->name}" . PHP_EOL;
        echo "Логин: {$this->login}" . PHP_EOL;
        echo "Роль: {$this->role}" . PHP_EOL;
        echo str_repeat('-', 30) . PHP_EOL;
    }

    /**
     * Возвращает свойства объекта в виде ассоциативного массива.
     *
     * Пароль не включается: это приватное свойство класса User,
     * и из SuperUser оно недоступно (и выдавать его наружу небезопасно).
     *
     * @return array<string, string>
     */
    public function getInfo(): array
    {
        return [
            'name'  => $this->name,
            'login' => $this->login,
            'role'  => $this->role,
        ];
    }
}

<?php

declare(strict_types=1);

namespace MyProject\Classes;

/**
 * Обычный пользователь системы.
 *
 * Хранит имя, логин и пароль, считает количество созданных
 * экземпляров именно класса User (наследники считаются отдельно).
 *
 * @package MyProject\Classes
 */
class User extends AbstractUser
{
    /**
     * Количество созданных объектов класса User.
     *
     * @var int
     */
    public static int $count = 0;

    /**
     * Имя пользователя.
     *
     * @var string
     */
    public string $name;

    /**
     * Логин пользователя.
     *
     * @var string
     */
    public string $login;

    /**
     * Пароль пользователя.
     *
     * @var string
     */
    private string $password;

    /**
     * Создаёт пользователя.
     *
     * @param string $name     Имя пользователя
     * @param string $login    Логин пользователя
     * @param string $password Пароль пользователя
     */
    public function __construct(string $name, string $login, string $password)
    {
        $this->name = $name;
        $this->login = $login;
        $this->password = $password;

        // Считаем только «чистые» объекты User, чтобы создание
        // SuperUser (который вызывает этот конструктор) не увеличивало счётчик.
        if (static::class === self::class) {
            self::$count++;
        }
    }

    /**
     * Выводит информацию о пользователе.
     *
     * @return void
     */
    public function showInfo(): void
    {
        echo "Имя: {$this->name}" . PHP_EOL;
        echo "Логин: {$this->login}" . PHP_EOL;
        echo str_repeat('-', 30) . PHP_EOL;
    }

    /**
     * Сообщает об удалении пользователя.
     */
    public function __destruct()
    {
        echo "Пользователь {$this->login} удален" . PHP_EOL;
    }
}

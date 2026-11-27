<?php

declare(strict_types=1);

namespace MyProject\Classes;

/**
 * Абстрактный пользователь.
 *
 * Задаёт общий контракт для всех пользователей системы:
 * каждый наследник обязан уметь выводить информацию о себе.
 *
 * @package MyProject\Classes
 */
abstract class AbstractUser
{
    /**
     * Выводит информацию о пользователе.
     *
     * @return void
     */
    abstract public function showInfo(): void;
}

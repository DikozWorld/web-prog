<?php

declare(strict_types=1);

namespace MyProject\Classes;

/**
 * Интерфейс супер-пользователя.
 *
 * @package MyProject\Classes
 */
interface SuperUserInterface
{
    /**
     * Возвращает свойства объекта в виде ассоциативного массива
     * «имя свойства => значение».
     *
     * @return array<string, string>
     */
    public function getInfo(): array;
}

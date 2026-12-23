<?php

use Animals\Animal;

// Класс собаки наследует базовый класс животного
class Dog extends Animal
{
    // Конструктор собаки
    public function __construct(string $name = 'Dog', float $weight = 45, int $age = 4)
    {
        // Передаём общие параметры в родительский класс
        parent::__construct($name, $weight, $age);
    }

    // Как собака передвигается
    public function move(): string { return "{$this->name} runs fast."; }

    // Какой звук издаёт собака
    public function sound(): string { return "{$this->name} barks."; }

    // Какую пользу приносит собака
    public function purpose(): string { return "{$this->name} herds sheep."; }
}

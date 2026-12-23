<?php

use Animals\Animal;

// Класс овцы наследует базовый класс животного
class Sheep extends Animal
{
    // Длина шерсти с проверкой на отрицательное значение
    public float $woolLength = 0.0 {
        set(float $value) {
            if ($value < 0) {
                throw new InvalidArgumentException('Длина шерсти не может быть отрицательной.');
            }
            $this->woolLength = $value;
        }
    }

    // Объём молока с проверкой на отрицательное значение
    public float $milkVolume = 0.0 {
        set(float $value) {
            if ($value < 0) {
                throw new InvalidArgumentException('Объём молока не может быть отрицательным.');
            }
            $this->milkVolume = $value;
        }
    }

    // Конструктор овцы
    public function __construct(
        string $name = 'Sheep',
        float $weight = 50,
        int $age = 10,
        float $woolLength = 2.0
    ) {
        // Передаём общие параметры в родительский класс
        parent::__construct($name, $weight, $age);
        // Задаём длину шерсти
        $this->woolLength = $woolLength;
    }

    // Как овца передвигается
    public function move(): string
    {
        return "{$this->name} walks slowly.";
    }

    // Какой звук издаёт овца
    public function sound(): string
    {
        return "{$this->name} bleats.";
    }

    // Какую пользу приносит овца
    public function purpose(): string
    {
        return "{$this->name} gives wool.";
    }
}

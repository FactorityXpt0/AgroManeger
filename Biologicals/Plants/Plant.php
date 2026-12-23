<?php

namespace Plants;

use Entity;

// Класс растения наследует базовый класс сущности
class Plant extends Entity
{
    // Уровень воды: читать можно всем, менять — только внутри класса
    public private(set) float $water {
        set(float $value_water) {
            if ($value_water < 0.0) {
                throw new \InvalidArgumentException('Значение не может быть отрицательным.');
            }
            $this->water = $value_water;
        }
    }
}

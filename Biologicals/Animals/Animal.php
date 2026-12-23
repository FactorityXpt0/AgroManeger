<?php

namespace Animals;

use Entity;

// Объявляем класс Animal,наследует возможности класса Entity
class Animal extends Entity
{
    // Вес животного. Читать свойство можно всем, но менять — только внутри этого класса
    public private(set) float $weight {
        // Хук (перехватчик) срабатывает каждый раз, когда мы пытаемся задать вес
        set(float $value_weight) {
            // Проверяем, чтобы вес не был отрицательным
            if ($value_weight < 0.0) {
                // Если меньше нуля — останавливаем программу и выдаем ошибку
                throw new \InvalidArgumentException('Значение должно быть отлично от нуля.');
            }
            // Если проверка прошла успешно, сохраняем новое значение
            $this->weight = $value_weight;
        }
    }

    // Возраст животного. Закрыт для изменения снаружи
    public private(set) float $age {
        set(float $value_age) {
            // Проверяем, чтобы возраст не был меньше нуля
            if ($value_age < 0.0) {
                throw new \InvalidArgumentException('Значение должно быть больше нуля.');
            }
            $this->age = $value_age;
        }
    }

    // Рост животного 
    public private(set) float $rise {
        set(float $value_rise) {
            // Проверяем, чтобы рост был строго больше 0.5 метра
            if ($value_rise <= 0.5) {
                throw new \InvalidArgumentException('Значение должно быть больше или равен 0.5 метра.');
            }
            $this->rise = $value_rise;
        }
    }

    // Конструктор: запускается автоматически при создании нового животного
    public function __counstruct(float $weight, float $age, float $rise)
    {
        // Присваиваем переданные значения свойствам объекта 
        $this->$weight = $weight;
        $this->$age = $age;
        $this->$rise = $rise;
    }

    // Метод, который собирает информацию о животном в одну красивую строку
    public function describe(): string
    {
        // sprintf подставляет значения вместо специальных символов (%s, %.1f, %d)
        return sprintf(
            '%s "%s":%. 1f kg, %d y.o', // Шаблон строки
            static::class, // Имя текущего класса 
            $this->weight, // Подставится на место второго %s
            $this->rise,   // Подставится на место %.1f
            $this->age     // Подставится на место %d 
        );
    }
}

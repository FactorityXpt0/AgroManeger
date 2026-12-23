<?php

// Базовый абстрактный класс для всех сущностей
abstract class Entity
{
    // Уникальный идентификатор с очисткой пробелов и проверкой на пустоту
    public string $id {
        set(string $value_id) {
            $trimmed = trim($value_id);
            if ($trimmed === '') {
                throw new \InvalidArgumentException("ID не может быть пустым");
            }
            $this->id = $trimmed;
        }
    }

    // Имя сущности с очисткой пробелов и проверкой на пустоту
    public string $name {
        set(string $value_name) {
            $trimmed = trim($value_name);
            if ($trimmed === '') {
                throw new \InvalidArgumentException("Поле Name не может быть пустым");
            }
            $this->name = $trimmed;
        }
    }

    // Конструктор задаёт ID и имя через сеттеры выше
    public function __construct(string $id, string $name)
    {
        $this->id = $id;
        $this->name = $name;
    }
}

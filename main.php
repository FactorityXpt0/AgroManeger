<?php
spl_autoload_register(function ($class) {
    $className = str_replace('\\', DIRECTORY_SEPARATOR, $class);
    echo "\nClass: {$className}\n";
    $file = __DIR__ . DIRECTORY_SEPARATOR . $className . '.php';
    echo "\nFile {$file}\n";
    if (is_file($file)) {
        require_once $file;
    }
}, true, false);


use Biologicals\Animals\Sheep;
use Biologicals\Animals\Dog;
//создание животных
$Kirusha = new Dog ("1", "Кирюша", 80.025);
$Meme = new Sheep ("1", "Мэмэ", 70.890);

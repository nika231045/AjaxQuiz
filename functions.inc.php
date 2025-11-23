<?php
// das tut basically alle klassen aufrufen im ordner classes
spl_autoload_register(function ($class) {
    require_once ('classes/' . $class . '.class.php');
});
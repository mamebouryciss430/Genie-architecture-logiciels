<?php
use src\BaseBurger;
use src\CheeseDecorator;
use src\MayoDecorator;
use src\SteakDecorator;

require 'vendor/autoload.php';


$baseBurger = new BaseBurger();

$baseBurger = new CheeseDecorator($baseBurger);
$baseBurger = new CheeseDecorator($baseBurger);
$baseBurger = new SteakDecorator($baseBurger);
$baseBurger = new MayoDecorator($baseBurger);


$baseBurger->prepare();

$baseBurger->cook();

$baseBurger->box();

echo "Total price: " . $baseBurger->getPrice() . PHP_EOL;


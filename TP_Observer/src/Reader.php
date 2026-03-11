<?php

namespace src;
// ConcreteObserver
class Reader implements Observer {
    private $name;

    public function __construct($name) {
        $this->name = $name;
    }

    public function update($articleTitle) {
        echo "{$this->name} a été notifié d'un nouvel article: {$articleTitle}\n";
    }
}

?>
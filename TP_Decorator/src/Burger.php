<?php 

namespace src;

interface Burger {
    public function prepare();
    public function cook();
    public function box();
    public function getPrice();
}
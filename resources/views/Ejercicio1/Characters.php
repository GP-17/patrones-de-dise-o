<?php
// Characters.php - defines character interface and classes
// Didactic version: prints info using echo

interface Character {
    public function attack();
    public function speed();
}

class Skeleton implements Character {
    public function attack() {
        return 5; // attack power
    }
    public function speed() {
        return 8; // speed value
    }
}

class Zombie implements Character {
    public function attack() {
        return 10;
    }
    public function speed() {
        return 3;
    }
}

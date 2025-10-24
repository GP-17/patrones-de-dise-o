<?php
// Armas.php - decorator for weapons with echoes
require_once 'Personaje.php';

abstract class WeaponDecorator implements GameCharacter {
    protected $character;
    public function __construct(GameCharacter $character) {
        $this->character = $character;
        echo "[Ejercicio3] WeaponDecorator attached to " . $this->character->getDescription() . "\n";
    }
    public function getDescription(): string {
        return $this->character->getDescription();
    }
    public function getAttackPower(): int {
        return $this->character->getAttackPower();
    }
}

class Sword extends WeaponDecorator {
    public function getDescription(): string {
        return parent::getDescription() . ' + Sword';
    }
    public function getAttackPower(): int {
        return parent::getAttackPower() + 5;
    }
}

class Bow extends WeaponDecorator {
    public function getDescription(): string {
        return parent::getDescription() . ' + Bow';
    }
    public function getAttackPower(): int {
        return parent::getAttackPower() + 3;
    }
}

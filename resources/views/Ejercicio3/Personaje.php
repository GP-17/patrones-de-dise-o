<?php
// Personaje.php - base characters with echoes for demo
interface GameCharacter {
    public function getDescription(): string;
    public function getAttackPower(): int;
}

class Warrior implements GameCharacter {
    public function getDescription(): string {
        return 'Warrior';
    }
    public function getAttackPower(): int {
        return 10;
    }
}

class Archer implements GameCharacter {
    public function getDescription(): string {
        return 'Archer';
    }
    public function getAttackPower(): int {
        return 7;
    }
}

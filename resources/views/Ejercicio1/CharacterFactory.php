<?php
// CharacterFactory.php - simple factory to create characters based on level
require_once 'Characters.php';

class CharacterFactory {
    public static function createFromLevel(string $level): Character {
        $lvl = strtolower($level);
        if ($lvl === 'easy') {
            echo "[Ejercicio1] Level easy: creating Skeleton\n";
            return new Skeleton();
        }
        echo "[Ejercicio1] Level hard: creating Zombie\n";
        return new Zombie();
    }
}

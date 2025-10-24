<?php
require_once 'Personaje.php';
require_once 'Armas.php';

$war = new Warrior();
$swordWar = new Sword($war);
echo "Type: " . $swordWar->getDescription() . "\n";
echo "Attack power: " . $swordWar->getAttackPower() . "\n\n";

$arch = new Archer();
$bowArch = new Bow($arch);
echo "Type: " . $bowArch->getDescription() . "\n";
echo "Attack power: " . $bowArch->getAttackPower() . "\n";

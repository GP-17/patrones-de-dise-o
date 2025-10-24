<?php
require_once 'CharacterFactory.php';

// Demo: create two characters and show their stats
$char1 = CharacterFactory::createFromLevel('easy');
echo "Type: " . get_class($char1) . "\n";
echo "Attack: " . $char1->attack() . "\n";
echo "Speed: " . $char1->speed() . "\n\n";

$char2 = CharacterFactory::createFromLevel('hard');
echo "Type: " . get_class($char2) . "\n";
echo "Attack: " . $char2->attack() . "\n";
echo "Speed: " . $char2->speed() . "\n";

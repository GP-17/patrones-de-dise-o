<?php
require_once 'Estrategias.php';

$console = new MessagePrinter(new ConsoleOutput());
$console->print('Hello Console');

$json = new MessagePrinter(new JsonOutput());
$json->print('Hello JSON');

$txt = new MessagePrinter(new TxtOutput('output_message.txt'));
$txt->print('Hello TXT');

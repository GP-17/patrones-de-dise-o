<?php
require_once 'Adapter.php';

$old = new OldDocument('Hello from a Win7 Word file', 'win7');
$adapter = new OldToModernAdapter($old);
$sys = new Windows10System();
$content = $sys->openDocument($adapter);
echo "Content received: " . $content . "\n";

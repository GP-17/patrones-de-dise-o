<?php
// Estrategias.php - strategy implementations for output with echoes

interface OutputStrategy {
    public function output(string $message);
}

class ConsoleOutput implements OutputStrategy {
    public function output(string $message) {
        echo "[Ejercicio4 - Console] " . $message . "\n";
        return $message;
    }
}

class JsonOutput implements OutputStrategy {
    public function output(string $message) {
        $json = json_encode(['message' => $message]);
        echo "[Ejercicio4 - JSON] " . $json . "\n";
        return $json;
    }
}

class TxtOutput implements OutputStrategy {
    private $path;
    public function __construct(string $path = 'message.txt') {
        $this->path = $path;
    }
    public function output(string $message) {
        file_put_contents($this->path, $message);
        echo "[Ejercicio4 - TXT] Written to " . $this->path . "\n";
        return $this->path;
    }
}

class MessagePrinter {
    private $strategy;
    public function __construct(OutputStrategy $strategy) {
        $this->strategy = $strategy;
    }
    public function print(string $message) {
        return $this->strategy->output($message);
    }
}

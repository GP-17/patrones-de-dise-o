<?php
// OldDocument - old format provider
class OldDocument {
    private $content;
    private $version;
    public function __construct(string $content, string $version = 'win7') {
        $this->content = $content;
        $this->version = $version;
        echo "[Ejercicio2] OldDocument created (" . $this->version . ")\n";
    }
    public function getLegacyData() {
        return ['content' => $this->content, 'version' => $this->version];
    }
}

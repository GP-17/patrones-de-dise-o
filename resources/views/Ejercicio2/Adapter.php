<?php
// Adapter.php - adapts OldDocument to ModernDocumentInterface
require_once 'SistemaAntiguo.php';

interface ModernDocumentInterface {
    public function getContent(): string;
    public function getVersion(): string;
}

class OldToModernAdapter implements ModernDocumentInterface {
    private $oldDoc;
    public function __construct(OldDocument $doc) {
        $this->oldDoc = $doc;
        echo "[Ejercicio2] Adapter created to adapt legacy document\n";
    }
    public function getContent(): string {
        $data = $this->oldDoc->getLegacyData();
        return $data['content'];
    }
    public function getVersion(): string {
        $data = $this->oldDoc->getLegacyData();
        return $data['version'];
    }
}

class Windows10System {
    public function openDocument(ModernDocumentInterface $doc) {
        echo "[Ejercicio2] Windows10System opening document (reported version: " . $doc->getVersion() . ")\n";
        return $doc->getContent();
    }
}

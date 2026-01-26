<?php
require_once 'model/bd.php';

class Updater extends BD {
    public function addColumn() {
        $sql = "ALTER TABLE clientes ADD COLUMN formapago INT(11) DEFAULT 1";
        $this->_ejecutar($sql);
        if ($this->Error()) {
            echo "Error: " . $this->GetError();
        } else {
            echo "Columna formapago añadida correctamente.";
        }
    }
}

$updater = new Updater();
$updater->addColumn();
?>

<?php
require_once("model.base.php");

class Barberia extends Model {
    public function __construct($db) {
        parent::__construct($db);
        $this->setView ("vw_barberias");//para vistas
        $this->setTable("barberias");

        // campos de la tabla
        $this->setKey  ("id_barberia");
        $this->addField("nombre");
        $this->addField("direccion");
        $this->addField("telefono");
        $this->addField("ciudad");
        $this->addField("servicio_id");
        $this->addField("estado");

    }

}

$barberia = new Barberia($db);
$barberia->newRecord();
?>
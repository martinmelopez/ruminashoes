<?php
// Ubicación: src/Models/Category.php

class Category {
    // Propiedades privadas (solo la propia clase puede modificarlas directamente)
    private $id;
    private $nombre;

    // El constructor se ejecuta cuando creamos una nueva "Categoria"
    public function __construct($id = null, $nombre = "") {
        $this->id = $id;
        $this->nombre = $nombre;
    }

    // --- GETTERS ---
    public function getId() {
        return $this->id;
    }

    public function getNombre() {
        return $this->nombre;
    }

    // --- SETTERS ---
    public function setId($id) {
        $this->id = $id;
    }

    public function setNombre($nombre) {
        $this->nombre = $nombre;
    }
}
?>
<?php
// Ubicación: src/Models/Product.php

class Product {
    // Propiedades del producto
    private $id;
    private $nombre;
    private $descripcion;
    private $precio;
    private $imagen;
    private $categoria_id; 

    // Constructor
    public function __construct($id = null, $nombre = "", $descripcion = "", $precio = 0.0, $imagen = "", $categoria_id = null) {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->descripcion = $descripcion;
        $this->precio = $precio;
        $this->imagen = $imagen;
        $this->categoria_id = $categoria_id; 
    }

    // --- GETTERS ---
    public function getId() {
        return $this->id;
    }

    public function getNombre() {
        return $this->nombre;
    }

    public function getDescripcion() {
        return $this->descripcion;
    }

    public function getPrecio() {
        return $this->precio;
    }

    public function getImagen() {
        return $this->imagen;
    }

    public function getCategoriaId() { 
        return $this->categoria_id;
    }

    // --- SETTERS ---
    public function setId($id) {
        $this->id = $id;
    }

    public function setNombre($nombre) {
        $this->nombre = $nombre;
    }

    public function setDescripcion($descripcion) {
        $this->descripcion = $descripcion;
    }

    public function setPrecio($precio) {
        $this->precio = $precio;
    }

    public function setImagen($imagen) {
        $this->imagen = $imagen;
    }

    public function setCategoriaId($categoria_id) { 
        $this->categoria_id = $categoria_id;
    }
}
?>
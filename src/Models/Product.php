<?php

class Product
{
    public $id;
    public $nombre;
    public $descripcion;
    public $precio;
    public $categoria_id;

    public function __construct($id = null, $nombre = null, $descripcion = null, $precio = null, $categoria_id = null)
    {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->descripcion = $descripcion;
        $this->precio = $precio;
        $this->categoria_id = $categoria_id;
    }
}

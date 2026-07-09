<?php
// src/Data/CategoryRepository.php

require_once __DIR__ . '/../Models/Category.php';

class CategoryRepository {
    private $db;

    // Recibimos la conexión a la base de datos por el constructor
    public function __construct(PDO $dbConnection) {
        $this->db = $dbConnection;
    }

    /**
     * Obtiene todas las categorías (Dama/Hombre)
     */
    public function obtenerTodas(): array {
        $query = "SELECT id, nombre FROM categorias";
        $stmt = $this->db->prepare($query);
        $stmt->execute();

        $categorias = [];
        // PDO::FETCH_ASSOC devuelve la fila como un arreglo indexado por el nombre de la columna
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $categoria = new Category();
            $categoria->setId($row['id']);
            $categoria->setNombre($row['nombre']);
            
            $categorias[] = $categoria;
        }
        return $categorias;
    }

    /**
     * Obtiene una categoría específica por su ID
     */
    public function obtenerPorId(int $id): ?Category {
        $query = "SELECT id, nombre FROM categorias WHERE id = :id";
        $stmt = $this->db->prepare($query);
        // BindParam protege contra Inyección SQL
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $categoria = new Category();
            $categoria->setId($row['id']);
            $categoria->setNombre($row['nombre']);
            return $categoria;
        }
        return null; // Retorna null si no encuentra la categoría
    }
}
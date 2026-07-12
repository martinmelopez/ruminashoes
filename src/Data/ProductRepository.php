<?php
// src/Data/ProductRepository.php

require_once __DIR__ . '/../Models/Product.php';

class ProductRepository
{
    private $db;

    public function __construct(PDO $dbConnection)
    {
        $this->db = $dbConnection;
    }

    /**
     * Obtiene todos los productos para la visualización del catálogo.
     */
    public function obtenerTodos(): array
    {
        $query = "SELECT id, nombre, descripcion, precio, imagen, categoria_id FROM producto";
        $stmt = $this->db->prepare($query);
        $stmt->execute();

        $productos = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $productos[] = $this->mapearObjeto($row);
        }
        return $productos;
    }

    /**
     * Método para el buscador de productos por coincidencia de nombre.
     */
    public function buscarPorNombre(string $termino): array
    {
        $query = "SELECT id, nombre, descripcion, precio, imagen, categoria_id FROM producto WHERE nombre LIKE :termino";
        $stmt = $this->db->prepare($query);

        // Añadimos los comodines % para buscar similitudes antes y después de la palabra
        $terminoBusqueda = "%" . $termino . "%";
        $stmt->bindParam(':termino', $terminoBusqueda, PDO::PARAM_STR);
        $stmt->execute();

        $productos = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $productos[] = $this->mapearObjeto($row);
        }
        return $productos;
    }

    /**
     * Busca productos por nombre y categoría en una sola consulta.
     */
    public function buscarPorNombreYCategoria(string $termino, int $idCategoria): array
    {
        $query = "SELECT id, nombre, descripcion, precio, imagen, categoria_id
                  FROM producto
                  WHERE nombre LIKE :termino AND categoria_id = :categoria_id";
        $stmt = $this->db->prepare($query);

        $terminoBusqueda = "%" . $termino . "%";
        $stmt->bindParam(':termino', $terminoBusqueda, PDO::PARAM_STR);
        $stmt->bindParam(':categoria_id', $idCategoria, PDO::PARAM_INT);
        $stmt->execute();

        $productos = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $productos[] = $this->mapearObjeto($row);
        }
        return $productos;
    }

    /**
     * Obtiene un producto individual (Ideal para agregarlo al carrito o ver detalles).
     */
    public function obtenerPorId(int $id): ?Product
    {
        $query = "SELECT id, nombre, descripcion, precio, imagen, categoria_id FROM producto WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            return $this->mapearObjeto($row);
        }
        return null;
    }

    /**
     * Obtiene productos filtrados por una categoría (Ej: Solo Dama o Solo Hombre).
     */
    public function obtenerPorCategoria(int $idCategoria): array
    {
        $query = "SELECT id, nombre, descripcion, precio, imagen, categoria_id FROM producto WHERE categoria_id = :categoria_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':categoria_id', $idCategoria, PDO::PARAM_INT);
        $stmt->execute();

        $productos = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $productos[] = $this->mapearObjeto($row);
        }
        return $productos;
    }

    /**
     * Función auxiliar privada para evitar repetir el código de asignación.
     */
    private function mapearObjeto(array $row): Product
    {
        $producto = new Product();
        $producto->setId($row['id']);
        $producto->setNombre($row['nombre']);

        // Usamos el operador ?? por si tu base de datos no tiene descripciones o imágenes cargadas aún
        $producto->setDescripcion($row['descripcion'] ?? '');
        $producto->setPrecio($row['precio']);
        $producto->setImagen($row['imagen'] ?? '');
        $producto->setCategoriaId($row['categoria_id']);

        return $producto;
    }
}

<?php
// Ubicación: src/Business/ProductService.php

require_once __DIR__ . '/../Data/ProductRepository.php';

class ProductService
{
    private $productRepository;

    // Inyectamos el repositorio en el constructor
    public function __construct(ProductRepository $productRepository)
    {
        $this->productRepository = $productRepository;
    }

    /**
     * Devuelve todos los productos para el catálogo.
     */
    public function obtenerCatalogo(): array
    {
        // Aquí no hay mucha regla de negocio, simplemente pedimos los datos
        return $this->productRepository->obtenerTodos();
    }

    /**
     * Lógica para el buscador de productos.
     */
    public function buscarProductos(string $termino): array
    {
        // Regla de Negocio 1: Limpiamos los espacios en blanco accidentales
        $terminoLimpio = trim($termino);

        // Regla de Negocio 2: Si el término está vacío, devolvemos todo el catálogo
        if (empty($terminoLimpio)) {
            return $this->obtenerCatalogo();
        }

        // Regla de Negocio 3: Exigir al menos 2 letras para buscar
        if (strlen($terminoLimpio) < 2) {
            throw new Exception("El término de búsqueda debe tener al menos 2 caracteres.");
        }

        return $this->productRepository->buscarPorNombre($terminoLimpio);
    }

    /**
     * Obtiene un producto individual validando el ID.
     */
    public function obtenerProductoPorId($id): ?Product
    {
        // Regla de Negocio: El ID debe ser un número positivo
        if (!is_numeric($id) || $id <= 0) {
            throw new Exception("El ID del producto no es válido.");
        }

        return $this->productRepository->obtenerPorId((int)$id);
    }

    /**
     * Obtiene productos por categoría.
     */
    public function obtenerProductosPorCategoria($idCategoria): array
    {
        if (!is_numeric($idCategoria) || $idCategoria <= 0) {
            throw new Exception("Categoría no válida.");
        }

        return $this->productRepository->obtenerPorCategoria((int)$idCategoria);
    }

    /**
     * Busca productos por término y categoría.
     */
    public function buscarProductosPorCategoria(string $termino, $idCategoria): array
    {
        if (!is_numeric($idCategoria) || $idCategoria <= 0) {
            throw new Exception("Categoría no válida.");
        }

        $terminoLimpio = trim($termino);
        if (empty($terminoLimpio)) {
            return $this->obtenerProductosPorCategoria((int)$idCategoria);
        }

        if (strlen($terminoLimpio) < 2) {
            throw new Exception("El término de búsqueda debe tener al menos 2 caracteres.");
        }

        return $this->productRepository->buscarPorNombreYCategoria($terminoLimpio, (int)$idCategoria);
    }
}

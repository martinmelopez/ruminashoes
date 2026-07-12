<?php
// Ubicación: src/Presentation/ProductController.php

require_once __DIR__ . '/../Business/ProductService.php';

class ProductController
{
    private $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    /**
     * Obtiene todos los productos para armar la página principal del catálogo.
     */
    public function listarCatalogo(): array
    {
        try {
            return $this->productService->obtenerCatalogo();
        } catch (Exception $e) {
            // En un entorno simple, si falla, devolvemos un arreglo vacío
            echo "Error al obtener el catálogo: " . $e->getMessage();
            return [];
        }
    }

    /**
     * Procesa la solicitud de búsqueda del usuario.
     */
    public function buscar(string $termino): array
    {
        try {
            return $this->productService->buscarProductos($termino);
        } catch (Exception $e) {
            // Podrías guardar el mensaje $e->getMessage() en una variable para mostrar en el HTML
            return [];
        }
    }

    /**
     * Obtiene productos por categoría.
     */
    public function listarPorCategoria(int $idCategoria): array
    {
        try {
            return $this->productService->obtenerProductosPorCategoria($idCategoria);
        } catch (Exception $e) {
            return [];
        }
    }

    /**
     * Busca productos filtrando por categoría.
     */
    public function buscarPorCategoria(string $termino, int $idCategoria): array
    {
        try {
            return $this->productService->buscarProductosPorCategoria($termino, $idCategoria);
        } catch (Exception $e) {
            return [];
        }
    }
}

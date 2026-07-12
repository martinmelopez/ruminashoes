<?php
// Ubicación: src/Business/CartService.php

require_once __DIR__ . '/../Data/ProductRepository.php';
require_once __DIR__ . '/../Data/CartRepository.php';

class CartService
{
    private $cartRepository;
    private $productRepository;

    public function __construct(CartRepository $cartRepository, ProductRepository $productRepository)
    {
        $this->cartRepository = $cartRepository;
        $this->productRepository = $productRepository;
    }

    public function agregarAlCarrito(string $tokenSesion, int $idProducto, int $cantidad)
    {
        if (empty($tokenSesion)) {
            throw new Exception("Error: No se pudo identificar la sesión del visitante.");
        }

        if ($cantidad <= 0) {
            throw new Exception("La cantidad debe ser mayor a cero.");
        }

        $producto = $this->productRepository->obtenerPorId($idProducto);

        if ($producto === null) {
            throw new Exception("El producto que intentas agregar no existe.");
        }

        return $this->cartRepository->agregarItem($tokenSesion, $idProducto, $cantidad, $producto->getPrecio());
    }
    /**
     * Elimina un item específico del carrito.
     */
    public function eliminarItem(int $idCarrito): bool
    {
        // Regla de Negocio: Validar que el ID ingresado sea un número positivo
        if ($idCarrito <= 0) {
            throw new Exception("El identificador del ítem no es válido.");
        }

        // Si pasa la validación, le damos la orden al repositorio de que lo borre en MySQL
        return $this->cartRepository->eliminarItem($idCarrito);
    }
    public function verCarrito(string $tokenSesion)
    {
        if (empty($tokenSesion)) {
            throw new Exception("Error: No se pudo identificar la sesión del visitante.");
        }
        return $this->cartRepository->obtenerItemsDelUsuario($tokenSesion);
    }
}

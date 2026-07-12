<?php
// Ubicación: src/Presentation/CartController.php

require_once __DIR__ . '/../Business/CartService.php';

class CartController
{
    private $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    /**
     * Genera o recupera el ID de sesión del visitante anónimo.
     */
    private function getTokenSesion(): string
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return session_id();
    }

    /**
     * Acción invocada cuando el usuario presiona "Añadir al carrito" en el HTML.
     */
    public function agregar()
    {
        // Verificamos que los datos vengan de un formulario por método POST
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_producto'])) {
            $idProducto = (int)$_POST['id_producto'];
            $cantidad = isset($_POST['cantidad']) ? (int)$_POST['cantidad'] : 1;
            $token = $this->getTokenSesion();

            try {
                $this->cartService->agregarAlCarrito($token, $idProducto, $cantidad);
                // Redirigimos a la vista del carrito para que el usuario vea su producto
                header("Location: carrito.php");
                exit;
            } catch (Exception $e) {
                // En un caso real, mostrarías este error en la pantalla
                echo "Error al agregar al carrito: " . $e->getMessage();
            }
        }
    }

    /**
     * Acción invocada cuando el usuario presiona "Eliminar" en la vista del carrito.
     */
    public function eliminar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_carrito'])) {
            $idCarrito = (int)$_POST['id_carrito'];

            try {
                $this->cartService->eliminarItem($idCarrito);
                header("Location: carrito.php");
                exit;
            } catch (Exception $e) {
                echo "Error al eliminar: " . $e->getMessage();
            }
        }
    }

    /**
     * Obtiene la lista de ítems para mostrarlos en carrito.php
     */
    public function ver(): array
    {
        $token = $this->getTokenSesion();
        try {
            return $this->cartService->verCarrito($token);
        } catch (Exception $e) {
            return [];
        }
    }
}

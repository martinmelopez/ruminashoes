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
     * Determina una URL de retorno segura dentro del sitio.
     */
    private function getRedirectPostAgregar(): string
    {
        if (!isset($_POST['redirigir_a'])) {
            return 'carrito.php';
        }

        $redirect = trim((string)$_POST['redirigir_a']);
        if ($redirect === '') {
            return 'carrito.php';
        }

        if (preg_match('/^[a-zA-Z0-9._-]+\.php(\?[a-zA-Z0-9=&_%\-]*)?$/', $redirect) === 1) {
            return $redirect;
        }

        return 'carrito.php';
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
                header("Location: " . $this->getRedirectPostAgregar());
                exit;
            } catch (Exception $e) {
                echo "<div style='color: red; padding: 20px; background: #ffe0e0; border: 1px solid red; border-radius: 5px;'>";
                echo "<strong>Error al agregar al carrito:</strong> " . htmlspecialchars($e->getMessage());
                echo "</div>";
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
                echo "<div style='color: red; padding: 20px; background: #ffe0e0; border: 1px solid red; border-radius: 5px;'>";
                echo "<strong>Error al eliminar:</strong> " . htmlspecialchars($e->getMessage());
                echo "</div>";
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

<!-- Ubicación: public/carrito.php -->
<?php
session_start();
require_once __DIR__ . '/../src/Data/CartRepository.php';
require_once __DIR__ . '/../src/Data/ProductRepository.php';
require_once __DIR__ . '/../src/Business/CartService.php';
require_once __DIR__ . '/../src/Presentation/CartController.php';
require_once __DIR__ . '/../src/Data/Database.php'; // Tu archivo de conexión
$conexion = new Database();
$cartRepo = new CartRepository($conexion->getConnection());
$prodRepo = new ProductRepository($conexion->getConnection());
$service = new CartService($cartRepo, $prodRepo);
$controller = new CartController($service);

// Ejecutamos las acciones por si el usuario envió un formulario POST
$controller->agregar();
$controller->eliminar();

// Obtenemos los items para mostrarlos
$itemsCarrito = $controller->ver();
$total = 0;
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Carrito - RUMI SHOES</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <header>
        <h1>RUMI SHOES</h1>
        <nav>
            <a href="index.php">Inicio</a>
            <a href="productos.php">Productos</a>
            <a href="carrito.php">Carrito</a>
            <a href="contacto.php">Contacto</a>
        </nav>
    </header>

    <div class="container">
        <h2>Tu Carrito de Compras</h2>

        <?php if (empty($itemsCarrito)): ?>
            <p>Tu carrito está vacío. ¡Ve a la sección de <a href="productos.php">Productos</a> para empezar a comprar!</p>
        <?php else: ?>
            <table style="width: 100%; text-align: left; border-collapse: collapse;">
                <tr>
                    <th style="border-bottom: 1px solid #ddd; padding: 8px;">ID Producto</th>
                    <th style="border-bottom: 1px solid #ddd; padding: 8px;">Cantidad</th>
                    <th style="border-bottom: 1px solid #ddd; padding: 8px;">Precio Unitario</th>
                    <th style="border-bottom: 1px solid #ddd; padding: 8px;">Acción</th>
                </tr>
                <?php foreach ($itemsCarrito as $item): ?>
                    <?php
                    // Suponiendo que el item devuelto tiene estos campos (depende de tu CartRepository)
                    $subtotal = $item['cantidad'] * $item['precio_unitario'];
                    $total += $subtotal;
                    ?>
                    <tr>
                        <td style="padding: 8px;"><?php echo htmlspecialchars($item['id_producto']); ?></td>
                        <td style="padding: 8px;"><?php echo htmlspecialchars($item['cantidad']); ?></td>
                        <td style="padding: 8px;">$<?php echo number_format($item['precio_unitario'], 2); ?></td>
                        <td style="padding: 8px;">
                            <form method="POST" action="carrito.php">
                                <input type="hidden" name="id_carrito" value="<?php echo $item['id_carrito']; ?>">
                                <button type="submit" class="btn btn-danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
            <h3 style="text-align: right; margin-top: 20px;">Total a pagar: $<?php echo number_format($total, 2); ?></h3>
        <?php endif; ?>
    </div>
</body>

</html>
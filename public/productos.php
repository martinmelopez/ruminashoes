<!-- Ubicación: public/productos.php -->
<?php
session_start();
// 1. Requerimos las dependencias (ajusta las rutas según cómo nombraste tus repositorios)
require_once __DIR__ . '/../src/Data/ProductRepository.php';
require_once __DIR__ . '/../src/Data/CategoryRepository.php';
require_once __DIR__ . '/../src/Business/ProductService.php';
require_once __DIR__ . '/../src/Presentation/ProductController.php';
require_once __DIR__ . '/../src/Models/Product.php';
require_once __DIR__ . '/../src/Data/Database.php'; // Tu archivo de conexión
// 2. Instanciamos la arquitectura


// Creamos la conexión a MySQL
$conexion = new Database();

// Le pasamos la conexión al Repositorio
$repository = new ProductRepository($conexion->getConnection());
$categoryRepository = new CategoryRepository($conexion->getConnection());

$service = new ProductService($repository);
$controller = new ProductController($service);
$categorias = $categoryRepository->obtenerTodas();

// 3. Lógica del Buscador
$terminoBusqueda = trim($_GET['buscar'] ?? '');
$categoriaSeleccionada = $_GET['categoria'] ?? '';
$idCategoriaSeleccionada = null;

if (is_numeric($categoriaSeleccionada) && (int)$categoriaSeleccionada > 0) {
    $idCategoriaSeleccionada = (int)$categoriaSeleccionada;
}

if ($idCategoriaSeleccionada !== null && $terminoBusqueda !== '') {
    $listaProductos = $controller->buscarPorCategoria($terminoBusqueda, $idCategoriaSeleccionada);
} elseif ($idCategoriaSeleccionada !== null) {
    $listaProductos = $controller->listarPorCategoria($idCategoriaSeleccionada);
} elseif ($terminoBusqueda !== '') {
    $listaProductos = $controller->buscar($terminoBusqueda);
} else {
    $listaProductos = $controller->listarCatalogo();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Catálogo - RUMI SHOES</title>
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
        <h2>Nuestro Catálogo</h2>

        <!-- Formulario del Buscador -->
        <form method="GET" action="productos.php" style="margin-bottom: 20px;">
            <input type="text" name="buscar" placeholder="Buscar calzado..." value="<?php echo htmlspecialchars($terminoBusqueda); ?>">
            <select name="categoria">
                <option value="">Todas las categorías</option>
                <?php foreach ($categorias as $categoria): ?>
                    <option value="<?php echo $categoria->getId(); ?>" <?php echo $idCategoriaSeleccionada === (int)$categoria->getId() ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($categoria->getNombre()); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn">Buscar</button>
        </form>

        <div class="grid-productos">
            <?php if (empty($listaProductos)): ?>
                <p>No se encontraron productos.</p>
            <?php else: ?>
                <?php foreach ($listaProductos as $producto): ?>
                    <div class="tarjeta-producto">
                        <!-- Extraemos los datos usando los getters de src/Models/Product.php -->
                        <img src="../img/<?php echo htmlspecialchars($producto->getImagen()); ?>" alt="Calzado">
                        <h3><?php echo htmlspecialchars($producto->getNombre()); ?></h3>
                        <p>Precio: $<?php echo number_format($producto->getPrecio(), 2); ?></p>

                        <!-- Formulario para agregar al carrito -->
                        <form method="POST" action="carrito.php">
                            <input type="hidden" name="id_producto" value="<?php echo $producto->getId(); ?>">
                            <input type="number" name="cantidad" value="1" min="1" style="width: 50px;">
                            <?php
                            $parametros = [];
                            if ($terminoBusqueda !== '') {
                                $parametros['buscar'] = $terminoBusqueda;
                            }
                            if ($idCategoriaSeleccionada !== null) {
                                $parametros['categoria'] = (string)$idCategoriaSeleccionada;
                            }
                            $urlRedireccion = 'productos.php' . (!empty($parametros) ? '?' . http_build_query($parametros) : '');
                            ?>
                            <input type="hidden" name="redirigir_a" value="<?php echo htmlspecialchars($urlRedireccion); ?>">
                            <button type="submit" class="btn">Añadir al Carrito</button>
                        </form>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>
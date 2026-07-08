<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RUMI SHOES - Productos</title>
    <link rel="stylesheet" href="css/style.css">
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

    <main>
        <section>
            <h2>Catálogo</h2>
            <form action="productos.php" method="get">
                <input type="text" name="busqueda" placeholder="Buscar producto">
                <button type="submit">Buscar</button>
            </form>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 RUMI SHOES</p>
    </footer>
</body>
</html>

<!-- Ubicación: public/contacto.php -->
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Contacto - RUMI SHOES</title>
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
        <h2>Contáctanos</h2>
        <p>¿Tienes alguna duda sobre nuestros calzados? Escríbenos.</p>
        <form action="#" method="POST" style="display: flex; flex-direction: column; max-width: 400px; gap: 15px;">
            <label>Nombre:</label>
            <input type="text" name="nombre" required style="padding: 8px;">

            <label>Mensaje:</label>
            <textarea name="mensaje" rows="5" required style="padding: 8px;"></textarea>

            <button type="submit" class="btn">Enviar Mensaje</button>
        </form>
    </div>
</body>

</html>
<?php
// Archivo: test_conexion.php

// 1. Requerimos el archivo de la clase Database
require_once __DIR__ . '/src/Data/Database.php';

echo "<h2>Test de Conexión y Lectura de Tablas</h2>";

// 2. Instanciamos la clase y obtenemos la conexión
$db = new Database();
$conexion = $db->getConnection();

if ($conexion) {
    echo "<p style='color: green; font-weight: bold;'>✅ Conexión exitosa a MySQL.</p><hr>";

    try {
        // ==========================================
        // PRUEBA 1: TABLA CATEGORIAS
        // ==========================================
        echo "<h3>Tabla: Categorías</h3>";
        
        // Hacemos la consulta SQL (Asegúrate de que tu tabla se llame 'categorias')
        $stmtCat = $conexion->query("SELECT * FROM categoria");
        $categorias = $stmtCat->fetchAll(); // Obtenemos todos los registros

        if (count($categorias) > 0) {
            echo "<table border='1' cellpadding='8' style='border-collapse: collapse; text-align: left;'>";
            
            // Imprimir los nombres de las columnas dinámicamente
            echo "<tr style='background-color: #f2f2f2;'>";
            foreach (array_keys($categorias[0]) as $columna) {
                echo "<th>" . htmlspecialchars(strtoupper($columna)) . "</th>";
            }
            echo "</tr>";

            // Imprimir los datos de cada categoría
            foreach ($categorias as $fila) {
                echo "<tr>";
                foreach ($fila as $valor) {
                    echo "<td>" . htmlspecialchars($valor ?? 'N/A') . "</td>";
                }
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p>La tabla 'categorias' existe, pero está vacía.</p>";
        }

        // ==========================================
        // PRUEBA 2: TABLA PRODUCTOS
        // ==========================================
        echo "<h3>Tabla: Productos</h3>";
        
        // Hacemos la consulta SQL (Asegúrate de que tu tabla se llame 'productos')
        $stmtProd = $conexion->query("SELECT * FROM producto");
        $productos = $stmtProd->fetchAll();

        if (count($productos) > 0) {
            echo "<table border='1' cellpadding='8' style='border-collapse: collapse; text-align: left;'>";
            
            // Imprimir los nombres de las columnas dinámicamente
            echo "<tr style='background-color: #f2f2f2;'>";
            foreach (array_keys($productos[0]) as $columna) {
                echo "<th>" . htmlspecialchars(strtoupper($columna)) . "</th>";
            }
            echo "</tr>";

            // Imprimir los datos de cada producto
            foreach ($productos as $fila) {
                echo "<tr>";
                foreach ($fila as $valor) {
                    echo "<td>" . htmlspecialchars($valor ?? 'N/A') . "</td>";
                }
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p>La tabla 'productos' existe, pero está vacía.</p>";
        }

    } catch (PDOException $e) {
        // Si hay un error (por ejemplo, la tabla se llama diferente), lo capturamos aquí
        echo "<p style='color: red;'>❌ Error al consultar las tablas: " . $e->getMessage() . "</p>";
        echo "<p><em>Nota: Verifica que el nombre de las tablas en tu base de datos sea exactamente 'categorias' y 'productos'. Si las nombraste en singular (ej. 'categoria'), deberás ajustar la consulta SQL en este archivo.</em></p>";
    }

} else {
    echo "<p style='color: red; font-weight: bold;'>❌ Falló la conexión a la base de datos.</p>";
}
?>
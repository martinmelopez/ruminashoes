<?php
// Ubicación: src/Data/CartRepository.php

class CartRepository
{
    private $db;

    public function __construct(PDO $dbConnection)
    {
        $this->db = $dbConnection;
    }

    public function agregarItem(string $tokenSesion, int $idProducto, int $cantidad, float $precio): bool
    {

        $queryCheck = "SELECT id, cantidad FROM carrito WHERE token_sesion = :token_sesion AND id_producto = :id_producto";
        $stmtCheck = $this->db->prepare($queryCheck);
        $stmtCheck->bindParam(':token_sesion', $tokenSesion, PDO::PARAM_STR); // Ahora es un STR (String/Texto)
        $stmtCheck->bindParam(':id_producto', $idProducto, PDO::PARAM_INT);
        $stmtCheck->execute();

        if ($row = $stmtCheck->fetch(PDO::FETCH_ASSOC)) {
            $nuevaCantidad = $row['cantidad'] + $cantidad;
            $queryUpdate = "UPDATE carrito SET cantidad = :cantidad WHERE id = :id";
            $stmtUpdate = $this->db->prepare($queryUpdate);
            $stmtUpdate->bindParam(':cantidad', $nuevaCantidad, PDO::PARAM_INT);
            $stmtUpdate->bindParam(':id', $row['id'], PDO::PARAM_INT);
            return $stmtUpdate->execute();
        } else {
            $queryInsert = "INSERT INTO carrito (token_sesion, id_producto, cantidad, precio_unitario) 
                            VALUES (:token_sesion, :id_producto, :cantidad, :precio)";
            $stmtInsert = $this->db->prepare($queryInsert);
            $stmtInsert->bindParam(':token_sesion', $tokenSesion, PDO::PARAM_STR);
            $stmtInsert->bindParam(':id_producto', $idProducto, PDO::PARAM_INT);
            $stmtInsert->bindParam(':cantidad', $cantidad, PDO::PARAM_INT);
            $stmtInsert->bindParam(':precio', $precio, PDO::PARAM_STR);
            return $stmtInsert->execute();
        }
    }

    public function obtenerItemsDelUsuario(string $tokenSesion): array
    {
        $query = "SELECT c.id as id_carrito, c.cantidad, c.precio_unitario, 
                         p.id as id_producto, p.nombre, p.imagen 
                  FROM carrito c
                  INNER JOIN producto p ON c.id_producto = p.id
                  WHERE c.token_sesion = :token_sesion";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':token_sesion', $tokenSesion, PDO::PARAM_STR);
        $stmt->execute();

        $items = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $items[] = $row;
        }
        return $items;
    }

    public function eliminarItem(int $idCarrito): bool
    {
        $query = "DELETE FROM carrito WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $idCarrito, PDO::PARAM_INT);
        return $stmt->execute();
    }
}

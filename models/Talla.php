<?php
// models/Talla.php
require_once 'config/Database.php';

class Talla {
    
    // Obtener todas las tallas asignadas a una camiseta
    public static function getByCamiseta($camisetaId) {
        $db = Database::getConnection();
        $stmt = $db->prepare("SELECT t.id, t.nombre FROM tallas t JOIN camiseta_tallas ct ON t.id = ct.talla_id WHERE ct.camiseta_id = :camiseta_id");
        $stmt->execute(['camiseta_id' => $camisetaId]);
        return $stmt->fetchAll();
    }

    // Asignar una talla a una camiseta (Evita duplicados con INSERT IGNORE)
    public static function assign($camisetaId, $tallaId) {
        $db = Database::getConnection();
        try {
            // Validamos que la talla realmente exista en el catálogo maestro
            $stmtCheck = $db->prepare("SELECT id FROM tallas WHERE id = :id");
            $stmtCheck->execute(['id' => $tallaId]);
            if (!$stmtCheck->fetch()) {
                throw new Exception("La talla proporcionada no existe en la base de datos.");
            }

            $stmt = $db->prepare("INSERT IGNORE INTO camiseta_tallas (camiseta_id, talla_id) VALUES (:camiseta_id, :talla_id)");
            $stmt->execute(['camiseta_id' => $camisetaId, 'talla_id' => $tallaId]);
            return true;
        } catch (PDOException $e) {
            throw new Exception("Error al asignar talla: " . $e->getMessage());
        }
    }

    // Remover una talla de una camiseta
    public static function remove($camisetaId, $tallaId) {
        $db = Database::getConnection();
        $stmt = $db->prepare("DELETE FROM camiseta_tallas WHERE camiseta_id = :camiseta_id AND talla_id = :talla_id");
        $stmt->execute(['camiseta_id' => $camisetaId, 'talla_id' => $tallaId]);
        return $stmt->rowCount() > 0;
    }
}
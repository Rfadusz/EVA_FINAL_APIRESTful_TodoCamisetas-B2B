<?php
// models/Cliente.php
require_once 'config/Database.php';

class Cliente {
    public static function all() {
        $db = Database::getConnection();
        $stmt = $db->query("SELECT * FROM clientes");
        return $stmt->fetchAll();
    }

    public static function find($id) {
        $db = Database::getConnection();
        $stmt = $db->prepare("SELECT * FROM clientes WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public static function create($data) {
        $db = Database::getConnection();
        try {
            $db->beginTransaction();
            $query = "INSERT INTO clientes (nombre_comercial, rut, direccion, categoria, contacto_nombre, contacto_correo, porcentaje_oferta) 
                      VALUES (:nombre, :rut, :direccion, :categoria, :contacto, :correo, :porcentaje)";
            $stmt = $db->prepare($query);
            $stmt->execute([
                'nombre' => $data['nombre_comercial'],
                'rut' => $data['rut'],
                'direccion' => $data['direccion'],
                'categoria' => isset($data['categoria']) ? $data['categoria'] : 'Regular',
                'contacto' => $data['contacto_nombre'],
                'correo' => $data['contacto_correo'],
                'porcentaje' => isset($data['porcentaje_oferta']) ? $data['porcentaje_oferta'] : 0.00
            ]);
            $id = $db->lastInsertId();
            $db->commit();
            return $id;
        } catch (PDOException $e) {
            $db->rollBack();
            throw new Exception("Error al crear cliente: " . $e->getMessage());
        }
    }

    public static function update($id, $data) {
        $db = Database::getConnection();
        try {
            $db->beginTransaction();
            $query = "UPDATE clientes SET nombre_comercial=:nombre, rut=:rut, direccion=:direccion, categoria=:categoria, contacto_nombre=:contacto, contacto_correo=:correo, porcentaje_oferta=:porcentaje WHERE id=:id";
            $stmt = $db->prepare($query);
            $stmt->execute([
                'id' => $id,
                'nombre' => $data['nombre_comercial'],
                'rut' => $data['rut'],
                'direccion' => $data['direccion'],
                'categoria' => $data['categoria'],
                'contacto' => $data['contacto_nombre'],
                'correo' => $data['contacto_correo'],
                'porcentaje' => $data['porcentaje_oferta']
            ]);
            $db->commit();
            return true;
        } catch (PDOException $e) {
            $db->rollBack();
            throw new Exception("Error al actualizar cliente: " . $e->getMessage());
        }
    }

    public static function delete($id) {
        $db = Database::getConnection();
        $stmt = $db->prepare("DELETE FROM clientes WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->rowCount() > 0;
    }
}
<?php
// models/Camiseta.php
require_once 'config/Database.php';

class Camiseta {
    
    // Método para obtener TODAS las camisetas
    public static function all() {
        try {
            $db = Database::getConnection();
            $query = "SELECT * FROM camisetas";
            $stmt = $db->query($query);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            throw new Exception("Error al obtener camisetas: " . $e->getMessage());
        }
    }

    // Método para obtener UNA camiseta con JOIN de tallas y cálculo de Precio Final
    public static function find($id, $cliente_id = null) {
        try {
            $db = Database::getConnection();
            
            // 1. Obtener la camiseta por ID
            $queryCamiseta = "SELECT * FROM camisetas WHERE id = :id";
            $stmt = $db->prepare($queryCamiseta);
            $stmt->execute(['id' => $id]);
            $camiseta = $stmt->fetch();
            
            if (!$camiseta) {
                return null;
            }

            // 2. Obtener las tallas usando JOIN
            $queryTallas = "SELECT t.nombre FROM tallas t 
                            JOIN camiseta_tallas ct ON t.id = ct.talla_id 
                            WHERE ct.camiseta_id = :id";
            $stmtTallas = $db->prepare($queryTallas);
            $stmtTallas->execute(['id' => $id]);
            $camiseta['tallas_disponibles'] = $stmtTallas->fetchAll(PDO::FETCH_COLUMN);

            // 3. Regla de Negocio: Cálculo Dinámico del Precio Final
            $camiseta['precio_final'] = $camiseta['precio']; // Precio base por defecto

            if ($cliente_id) {
                $queryCliente = "SELECT categoria FROM clientes WHERE id = :cliente_id";
                $stmtCliente = $db->prepare($queryCliente);
                $stmtCliente->execute(['cliente_id' => $cliente_id]);
                $cliente = $stmtCliente->fetch();

                if ($cliente && $cliente['categoria'] === 'Preferencial' && !is_null($camiseta['precio_oferta'])) {
                    $camiseta['precio_final'] = $camiseta['precio_oferta'];
                }
            }

            return $camiseta;

        } catch (PDOException $e) {
            throw new Exception("Error al procesar la camiseta: " . $e->getMessage());
        }
    }
    // Método para CREAR una camiseta con transacciones 
    public static function create($data) {
        $db = Database::getConnection();
        try {
            // Iniciamos la transacción
            $db->beginTransaction();

            // 1. Insertar la camiseta
            $query = "INSERT INTO camisetas (titulo, club, pais, tipo, color, precio, precio_oferta, detalles, codigo_producto) 
                      VALUES (:titulo, :club, :pais, :tipo, :color, :precio, :precio_oferta, :detalles, :codigo_producto)";
            $stmt = $db->prepare($query);
            $stmt->execute([
                'titulo' => $data['titulo'],
                'club' => $data['club'],
                'pais' => $data['pais'],
                'tipo' => $data['tipo'],
                'color' => $data['color'],
                'precio' => $data['precio'],
                'precio_oferta' => isset($data['precio_oferta']) ? $data['precio_oferta'] : null,
                'detalles' => isset($data['detalles']) ? $data['detalles'] : '',
                'codigo_producto' => $data['codigo_producto']
            ]);

            $camisetaId = $db->lastInsertId();

            // 2. Insertar las tallas en la tabla pivote (si es que enviaron tallas)
            if (isset($data['tallas']) && is_array($data['tallas'])) {
                $queryTallas = "INSERT INTO camiseta_tallas (camiseta_id, talla_id) VALUES (:camiseta_id, :talla_id)";
                $stmtTallas = $db->prepare($queryTallas);
                foreach ($data['tallas'] as $talla_id) {
                    $stmtTallas->execute([
                        'camiseta_id' => $camisetaId,
                        'talla_id' => $talla_id
                    ]);
                }
            }

            // Si todo salió bien, confirmamos los cambios
            $db->commit();
            return $camisetaId;

        } catch (PDOException $e) {
            // Si algo falla, deshacemos absolutamente todo
            $db->rollBack();
            throw new Exception("Error al crear camiseta: " . $e->getMessage());
        }
    }
    // Método para ACTUALIZAR una camiseta (PUT)
    public static function update($id, $data) {
        $db = Database::getConnection();
        try {
            $db->beginTransaction();

            $query = "UPDATE camisetas SET titulo=:titulo, club=:club, pais=:pais, tipo=:tipo, color=:color, precio=:precio, precio_oferta=:precio_oferta, detalles=:detalles, codigo_producto=:codigo_producto WHERE id=:id";
            $stmt = $db->prepare($query);
            $stmt->execute([
                'id' => $id,
                'titulo' => $data['titulo'],
                'club' => $data['club'],
                'pais' => $data['pais'],
                'tipo' => $data['tipo'],
                'color' => $data['color'],
                'precio' => $data['precio'],
                'precio_oferta' => isset($data['precio_oferta']) ? $data['precio_oferta'] : null,
                'detalles' => isset($data['detalles']) ? $data['detalles'] : '',
                'codigo_producto' => $data['codigo_producto']
            ]);

            // Actualización de tallas (Tabla Pivote)
            if (isset($data['tallas']) && is_array($data['tallas'])) {
                // Borramos las tallas antiguas
                $db->prepare("DELETE FROM camiseta_tallas WHERE camiseta_id = :id")->execute(['id' => $id]);
                // Insertamos las nuevas
                $stmtTallas = $db->prepare("INSERT INTO camiseta_tallas (camiseta_id, talla_id) VALUES (:camiseta_id, :talla_id)");
                foreach ($data['tallas'] as $talla_id) {
                    $stmtTallas->execute([
                        'camiseta_id' => $id,
                        'talla_id' => $talla_id
                    ]);
                }
            }

            $db->commit();
            return true;

        } catch (PDOException $e) {
            $db->rollBack();
            throw new Exception("Error al actualizar camiseta: " . $e->getMessage());
        }
    }

    // Método para ELIMINAR una camiseta (DELETE)
    public static function delete($id) {
        $db = Database::getConnection();
        try {
            $db->beginTransaction();
           
            // al borrar la camiseta se borrarán automáticamente sus tallas asociadas.
            $stmt = $db->prepare("DELETE FROM camisetas WHERE id = :id");
            $stmt->execute(['id' => $id]);
            
            $db->commit();
            
            // rowCount() devuelve 1 si se eliminó algo, o 0 si el ID no existía
            return $stmt->rowCount() > 0;

        } catch (PDOException $e) {
            $db->rollBack();
            throw new Exception("Error al eliminar camiseta: " . $e->getMessage());
        }
    }
} 

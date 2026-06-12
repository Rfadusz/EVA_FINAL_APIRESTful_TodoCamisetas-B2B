<?php
// controllers/CamisetaController.php
require_once 'models/Camiseta.php';

class CamisetaController {
    
    // Método index: Corresponde a la ruta GET /camisetas
    public static function index() {
        try {
            $camisetas = Camiseta::all();
            http_response_code(200);
            echo json_encode($camisetas, JSON_UNESCAPED_UNICODE);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(["error" => $e->getMessage()], JSON_UNESCAPED_UNICODE);
        }
    }

    // Método show: Corresponde a la ruta GET /camisetas/{id}
    public static function show($id) {
        try {
            // Capturamos el cliente_id si viene en la URL (ej: ?cliente_id=1)
            $cliente_id = isset($_GET['cliente_id']) ? (int)$_GET['cliente_id'] : null;
            
            // Llamamos al modelo pasándole el ID de la camiseta y el ID del cliente
            $camiseta = Camiseta::find($id, $cliente_id);
            
            if (!$camiseta) {
                http_response_code(404);
                echo json_encode(["error" => "Camiseta no encontrada"], JSON_UNESCAPED_UNICODE);
                return;
            }
            
            http_response_code(200);
            echo json_encode($camiseta, JSON_UNESCAPED_UNICODE);
            
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(["error" => $e->getMessage()], JSON_UNESCAPED_UNICODE);
        }
    }
    // Método store: Corresponde a la ruta POST /camisetas
    public static function store() {
        try {
            // Capturamos el JSON que envía el cliente (Postman)
            $data = json_decode(file_get_contents("php://input"), true);
            
            // Validación de campos obligatorios
            if (!isset($data['titulo'], $data['club'], $data['pais'], $data['tipo'], $data['color'], $data['precio'], $data['codigo_producto'])) {
                http_response_code(400); // Bad Request
                echo json_encode(["error" => "Faltan campos obligatorios"], JSON_UNESCAPED_UNICODE);
                return;
            }

            // Llamamos al modelo para crear
            $id = Camiseta::create($data);
            
            http_response_code(201); // 201 Created
            echo json_encode([
                "mensaje" => "Camiseta creada con éxito", 
                "id" => $id
            ], JSON_UNESCAPED_UNICODE);
            
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(["error" => $e->getMessage()], JSON_UNESCAPED_UNICODE);
        }
    }
    // Método update: Corresponde a la ruta PUT /camisetas/{id}
    public static function update($id) {
        try {
            $data = json_decode(file_get_contents("php://input"), true);
            
            if (!isset($data['titulo'], $data['club'], $data['pais'], $data['tipo'], $data['color'], $data['precio'], $data['codigo_producto'])) {
                http_response_code(400); // Bad Request
                echo json_encode(["error" => "Faltan campos obligatorios"], JSON_UNESCAPED_UNICODE);
                return;
            }

            Camiseta::update($id, $data);
            
            http_response_code(200); // 200 OK
            echo json_encode(["mensaje" => "Camiseta actualizada con éxito"], JSON_UNESCAPED_UNICODE);
            
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(["error" => $e->getMessage()], JSON_UNESCAPED_UNICODE);
        }
    }

    // Método destroy: Corresponde a la ruta DELETE /camisetas/{id}
    public static function destroy($id) {
        try {
            $eliminado = Camiseta::delete($id);
            
            if ($eliminado) {
                http_response_code(200); // 200 OK
                echo json_encode(["mensaje" => "Camiseta eliminada con éxito"], JSON_UNESCAPED_UNICODE);
            } else {
                http_response_code(404); // 404 Not Found
                echo json_encode(["error" => "La camiseta no existe"], JSON_UNESCAPED_UNICODE);
            }
            
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(["error" => $e->getMessage()], JSON_UNESCAPED_UNICODE);
        }
    }
}
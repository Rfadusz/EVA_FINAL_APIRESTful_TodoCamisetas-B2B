<?php
// controllers/TallaController.php
require_once 'models/Talla.php';
require_once 'models/Camiseta.php'; // Necesitamos este modelo para validar si la camiseta existe

class TallaController {
    
    // Método privado para cumplir con la validación exigida
    private static function validarCamiseta($camisetaId) {
        $camiseta = Camiseta::find($camisetaId);
        if (!$camiseta) {
            http_response_code(404); // 404 Not Found
            echo json_encode(["error" => "La camiseta con ID $camisetaId no existe"], JSON_UNESCAPED_UNICODE);
            return false;
        }
        return true;
    }

    // GET /camisetas/{id}/tallas
    public static function index($camisetaId) {
        try {
            if (!self::validarCamiseta($camisetaId)) return;

            $tallas = Talla::getByCamiseta($camisetaId);
            http_response_code(200);
            echo json_encode($tallas, JSON_UNESCAPED_UNICODE);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(["error" => $e->getMessage()], JSON_UNESCAPED_UNICODE);
        }
    }

    // POST /camisetas/{id}/tallas
    public static function store($camisetaId) {
        try {
            if (!self::validarCamiseta($camisetaId)) return;

            $data = json_decode(file_get_contents("php://input"), true);
            if (!isset($data['talla_id'])) {
                http_response_code(400); // Bad Request por parámetros obligatorios
                echo json_encode(["error" => "Falta el parámetro obligatorio: talla_id"], JSON_UNESCAPED_UNICODE);
                return;
            }

            Talla::assign($camisetaId, $data['talla_id']);
            http_response_code(201); // 201 Created
            echo json_encode(["mensaje" => "Talla asignada a la camiseta con éxito"], JSON_UNESCAPED_UNICODE);

        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(["error" => $e->getMessage()], JSON_UNESCAPED_UNICODE);
        }
    }

    // DELETE /camisetas/{camisetaId}/tallas/{tallaId}
    public static function destroy($camisetaId, $tallaId) {
        try {
            if (!self::validarCamiseta($camisetaId)) return;

            $removido = Talla::remove($camisetaId, $tallaId);
            if ($removido) {
                http_response_code(200);
                echo json_encode(["mensaje" => "Talla removida de la camiseta con éxito"], JSON_UNESCAPED_UNICODE);
            } else {
                http_response_code(404);
                echo json_encode(["error" => "La talla no estaba asignada a esta camiseta"], JSON_UNESCAPED_UNICODE);
            }

        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(["error" => $e->getMessage()], JSON_UNESCAPED_UNICODE);
        }
    }
}
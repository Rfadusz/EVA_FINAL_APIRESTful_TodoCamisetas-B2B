<?php
// controllers/ClienteController.php
require_once 'models/Cliente.php';

class ClienteController {
    
    public static function index() {
        try {
            http_response_code(200);
            echo json_encode(Cliente::all(), JSON_UNESCAPED_UNICODE);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(["error" => $e->getMessage()]);
        }
    }

    public static function show($id) {
        try {
            $cliente = Cliente::find($id);
            if (!$cliente) {
                http_response_code(404);
                echo json_encode(["error" => "Cliente no encontrado"]);
                return;
            }
            http_response_code(200);
            echo json_encode($cliente, JSON_UNESCAPED_UNICODE);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(["error" => $e->getMessage()]);
        }
    }

    public static function store() {
        try {
            $data = json_decode(file_get_contents("php://input"), true);
            if (!isset($data['nombre_comercial'], $data['rut'], $data['contacto_nombre'])) {
                http_response_code(400);
                echo json_encode(["error" => "Faltan campos obligatorios"]);
                return;
            }
            $id = Cliente::create($data);
            http_response_code(201);
            echo json_encode(["mensaje" => "Cliente creado", "id" => $id]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(["error" => $e->getMessage()]);
        }
    }

    public static function update($id) {
        try {
            $data = json_decode(file_get_contents("php://input"), true);
            Cliente::update($id, $data);
            http_response_code(200);
            echo json_encode(["mensaje" => "Cliente actualizado"]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(["error" => $e->getMessage()]);
        }
    }

    public static function destroy($id) {
        try {
            if (Cliente::delete($id)) {
                http_response_code(200);
                echo json_encode(["mensaje" => "Cliente eliminado"]);
            } else {
                http_response_code(404);
                echo json_encode(["error" => "Cliente no existe"]);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(["error" => $e->getMessage()]);
        }
    }
}
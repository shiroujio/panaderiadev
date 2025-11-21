<?php
require_once "../models/RecetaModel.php";

$receta = new Receta();
$method = $_SERVER["REQUEST_METHOD"];

header("Content-Type: application/json"); // Asegura respuesta JSON

if ($method === "GET") {
  if (isset($_GET["productos"])) {
    $productos = $receta->obtenerProductos();
    echo json_encode($productos);
    exit;
  }

  if (isset($_GET["materias"])) {
    $materias = $receta->obtenerMateriasPrimas();
    echo json_encode($materias);
    exit;
  }
}

if ($method === "POST") {
    // Leer y decodificar JSON enviado por fetch
    $input = json_decode(file_get_contents("php://input"), true);

    // Validar campos obligatorios y cantidad válida
    if (
        !isset($input["id_producto"], $input["id_materia"], $input["cantidad"]) || 
        !is_numeric($input["cantidad"]) || $input["cantidad"] <= 0
    ) {
        http_response_code(400); // Bad Request
        echo json_encode([
            "success" => false,
            "message" => "Cantidad inválida o datos incompletos"
        ]);
        exit;
    }

    // Llamar al método guardar que devuelve el mensaje del procedimiento
    $mensaje = $receta->guardar($input["id_producto"], $input["id_materia"], $input["cantidad"]);

    // Error grave al ejecutar el procedimiento
    if ($mensaje === false) {
        http_response_code(500); // Internal Server Error
        echo json_encode([
            "success" => false,
            "message" => "Error al ejecutar el procedimiento"
        ]);
        exit;
    }

    // Decidir si fue éxito según el mensaje del procedimiento (ejemplo: mensaje que empieza con "Detalle agregado")
    $exito = str_starts_with($mensaje, "Detalle agregado");

    // Responder JSON con éxito y mensaje exacto del procedimiento
    echo json_encode([
        "success" => $exito,
        "message" => $mensaje
    ]);
    exit;
}


// Si llega aquí, método no soportado
http_response_code(405); // Method Not Allowed
echo json_encode(["success" => false, "message" => "Método no permitido"]);

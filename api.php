<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *"); // Permite peticiones de cualquier origen
header("Access-Control-Allow-Methods: GET, POST");
header("Access-Control-Allow-Headers: Content-Type");

// Simulación de "Base de Datos" en un archivo o sesión
$archivo_datos = 'datos.json';
if (!file_exists($archivo_datos)) {
    file_put_contents($archivo_datos, json_encode([]));
}

$metodo = $_SERVER['REQUEST_METHOD'];

switch($metodo) {
    case 'GET':
        // Consultar Datos
        $datos = file_get_contents($archivo_datos);
        echo $datos;
        break;

    case 'POST':
        // Insertar Datos
        $entrada = json_decode(file_get_contents('php://input'), true);
        if (isset($entrada['nombre'])) {
            $datos_actuales = json_decode(file_get_contents($archivo_datos), true);
            $nuevo_item = [
                "id" => time(),
                "nombre" => htmlspecialchars($entrada['nombre']),
                "precio" => (float)$entrada['precio']
            ];
            $datos_actuales[] = $nuevo_item;
            file_put_contents($archivo_datos, json_encode($datos_actuales));
            
            http_response_code(201);
            echo json_encode(["mensaje" => "Producto creado", "item" => $nuevo_item]);
        } else {
            http_response_code(400);
            echo json_encode(["error" => "Datos incompletos"]);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(["error" => "Método no permitido"]);
        break;
}
?>